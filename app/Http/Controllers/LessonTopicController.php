<?php

namespace App\Http\Controllers;

use App\Learning\Curriculum;
use App\Models\LessonTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LessonTopicController extends Controller
{
    public function __construct(private Curriculum $curriculum) {}

    public function index(Request $request)
    {
        $units = $this->curriculum->definitions();
        $catalog = $this->curriculum->lessons($units);
        $lessons = $catalog->pluck('title', 'slug');
        $lessonUnits = $catalog->pluck('unit', 'slug');
        $request->validate([
            'q' => 'nullable|string|max:255',
            'unit' => ['nullable', 'string', Rule::in($units->keys()->all())],
            'lesson' => ['nullable', 'string', Rule::in($lessons->keys()->all())],
        ]);
        $unit = $request->input('unit');
        $lesson = $request->input('lesson');
        if ($unit && $lesson && $lessonUnits[$lesson] !== $unit) {
            return to_route('admin.topics.index', $request->only('unit', 'q'));
        }
        $search = $request->string('q')->trim()->toString();
        $topics = LessonTopic::query()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%$search%"))
            ->when($unit, fn ($query) => $query->whereIn('lesson_slug', array_keys($units[$unit]['lessons'])))
            ->when($lesson, fn ($query) => $query->where('lesson_slug', $lesson))
            ->orderBy('lesson_slug')->orderBy('position')->orderBy('id')->paginate(25)->withQueryString();

        return view('admin.topics.index', compact('topics', 'units', 'lessons', 'lessonUnits', 'search'));
    }

    public function create()
    {
        return $this->form(new LessonTopic(['position' => 1]));
    }

    public function store(Request $request)
    {
        LessonTopic::create($this->data($request) + ['slug' => (string) Str::uuid()]);

        return to_route('admin.topics.index')->with('status', 'تمت إضافة الموضوع.');
    }

    public function edit(LessonTopic $topic)
    {
        return $this->form($topic);
    }

    public function update(Request $request, LessonTopic $topic)
    {
        $topic->update($this->data($request));

        return to_route('admin.topics.index')->with('status', 'تم تحديث الموضوع.');
    }

    public function destroy(Request $request, LessonTopic $topic)
    {
        $request->validate(['confirmed' => 'accepted'], ['confirmed.accepted' => 'أكّد حذف الموضوع أولًا.']);
        $topic->delete();

        return to_route('admin.topics.index')->with('status', 'تم حذف الموضوع من المكتبة.');
    }

    private function form(LessonTopic $topic)
    {
        $lessons = $this->lessons();

        return view('admin.topics.form', compact('topic', 'lessons'));
    }

    private function lessons()
    {
        return $this->curriculum->lessons($this->curriculum->definitions())->pluck('title', 'slug');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'lesson_slug' => ['required', Rule::in($this->lessons()->keys()->all())],
            'position' => ['required', 'integer', 'between:1,10000'],
            'title' => ['required', 'string', 'max:255'],
            'page' => ['required', 'integer', 'between:1,258'],
            'body' => ['required', 'string', 'max:12000'],
            'code' => ['nullable', 'string', 'max:12000'],
            'result' => ['nullable', 'string', 'max:3000'],
            'review_text' => ['nullable', 'string', 'max:6000'],
            'takeaway' => ['nullable', 'string', 'max:300'],
            'check_prompt' => ['nullable', 'required_with:check_choice_1,check_choice_2,check_choice_3,check_answer,check_explanation', 'string', 'max:300'],
            'check_choice_1' => ['nullable', 'required_with:check_prompt', 'string', 'max:180'],
            'check_choice_2' => ['nullable', 'required_with:check_prompt', 'string', 'max:180', 'different:check_choice_1'],
            'check_choice_3' => ['nullable', 'required_with:check_prompt', 'string', 'max:180', 'different:check_choice_1,check_choice_2'],
            'check_answer' => ['nullable', 'required_with:check_prompt', 'in:1,2,3'],
            'check_explanation' => ['nullable', 'required_with:check_prompt', 'string', 'max:600'],
            'walkthrough' => ['nullable', 'array', 'max:12'],
            'walkthrough.*' => ['array:heading,explanation,code,prompt,answer,remove'],
            'walkthrough.*.heading' => ['nullable', 'string', 'max:255'],
            'walkthrough.*.explanation' => ['nullable', 'string', 'max:2000'],
            'walkthrough.*.code' => ['nullable', 'string', 'max:5000'],
            'walkthrough.*.prompt' => ['nullable', 'string', 'max:400'],
            'walkthrough.*.answer' => ['nullable', 'string', 'max:900'],
            'walkthrough.*.remove' => ['nullable', 'boolean'],
        ], [
            'required' => 'هذا الحقل مطلوب.',
            'integer' => 'أدخل عددًا صحيحًا.',
            'between' => 'القيمة خارج النطاق المسموح.',
            'string' => 'أدخل نصًا صالحًا.',
            'max' => 'تجاوزت الحد الأقصى لطول النص.',
            'in' => 'اختر درسًا من القائمة.',
            'required_with' => 'أكمل حقول سؤال التحقق أو اتركها كلها فارغة.',
            'different' => 'اكتب خيارًا مختلفًا عن الخيارات السابقة.',
            'check_answer.in' => 'حدد رقم الإجابة الصحيحة.',
        ]);

        $review = [];
        foreach (preg_split('/\R/u', $data['review_text'] ?? '', -1, PREG_SPLIT_NO_EMPTY) as $line) {
            $pair = array_map('trim', explode('|', $line, 2));
            if (count($pair) !== 2 || in_array('', $pair, true) || isset($review[$pair[0]])) {
                throw ValidationException::withMessages(['review_text' => 'اكتب كل سؤال مختلف وإجابته في سطر واحد، وافصل بينهما بالرمز |.']);
            }
            $review[$pair[0]] = $pair[1];
        }

        $data['paragraphs'] = array_map('trim', preg_split('/\R/u', $data['body'], -1, PREG_SPLIT_NO_EMPTY));
        $data['review'] = $review;
        $data['walkthrough'] = $this->walkthrough($data['walkthrough'] ?? []);
        $data['knowledge_check'] = isset($data['check_prompt']) ? [
            'prompt' => $data['check_prompt'],
            'choices' => [$data['check_choice_1'], $data['check_choice_2'], $data['check_choice_3']],
            'answer' => (int) $data['check_answer'] - 1,
            'explanation' => $data['check_explanation'],
        ] : null;
        unset($data['body'], $data['review_text'], $data['check_prompt'], $data['check_choice_1'],
            $data['check_choice_2'], $data['check_choice_3'], $data['check_answer'], $data['check_explanation']);

        return $data;
    }

    private function walkthrough(array $sections): array
    {
        $result = [];
        foreach ($sections as $index => $section) {
            if (! empty($section['remove'])) {
                continue;
            }
            $entries = collect($section)->except('remove')->filter(fn ($value) => $value !== null);
            if ($entries->isEmpty()) {
                continue;
            }
            if (empty($section['heading']) || empty($section['explanation'])) {
                throw ValidationException::withMessages(["walkthrough.$index.heading" => 'اكتب عنوان القسم وشرحه.']);
            }
            if (isset($section['prompt']) !== isset($section['answer'])) {
                throw ValidationException::withMessages(["walkthrough.$index.prompt" => 'أضف سؤال التمرين وإجابته معًا.']);
            }
            $result[] = $entries->all();
        }

        return $result;
    }
}
