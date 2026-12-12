@extends('layouts.admin')
@section('title', 'النتائج والتقارير')
@section('admin-content')
<x-admin.directory title="نتائج الطلاب والتقارير" :rows="$results" :columns="['الطالب', 'الامتحان', 'النتيجة', 'وقت التسليم']" empty="لا توجد نتائج مطابقة.">
    <x-slot:toolbar>
        @include('admin.validation')
        <form class="row g-3 align-items-end mx-1 mb-4">
            <label class="col-sm-6">الطالب<input type="search" class="form-control" name="student" placeholder="الاسم أو اسم المستخدم" value="{{ request('student') }}"></label>
            <label class="col-sm-6">الامتحان<select class="form-select" name="exam">
                <option value="">جميع الامتحانات والتدريبات</option>
                @foreach ($exams as $id => $title)
                    <option value="{{ $id }}" @selected(request('exam') == $id)>{{ $title }}</option>
                @endforeach
            </select></label>
            <label class="col-sm-4">من<input class="form-control" type="date" name="from" value="{{ request('from') }}"></label>
            <label class="col-sm-4">إلى<input class="form-control" type="date" name="to" value="{{ request('to') }}"></label>
            <div class="col-sm-4"><x-admin.tool type="submit" class="primary" icon="bar-chart" label="عرض التقرير" />
                <x-admin.tool :href="route('admin.results')" icon="x-lg" label="مسح التصفية" /></div>
        </form>
        <div class="row g-2 mx-2 mb-3">
            @foreach (['الطلاب المشاركون' => $stats->students, 'المحاولات المسلّمة' => $stats->attempts, 'متوسط النتائج' => $stats->attempts ? round($stats->average, 1).'%' : '—'] as $label => $value)
                <div class="col-md-4"><div class="subject-card admin-stat">{{ $label }}<strong class="d-block">{{ $value }}</strong></div></div>
            @endforeach
        </div>
        @if ($groups->count())
            <section class="subject-card mx-3 mb-3">
                <h2 class="h5">متوسط النتائج حسب الوحدة</h2>
                @foreach ($groups as $group)
                    <label class="d-block mb-2">{{ $units[$group->unit] }} · {{ $group->attempts }} محاولات · {{ round($group->average, 1) }}%
                        <progress class="w-100 d-block" max="100" value="{{ $group->average }}"></progress>
                    </label>
                @endforeach
            </section>
        @endif
        <h2 class="h5 px-3">سجل النتائج</h2>
    </x-slot:toolbar>
    @foreach ($results as $row)
        <tr class="admin-row">
            <th scope="row"><bdi>{{ $row->name }}</bdi><small class="d-block text-secondary"><bdi>{{ $row->username }}</bdi></small></th>
            <td class="admin-detail">{{ $row->title }} @unless($row->exam_id)<small> · تدريب</small>@endunless</td>
            <td><span class="admin-state">{{ $row->correct }} من {{ $row->total }} ({{ round(100 * $row->correct / $row->total) }}%)</span></td>
            <td><bdi>{{ $row->submitted_at }}</bdi></td>
        </tr>
    @endforeach
</x-admin.directory>
@endsection
