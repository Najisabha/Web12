@extends('layouts.admin')
@section('title', $title)
@section('admin-content')
@php
    $new = !$record;
    $formOpen = $record || request()->boolean('new') || ($errors->any() && !$errors->has('workbook') && !$errors->has('confirmed'));
    $index = route('admin.manage', $section);
    $question = $section === 'questions';
    $catalog = $key === 'slug';
@endphp
@if (!$formOpen)
    @include('admin.validation')
@endif
@if ($formOpen)
<form class="subject-card mb-4" action="{{ route('admin.manage.save', [$section, $record?->$key]) }}" method="post">
    @csrf
    <h2 class="h5">{{ $new ? 'إضافة' : 'تعديل' }} · {{ $title }}</h2>
    @include('admin.validation')
    <div class="row g-3">
        @if ($section === 'units')
            <label class="col-md-6">اسم المادة
                <input class="form-control" name="label" maxlength="80" value="{{ old('label', $record?->label) }}" required>
            </label>
        @elseif ($section === 'lessons')
            <label class="col-md-6">الوحدة
                <select class="form-select" name="unit" required>
                    @foreach ($units as $slug => $unit)
                        <option value="{{ $slug }}" @selected(old('unit', $record?->unit) === $slug)>{{ $unit['label'] }}</option>
                    @endforeach
                </select>
            </label>
        @else
            <label class="col-md-8">الدرس
                <select class="form-select" name="lesson" required>
                    @foreach ($lessons as $slug => $name)
                        <option value="{{ $slug }}" @selected(old('lesson', $record?->lesson) === $slug)>{{ $name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="col-md-4">الصعوبة
                <select class="form-select" name="level" required>
                    @foreach ($levels as $level => $name)
                        <option value="{{ $level }}" @selected(old('level', $record?->level) === $level)>{{ $name }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        @if ($question)
            <label>نص السؤال<textarea class="form-control" name="prompt" required>{{ old('prompt', $record?->prompt) }}</textarea></label>
            <label class="col-md-8">الخيارات، كل خيار في سطر
                <textarea class="form-control" name="choices" rows="5" required>{{ old('choices', $record ? implode("\n", json_decode($record->choices)) : '') }}</textarea>
            </label>
            <label class="col-md-4">رقم الإجابة الصحيحة
                <input class="form-control" type="number" name="answer" min="1" max="8" required value="{{ old('answer', ($record?->answer ?? 0) + 1) }}">
            </label>
            <label>التفسير<textarea class="form-control" name="explanation" required>{{ old('explanation', $record?->explanation) }}</textarea></label>
        @else
            <label class="{{ $catalog ? 'col-md-6' : 'col-12' }}">العنوان
                <input class="form-control" name="title" maxlength="180" value="{{ old('title', $record?->title) }}" required>
            </label>
        @endif
        @if ($catalog)
            <label>الوصف<textarea class="form-control" name="summary" required>{{ old('summary', $record?->summary) }}</textarea></label>
            <label class="col-md-6">الترتيب<input type="number" class="form-control" name="position" min="1" max="10000" required value="{{ old('position', $record?->position ?? 1) }}"></label>
        @elseif (!$question)
            <label class="col-md-6">عدد الأسئلة<input type="number" class="form-control" name="amount" min="1" max="50" required value="{{ old('amount', $record?->amount ?? 5) }}"></label>
        @endif
        @if ($section === 'exams')
            <label class="col-md-6">المدة بالدقائق<input type="number" class="form-control" name="minutes" min="1" max="180" required value="{{ old('minutes', $record?->minutes ?? 20) }}"></label>
        @endif
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <input type="hidden" name="published" value="0">
            <label><input type="checkbox" class="form-check-input" name="published" value="1" @checked(old('published', $record?->published ?? false))> نشر للطلاب</label>
            <x-admin.tool class="primary" type="submit" icon="check-lg" label="حفظ" />
            <x-admin.tool :href="$index" icon="x-lg" label="إلغاء" />
        </div>
    </div>
</form>
@endif
@php
    $noun = ['units'=>'وحدة', 'lessons'=>'درس', 'questions'=>'سؤال', 'exams'=>'امتحان'][$section];
    $columns = match ($section) {
        'units' => ['العنوان', 'الوحدة', 'عدد الدروس'],
        'lessons' => ['عنوان الدرس', 'الوحدة'],
        'questions' => ['السؤال', 'الوحدة', 'الدرس', 'مستوى الصعوبة'],
        default => ['العنوان', 'التفاصيل'],
    };
@endphp
<x-admin.directory :title="$title" :rows="$rows" :url="$index" :search="$search" :placeholder="'ابحث في '.$title"
    :columns="[...$columns, 'الحالة', 'الإجراءات']">
    <x-slot:create>
        <div class="d-flex gap-2 flex-wrap">
        <x-admin.tool class="primary" icon="plus-lg" :label="'إضافة '.$noun" :href="$index.'?new=1'" />
        @if ($question)
            <x-admin.tool icon="file-earmark-arrow-up" label="استيراد الأسئلة من Excel" id="open-import" aria-haspopup="dialog" />
            <x-admin.tool icon="file-earmark-arrow-down" label="تصدير كل الأسئلة إلى Excel" :href="route('admin.questions.export')" />
            <x-admin.tool class="remove" icon="trash3" label="حذف الكل" :data-delete-url="route('admin.questions.clear')" :data-delete-name="'جميع أسئلة البنك ('.$bankCount.') بما فيها الأسئلة خارج التصفية الحالية نهائيًا'" aria-haspopup="dialog" :disabled="!$bankCount" />
        @endif
        </div>
    </x-slot:create>
    @if ($section === 'lessons')
        <x-slot:filter><x-admin.unit-filter :units="$units" /></x-slot:filter>
    @elseif ($question)
        <x-slot:filter>
            <x-admin.unit-filter :units="$units" />
            <x-admin.lesson-filter :lessons="$lessons" :lesson-units="$lessonUnits" />
            <select class="form-select" name="level" aria-label="تصفية حسب مستوى الصعوبة">
                <option value="">كل المستويات</option>
                @foreach ($levels as $value => $label)
                    <option value="{{ $value }}" @selected(request('level') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </x-slot:filter>
    @elseif (!$catalog)
        <x-slot:filter><x-admin.lesson-filter :lessons="$lessons" /></x-slot:filter>
    @endif
    @foreach ($rows as $row)
        <tr class="admin-row">
            <th scope="row">{{ $question ? $row->prompt : $row->title }}</th>
            @if ($catalog)
                <td class="admin-detail admin-unit">
                    <span class="d-md-none">الوحدة</span>
                    <bdi>{{ $section === 'units' ? $row->label : $units[$row->unit]['label'] }}</bdi>
                </td>
                @if ($section === 'units')
                    <td class="admin-metric">
                        <span class="d-md-none">عدد الدروس</span>
                        <strong>{{ count($units[$row->slug]['lessons']) }}</strong>
                    </td>
                @endif
            @elseif ($question)
                @foreach (['الوحدة' => $units[$lessonUnits[$row->lesson]]['label'], 'الدرس' => $lessons[$row->lesson], 'مستوى الصعوبة' => $levels[$row->level]] as $label => $value)
                    <td class="admin-detail bank-detail"><span class="d-md-none">{{ $label }}</span><bdi>{{ $value }}</bdi></td>
                @endforeach
            @else
                <td class="admin-detail">
                    {{ $lessons[$row->lesson] }} · {{ $levels[$row->level] }}
                    @unless ($question) · {{ $row->amount }} أسئلة · {{ $row->minutes }} د @endunless
                </td>
            @endif
            <td><span @class(['admin-state', 'enabled' => $row->published])>{{ $row->published ? 'منشور' : 'مخفي' }}</span></td>
            <td>
                <div class="admin-actions">
                    <x-admin.tool icon="pencil-square" :label="'تعديل '.$noun" :href="$index.'?edit='.$row->$key" />
                    @if ($question)
                        <x-admin.tool class="remove" icon="trash3" label="حذف السؤال" :data-delete-url="route('admin.questions.destroy', $row->id)" :data-delete-name="$row->prompt" aria-haspopup="dialog" />
                    @endif
                </div>
            </td>
        </tr>
    @endforeach
</x-admin.directory>
@if ($question)
    <x-admin.delete-dialog title="تأكيد الحذف" message="هل تريد حذف" />
    <dialog id="bank-import" aria-labelledby="import-title">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h4 mb-0" id="import-title">استيراد الأسئلة من Excel</h2>
            <form method="dialog"><button class="btn-close" aria-label="إغلاق"></button></form>
        </div>
        <form action="{{ route('admin.questions.import') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input aria-label="ملف Excel" id="workbook" class="form-control mt-2 mb-3" type="file" name="workbook" accept=".xlsx" required>
            <div role="status" class="mb-2" hidden></div>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-primary">ابدأ الاستيراد</button>
                <a class="btn btn-outline-primary" href="{{ route('admin.questions.template') }}">تنزيل قالب</a>
            </div>
        </form>
    </dialog>
@endif
@endsection
