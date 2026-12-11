@extends('layouts.admin')
@section('title', $topic->exists ? 'تعديل الموضوع' : 'إضافة موضوع')
@section('admin-content')
<h1>{{ $topic->exists ? 'تعديل الموضوع' : 'إضافة موضوع' }}</h1>
<form class="subject-card" method="post" action="{{ $topic->exists ? route('admin.topics.update', $topic) : route('admin.topics.store') }}">
    @csrf
    @if ($topic->exists) @method('PATCH') @endif
    <label class="form-label mt-2" for="lesson">الدرس</label>
    <select class="form-select" name="lesson_slug" id="lesson" required>
        @foreach ($lessons as $slug => $title)
            <option value="{{ $slug }}" @selected(old('lesson_slug', $topic->lesson_slug) === $slug)>{{ $title }}</option>
        @endforeach
    </select>
    @error('lesson_slug') <p class="text-danger">{{ $message }}</p> @enderror
    @foreach (['title' => 'عنوان الموضوع', 'position' => 'الترتيب داخل الدرس', 'page' => 'رقم الصفحة المطبوعة في الكتاب'] as $field => $label)
        <label class="form-label mt-3" for="{{ $field }}">{{ $label }}</label>
        <input class="form-control" id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'title' ? 'text' : 'number' }}" value="{{ old($field, $topic->$field) }}" required>
        @error($field) <p class="text-danger">{{ $message }}</p> @enderror
    @endforeach
    @php
        $reviewText = collect($topic->review)->map(fn ($answer, $question) => "$question | $answer")->implode("\n");
        $fields = [
            'takeaway' => ['الفكرة الأساسية بجملة بسيطة (اختياري)', $topic->takeaway, 2],
            'body' => ['الشرح، فقرة في كل سطر', implode("\n", $topic->paragraphs ?? []), 8],
            'code' => ['كود المثال (اختياري)', $topic->code, 6],
            'result' => ['نتيجة المثال (اختياري)', $topic->result, 2],
            'review_text' => ['المراجعة (اختياري): سؤال | إجابة في كل سطر', $reviewText, 4],
        ];
    @endphp
    @foreach ($fields as $field => [$label, $value, $rows])
        <label class="form-label mt-3" for="{{ $field }}">{{ $label }}</label>
        <textarea class="form-control" id="{{ $field }}" name="{{ $field }}" rows="{{ $rows }}" @if($field === 'code') dir="ltr" @endif @required($field === 'body')>{{ old($field, $value) }}</textarea>
        @error($field) <p class="text-danger">{{ $message }}</p> @enderror
    @endforeach
    <fieldset class="border rounded-3 p-3 mt-4">
        <legend class="float-none w-auto px-2 fs-6">سؤال التحقق السريع (اختياري)</legend>
        @php($check = $topic->knowledge_check ?? [])
        @foreach ([
            'check_prompt' => ['السؤال', $check['prompt'] ?? ''],
            'check_choice_1' => ['الخيار الأول', $check['choices'][0] ?? ''],
            'check_choice_2' => ['الخيار الثاني', $check['choices'][1] ?? ''],
            'check_choice_3' => ['الخيار الثالث', $check['choices'][2] ?? ''],
            'check_explanation' => ['تفسير الإجابة', $check['explanation'] ?? ''],
        ] as $field => [$label, $value])
            <label class="form-label mt-2" for="{{ $field }}">{{ $label }}</label>
            <input class="form-control" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $value) }}">
            @error($field) <p class="text-danger">{{ $message }}</p> @enderror
        @endforeach
        <label class="form-label mt-2" for="check_answer">رقم الخيار الصحيح</label>
        <select class="form-select" id="check_answer" name="check_answer">
            <option value="">اختر الرقم</option>
            @foreach ([1, 2, 3] as $number)
                <option value="{{ $number }}" @selected((string) old('check_answer', isset($check['answer']) ? $check['answer'] + 1 : '') === (string) $number)>{{ $number }}</option>
            @endforeach
        </select>
        @error('check_answer') <p class="text-danger">{{ $message }}</p> @enderror
    </fieldset>
    <fieldset class="border rounded-3 p-3 mt-4">
        <legend class="float-none w-auto px-2 fs-6">عناوين الكتاب والشرح المبسّط</legend>
        @php($steps = array_filter((array) old('walkthrough', $topic->walkthrough ?? []), 'is_array'))
        @foreach (array_slice([...$steps, []], 0, 12) as $index => $step)
            <details class="border rounded-3 p-2 mb-2" @if($errors->has("walkthrough.$index.*")) open @endif>
                <summary>{{ $step['heading'] ?? 'إضافة قسم جديد' }}</summary>
                @foreach (['heading' => 'العنوان كما ورد في الكتاب', 'explanation' => 'الشرح المبسّط', 'code' => 'كود المثال', 'prompt' => 'سؤال التمرين', 'answer' => 'الإجابة وتفسيرها'] as $field => $label)
                    <label class="form-label mt-2" for="step-{{ $index }}-{{ $field }}">{{ $label }}</label>
                    <textarea class="form-control" id="step-{{ $index }}-{{ $field }}" name="walkthrough[{{ $index }}][{{ $field }}]" rows="{{ $field === 'code' ? 4 : 2 }}" @if($field === 'code') dir="ltr" @endif>{{ $step[$field] ?? '' }}</textarea>
                    @error("walkthrough.$index.$field") <p class="text-danger">{{ $message }}</p> @enderror
                @endforeach
                @if (! empty($step['heading']))
                    <label class="form-check-label mt-2">
                        <input class="form-check-input" type="checkbox" name="walkthrough[{{ $index }}][remove]" value="1" @checked($step['remove'] ?? false)> إزالة هذا القسم
                    </label>
                @endif
            </details>
        @endforeach
        @error('walkthrough') <p class="text-danger">{{ $message }}</p> @enderror
    </fieldset>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">حفظ الموضوع</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.topics.index') }}">إلغاء</a>
    </div>
</form>
@endsection
