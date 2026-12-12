@extends('layouts.web12')
@section('title', 'لوحة الطالب')

@push('head')
    <link href="{{ asset('web12/learning.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    $completedByUnit = collect($units)->map(fn (array $unit) => $completed->intersect(array_keys($unit['lessons']))->count());
@endphp
<div class="container section-space">
    @if ($notice = DB::table('platform_settings')->value('notice'))
        <div class="alert alert-primary text-break">{{ $notice }}</div>
    @endif
    <section class="learning-hero mb-5">
        <div class="row align-items-center g-4">
            <div class="col-lg">
                <p class="learning-kicker"><i class="bi bi-mortarboard" aria-hidden="true"></i> الصف الثاني عشر</p>
                <h1>مرحبًا، <bdi>{{ auth()->user()->name }}</bdi></h1>
                <p>اكتشف دروس المنهج، وجرّب الأمثلة، وسجّل تقدّمك بعد كل درس.</p>
                <a class="btn btn-light" href="{{ route('student.lessons.index') }}">افتح مكتبة الدروس <i class="bi bi-arrow-left" aria-hidden="true"></i></a>
            </div>
            <div class="col-lg-4">
                @if ($notice = DB::table('platform_settings')->value('notice'))
        <div class="alert alert-primary text-break">{{ $notice }}</div>
    @endif
    <section class="learning-hero-progress" aria-labelledby="unit-progress-title">
                    <h2 id="unit-progress-title" class="h6 mb-3"><i class="bi bi-check2-circle" aria-hidden="true"></i> الأقسام المكتملة</h2>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        @foreach ($sectionProgress as $key => $progress)
                            <li>
                                <div class="d-flex flex-wrap justify-content-between column-gap-2 small">
                                    <span id="{{ $key }}-progress-label">وحدة <bdi>{{ $units[$key]['label'] }}</bdi></span>
                                    <span>{{ $progress['done'] }} من {{ $progress['total'] }}</span>
                                </div>
                                @if ($progress['total'] > 0)
                                    <progress class="d-block" max="{{ $progress['total'] }}" value="{{ $progress['done'] }}" aria-labelledby="{{ $key }}-progress-label"></progress>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>
        </div>
    </section>

    @if ($next)
        <section class="continue-panel mb-5" aria-labelledby="continue-title">
            <div>
                <h2 id="continue-title" class="h6 mb-1">الدرس التالي</h2>
                <p class="h5 mb-0">{{ $next['title'] }}</p>
            </div>
            <a class="btn btn-primary" href="{{ route('student.lessons.show', $next['slug']) }}">ابدأ الدرس</a>
        </section>
    @endif

    <section aria-labelledby="student-subjects">
        <h2 id="student-subjects">مسارات التعلّم</h2>
        <div class="row g-3">
            @foreach ($units as $key => $unit)
                @php
                    $unitCompleted = $completedByUnit[$key];
                    $total = count($unit['lessons']);
                @endphp
                <div class="col-md-4">
                    <article class="subject-card d-flex flex-column h-100">
                        <span class="subject-icon {{ $unit['tone'] }}"><i class="bi bi-{{ $unit['icon'] }}" aria-hidden="true"></i></span>
                        <h3>{{ $unit['title'] }}</h3>
                        <p class="mb-3">{{ $unit['summary'] }}</p>
                        <p class="small mt-auto mb-2">{{ $unitCompleted }} من {{ $total }} دروس</p>
                        <a class="btn btn-outline-primary align-self-start" href="{{ route('student.lessons.index', ['unit' => $key]) }}">عرض دروس <bdi>{{ $unit['label'] }}</bdi></a>
                    </article>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
