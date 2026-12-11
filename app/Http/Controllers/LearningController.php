<?php

namespace App\Http\Controllers;

use App\Learning\Curriculum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LearningController extends Controller
{
    public function __construct(private Curriculum $curriculum) {}

    public function dashboard(Request $request): View
    {
        $units = $this->curriculum->units();
        $lessons = $this->curriculum->lessons($units);
        $completed = $this->completedLessons($request, $lessons);
        $next = $lessons->first(fn (array $lesson) => ! $completed->containsStrict($lesson['slug']));

        return view('dashboard.student', compact('units', 'lessons', 'completed', 'next'));
    }

    public function index(Request $request): View
    {
        $units = $this->curriculum->units();
        $lessons = $this->curriculum->lessons($units);
        $completed = $this->completedLessons($request, $lessons);
        $search = $request->query('q', '');
        $search = is_string($search) ? mb_substr(trim($search), 0, 120) : '';
        $unit = $request->query('unit', '');
        $unit = is_string($unit) && $units->has($unit) ? $unit : '';
        $results = $this->curriculum->search($lessons, $search, $unit);

        return view('learning.index', compact('units', 'results', 'completed', 'search', 'unit'));
    }

    public function show(Request $request, string $lesson): View|RedirectResponse
    {
        $previousTopics = [
            'php-values' => 'variables',
            'php-forms' => 'forms',
            'php-flow' => 'conditions',
            'php-arrays-functions' => 'functions',
        ];
        if (isset($previousTopics[$lesson])) {
            return to_route('student.lessons.topic', ['php-first-page', $previousTopics[$lesson]]);
        }

        $units = $this->curriculum->units();
        $lessons = $this->curriculum->lessons($units);
        $current = $lessons->get($lesson);
        abort_if($current === null, 404);

        $unit = $units[$current['unit']];
        $completed = $this->completedLessons($request, $lessons);
        $position = $lessons->keys()->search($lesson, strict: true);
        $ordered = $lessons->values();
        $previous = $ordered->get($position - 1);
        $next = $ordered->get($position + 1);

        return view('learning.show', compact('current', 'unit', 'completed', 'previous', 'next'));
    }

    public function topic(string $lesson, string $topic): View
    {
        $current = $this->findLesson($lesson);
        $topics = collect($current['topics'] ?? []);
        abort_unless($topics->has($topic), 404);

        $position = $topics->keys()->search($topic, strict: true);
        $ordered = $topics->values();

        return view('learning.topic', [
            'lesson' => $current,
            'topic' => $topics[$topic],
            'topicNumber' => $position + 1,
            'topicCount' => $topics->count(),
            'previous' => $ordered->get($position - 1),
            'next' => $ordered->get($position + 1),
        ]);
    }

    public function progress(Request $request, string $lesson): RedirectResponse
    {
        $this->findLesson($lesson);
        $request->validate(['completed' => ['required', 'boolean']], [
            'completed.*' => 'اختر حالة إكمال صالحة.',
        ]);
        $progress = $request->user()->lessonProgress();
        $completed = $request->boolean('completed');

        if ($completed) {
            $progress->firstOrCreate(['lesson_slug' => $lesson]);
        } else {
            $progress->where('lesson_slug', $lesson)->delete();
        }

        return to_route('student.lessons.show', $lesson)
            ->withFragment('lesson-progress')
            ->with('lesson_status', $completed ? 'تم تسجيل إكمال الدرس.' : 'أُلغي إكمال الدرس.');
    }

    public function download(string $lesson): StreamedResponse
    {
        $example = $this->findLesson($lesson)['example'];

        return response()->streamDownload(
            fn () => print($example['code']."\n"),
            $example['filename'],
            ['Content-Type' => 'text/plain; charset=UTF-8', 'X-Content-Type-Options' => 'nosniff'],
        );
    }

    public function textbook(): BinaryFileResponse
    {
        $path = base_path('web12 book.pdf');
        abort_unless(is_file($path), 404);

        return response()->file($path, ['Content-Type' => 'application/pdf', 'Cache-Control' => 'private']);
    }

    private function findLesson(string $slug): array
    {
        $lesson = $this->curriculum->lessons($this->curriculum->units())->get($slug);
        abort_if($lesson === null, 404);

        return $lesson;
    }

    private function completedLessons(Request $request, Collection $lessons): Collection
    {
        return $request->user()->lessonProgress()->whereIn('lesson_slug', $lessons->keys())->pluck('lesson_slug');
    }
}
