@extends('layouts.admin')
@section('title', 'لوحة الإدارة')

@section('admin-content')
<section class="welcome-panel mb-4">
    <p class="eyebrow">لوحة الإدارة</p>
    <h1>مرحبًا، <bdi>{{ auth()->user()->name }}</bdi></h1>
</section>
<section class="row g-3" aria-label="إحصاءات الطلاب">
    @foreach ([
        ['إجمالي الطلاب المسجلين', $studentCount, 'people', 'indigo'],
        ['الطلاب النشطون', $activeStudentCount, 'person-check', 'teal'],
        ['الطلاب غير النشطين', $inactiveStudentCount, 'person-dash', 'blue'],
    ] as [$label, $count, $icon, $color])
        <div class="col-sm-6 col-xl-4">
            <div class="subject-card admin-stat h-100">
                <span class="subject-icon {{ $color }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
                <h2 class="h5 mb-1">{{ $label }}</h2>
                <strong>{{ number_format($count) }}</strong>
            </div>
        </div>
    @endforeach
</section>
@endsection
