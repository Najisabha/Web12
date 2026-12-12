<?php

namespace App\Http\Controllers;

use App\Learning\Curriculum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ManagementController extends Controller
{
    private const SECTIONS = [
        'units' => ['course_units', 'المواد والوحدات'],
        'lessons' => ['course_lessons', 'إدارة الدروس'],
        'questions' => ['exam_questions', 'بنك الأسئلة'],
        'exams' => ['exams', 'إدارة الامتحانات'],
    ];

    public const LEVELS = ['easy' => 'سهل', 'medium' => 'متوسط', 'hard' => 'صعب'];

    private function records(string $section)
    {
        abort_unless(isset(self::SECTIONS[$section]), 404);

        return DB::table(self::SECTIONS[$section][0]);
    }

    private function key(string $section): string
    {
        return in_array($section, ['units', 'lessons']) ? 'slug' : 'id';
    }

    public function index(Request $request, Curriculum $curriculum, string $section)
    {
        $query = $this->records($section);
        $key = $this->key($section);
        $edit = $request->string('edit')->toString();
        $record = $edit !== '' ? (clone $query)->where($key, $edit)->firstOrFail() : null;
        $units = $curriculum->definitions();
        if ($section === 'lessons' && $request->filled('unit')) {
            $request->validate(['unit' => ['string', Rule::in($units->keys()->all())]]);
            $query->where('unit', $request->input('unit'));
        }
        $catalog = $curriculum->lessons($units);
        $lessons = $catalog->pluck('title', 'slug');
        $lessonUnits = $catalog->pluck('unit', 'slug');
        $bankCount = null;
        if ($section === 'questions') {
            $bankCount = (clone $query)->count();
            $filters = $request->validate([
                'unit' => ['nullable', 'string', Rule::in($units->keys()->all())],
                'lesson' => ['nullable', 'string', Rule::in($lessons->keys()->all())],
                'level' => ['nullable', 'string', Rule::in(array_keys(self::LEVELS))],
            ]);
            if ($request->filled('unit')) {
                $unit = $filters['unit'];
                if ($request->filled('lesson') && $lessonUnits[$filters['lesson']] !== $unit) {
                    return redirect()->to($request->fullUrlWithoutQuery(['lesson', 'page']));
                }
                $query->whereIn('lesson', $lessonUnits->filter(fn ($value) => $value === $unit)->keys());
            }
            if ($request->filled('level')) {
                $query->where('level', $filters['level']);
            }
        }
        $levels = self::LEVELS;
        if ($section === 'exams') {
            $levels = ['mixed' => 'مختلط'] + $levels;
        }
        $search = trim($request->string('q')->toString());
        $rows = $query->when($search !== '', fn ($q) => $q->where($section === 'questions' ? 'prompt' : 'title', 'like', "%$search%"))
            ->when(in_array($section, ['questions', 'exams']) && $request->filled('lesson'),
                fn ($q) => $q->where('lesson', $request->string('lesson')->toString()))
            ->when($key === 'slug', fn ($q) => $q->orderBy('position'), fn ($q) => $q->orderByDesc('id'))
            ->orderBy($key)->paginate(15)->withQueryString();
        $title = self::SECTIONS[$section][1];

        return view('admin.manage', compact('lessonUnits', 'bankCount', 'title', 'section', 'units', 'lessons', 'rows', 'record', 'key', 'levels', 'search'));
    }

    public function save(Request $request, string $section, ?string $id = null)
    {
        $query = $this->records($section);
        $key = $this->key($section);
        if ($id !== null) {
            $query->where($key, $id)->firstOrFail();
        }
        $lesson = ['required', 'string', 'exists:course_lessons,slug'];
        $rules = match ($section) {
            'units' => ['label' => 'required|string|max:80'],
            'lessons' => ['unit' => 'required|string|exists:course_units,slug'],
            'questions' => [
                'lesson' => $lesson, 'prompt' => 'required|string|max:3000',
                'choices' => 'required|string|max:8000', 'answer' => 'required|integer|between:1,8',
                'explanation' => 'required|string|max:4000', 'level' => ['required', Rule::in(array_keys(self::LEVELS))],
            ],
            'exams' => [
                'lesson' => $lesson, 'level' => 'required|in:mixed,easy,medium,hard',
                'amount' => 'required|integer|between:1,50', 'minutes' => 'required|integer|between:1,180',
            ],
        };
        if ($section !== 'questions') {
            $rules['title'] = 'required|string|max:180';
        }
        if ($key === 'slug') {
            $rules += ['summary' => 'required|string|max:2000', 'position' => 'required|integer|between:1,10000'];
        }
        $data = $request->validate($rules + ['published' => 'sometimes|boolean']);
        $data['published'] = $request->boolean('published');
        if ($section === 'questions') {
            $choices = array_map('trim', preg_split('/\R/u', $data['choices']));
            $data['answer'] = (int) $data['answer'] - 1;
            if (count($choices) < 2 || count($choices) > 8 || in_array('', $choices, true)
                || count(array_unique($choices)) !== count($choices) || ! isset($choices[$data['answer']])) {
                throw ValidationException::withMessages(['choices' => 'أدخل من خيارين إلى ثمانية خيارات مختلفة، وحدد رقمًا مطابقًا للإجابة.']);
            }
            $data['choices'] = json_encode($choices, JSON_THROW_ON_ERROR);
            if ($id === null) {
                $data['source'] = 'بنك المنصة';
            }
        }
        if ($section === 'exams' && $data['published']) {
            $available = DB::table('exam_questions')->where('lesson', $data['lesson'])->where('published', true)
                ->when($data['level'] !== 'mixed', fn ($q) => $q->where('level', $data['level']))->count();
            if ($available < $data['amount']) {
                throw ValidationException::withMessages(['amount' => "عدد الأسئلة المنشورة المطابقة هو $available. خفّض العدد أو أضف أسئلة."]);
            }
        }
        if ($id !== null) {
            $query->update($data);
        } else {
            if ($key === 'slug') {
                $data['slug'] = (string) Str::uuid();
            }
            $query->insert($data);
        }

        return to_route('admin.manage', $section)->with('status', 'تم حفظ التغييرات.');
    }

    public function settings()
    {
        return view('admin.settings', ['settings' => DB::table('platform_settings')->first()]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'whatsapp' => ['required', 'regex:/^[1-9][0-9]{7,14}$/'],
            'minutes' => 'required|integer|between:1,180',
            'notice' => 'nullable|string|max:500',
        ]);
        DB::table('platform_settings')->where('id', 1)->update($data);

        return back()->with('status', 'تم حفظ إعدادات المنصة.');
    }

    public function results(Request $request)
    {
        $filters = $request->validate([
            'student' => 'nullable|string|max:100', 'exam' => 'nullable|integer',
            'from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d',
        ]);
        $query = DB::table('exam_attempts as a')->join('users as u', 'a.user_id', '=', 'u.id')
            ->whereNotNull('submitted_at')
            ->when($filters['student'] ?? null, function ($q, $student) {
                $q->where(fn ($q) => $q->where('u.name', 'like', "%$student%")->orWhere('u.username', 'like', "%$student%"));
            })
            ->when($filters['exam'] ?? null, fn ($q, $id) => $q->where('a.exam_id', $id))
            ->when($filters['from'] ?? null, fn ($q, $date) => $q->whereDate('submitted_at', '>=', $date))
            ->when($filters['to'] ?? null, fn ($q, $date) => $q->whereDate('submitted_at', '<=', $date));
        $stats = (clone $query)->selectRaw('count(*) as attempts, count(distinct user_id) as students, avg(100.0 * correct / total) as average')->first();
        $groups = (clone $query)->groupBy('unit')->selectRaw('unit, count(*) as attempts, avg(100.0 * correct / total) as average')->get();
        $results = $query->select('a.title', 'a.exam_id', 'a.correct', 'a.total', 'a.submitted_at', 'u.name', 'u.username')->latest('submitted_at')->paginate(20)->withQueryString();
        $units = DB::table('course_units')->pluck('label', 'slug');
        $exams = DB::table('exams')->pluck('title', 'id');

        return view('admin.results', compact('results', 'stats', 'groups', 'units', 'exams'));
    }
}
