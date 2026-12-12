<?php

namespace App\Http\Controllers;

use App\Learning\Curriculum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function __invoke(Curriculum $curriculum): View
    {
        $bank = [];
        $questions = DB::table('exam_questions')->where('published', true)->get(['lesson', 'level'])->groupBy('lesson');
        $units = $curriculum->definitions(true);
        foreach ($units as $key => $unit) {
            $bank[$key] = ['label' => $unit['label'], 'lessons' => []];
            foreach ($unit['lessons'] as $slug => $lesson) {
                $bank[$key]['lessons'][$slug] = [
                    'title' => $lesson['title'],
                    'levels' => $questions->get($slug, collect())->pluck('level')->all(),
                ];
            }
        }
        $lessons = $curriculum->lessons($units);
        $exams = DB::table('exams')->where('published', true)->latest('id')->get()
            ->filter(function ($exam) use ($lessons, $questions) {
                $pool = $questions->get($exam->lesson, collect());

                return $lessons->has($exam->lesson)
                    && ($exam->level === 'mixed' ? $pool : $pool->where('level', $exam->level))->count() >= $exam->amount;
            });
        $minutes = DB::table('platform_settings')->value('minutes');

        return view('learning.exams', compact('bank', 'lessons', 'exams', 'minutes'));
    }

    public function start(Request $request, Curriculum $curriculum)
    {
        $data = $request->validate([
            'exam' => 'nullable|integer|min:1',
            'unit' => 'required_without:exam|string',
            'lesson' => 'required_without:exam|string',
            'level' => 'required_without:exam|in:mixed,easy,medium,hard',
            'amount' => 'required_without:exam|integer|between:1,50',
            'minutes' => 'nullable|integer|between:1,180',
        ]);
        $units = $curriculum->definitions(true);
        $exam = null;
        if (! empty($data['exam'])) {
            $exam = DB::table('exams')->where('published', true)->where('id', $data['exam'])->firstOrFail();
            $lesson = $curriculum->lessons($units)->get($exam->lesson);
            abort_unless($lesson, 404);
            $data = ['unit' => $lesson['unit']] + (array) $exam;
        }
        $unit = $units->get($data['unit']);
        $slug = $data['lesson'];
        abort_unless($unit && ($slug === 'all' || isset($unit['lessons'][$slug])), 404);
        $title = $exam?->title ?? $unit['label'].' — '.($slug === 'all' ? 'جميع الدروس' : $unit['lessons'][$slug]['title']);
        $random = new \Random\Randomizer;
        $questions = DB::table('exam_questions')->where('published', true)
            ->whereIn('lesson', $slug === 'all' ? array_keys($unit['lessons']) : [$slug])
            ->when($data['level'] !== 'mixed', fn ($q) => $q->where('level', $data['level']))
            ->inRandomOrder()->limit((int) $data['amount'])->get()
            ->map(function ($row) use ($random) {
                $choices = json_decode($row->choices, true, flags: JSON_THROW_ON_ERROR);
                $order = $random->shuffleArray(array_keys($choices));

                return [
                    'prompt' => $row->prompt, 'source' => $row->source,
                    'choices' => array_map(fn ($index) => $choices[$index], $order),
                    'answer' => array_search((int) $row->answer, $order, true),
                    'explanation' => $row->explanation,
                ];
            });
        if ($questions->isEmpty() || ($exam && $questions->count() < $exam->amount)) {
            throw ValidationException::withMessages(['amount' => 'تغيّر عدد الأسئلة المتاحة. حدّث الصفحة.']);
        }
        $minutes = (int) ($data['minutes'] ?? 0);
        $id = DB::table('exam_attempts')->insertGetId([
            'user_id' => $request->user()->id, 'exam_id' => $exam?->id, 'unit' => $data['unit'],
            'lesson' => $slug, 'title' => $title, 'total' => $questions->count(),
            'questions' => $questions->toJson(), 'started_at' => now(),
            'deadline' => $minutes ? now()->addMinutes($minutes) : null,
        ]);

        return response()->json([
            'id' => $id, 'unit' => $data['unit'], 'title' => $title, 'minutes' => $minutes,
            'questions' => $questions->map(fn ($q) => array_diff_key($q, ['answer' => 1, 'explanation' => 1])),
        ]);
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer', 'answers' => 'present|array|list|max:50',
            'answers.*' => 'nullable|integer|between:0,7',
        ]);

        return DB::transaction(function () use ($request, $data) {
            $attempt = DB::table('exam_attempts')->where('user_id', $request->user()->id)
                ->where('id', $data['id'])->lockForUpdate()->firstOrFail();
            $questions = json_decode($attempt->questions, true);
            if ($attempt->submitted_at) {
                $answers = json_decode($attempt->answers, true);
                $correct = $attempt->correct;
            } else {
                $answers = $data['answers'];
                abort_unless(count($answers) === count($questions), 422);
                // Allow a short delivery window for the automatic submission.
                if ($attempt->deadline && now()->subSeconds(5)->gt($attempt->deadline)) {
                    $answers = array_fill(0, count($questions), null);
                }
                $correct = 0;
                foreach ($questions as $index => $question) {
                    if ($answers[$index] === $question['answer']) {
                        $correct++;
                    }
                }
                DB::table('exam_attempts')->where('id', $attempt->id)->update([
                    'submitted_at' => now(), 'correct' => $correct,
                    'answers' => json_encode($answers, JSON_THROW_ON_ERROR),
                ]);
            }

            return response()->json(compact('correct', 'answers', 'questions'));
        });
    }
}
