@extends('layouts.web12')
@section('title', 'لوحة الطالب')

@push('head')
    <link href="{{ asset('web12/learning.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    $totalSections = $sectionProgress->sum('total');
    $doneSections = $sectionProgress->sum('done');
    $totalLessons = $units->sum(fn (array $unit) => count($unit['lessons']));
@endphp
<div class="container section-space student-dashboard">
    <header class="dashboard-heading mb-4">
        <div>
            <span class="page-eyebrow"><i class="bi bi-mortarboard" aria-hidden="true"></i> لوحة الطالب · الصف الثاني عشر</span>
            <h1>مرحبًا، <bdi>{{ auth()->user()->name }}</bdi></h1>
            <p>تابع تعلّمك واطّلع على تقدمك في المنهاج.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('student.lessons.index') }}">مكتبة الدروس <i class="bi bi-arrow-left" aria-hidden="true"></i></a>
    </header>

    @if ($notice = DB::table('platform_settings')->value('notice'))
        <div class="alert alert-primary text-break mb-4">{{ $notice }}</div>
    @endif

    <div class="row g-3 mb-4" aria-label="ملخص التقدم">
        <div class="col-sm-6 col-lg-4"><div class="dashboard-stat"><span class="dashboard-stat-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span><span class="dashboard-stat-label">الأقسام المكتملة</span><strong>{{ $doneSections }} <small>من {{ $totalSections }}</small></strong></div></div>
        <div class="col-sm-6 col-lg-4"><div class="dashboard-stat"><span class="dashboard-stat-icon"><i class="bi bi-journal-check" aria-hidden="true"></i></span><span class="dashboard-stat-label">الدروس المكتملة</span><strong>{{ $completed->count() }} <small>من {{ $totalLessons }}</small></strong></div></div>
        <div class="col-sm-6 col-lg-4"><div class="dashboard-stat"><span class="dashboard-stat-icon"><i class="bi bi-collection" aria-hidden="true"></i></span><span class="dashboard-stat-label">الوحدات المتاحة</span><strong>{{ $units->count() }}</strong></div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <section class="dashboard-panel h-100" aria-labelledby="next-lesson-title">
                <div class="panel-heading"><span class="panel-icon"><i class="bi bi-play-circle" aria-hidden="true"></i></span><span>تابع التعلّم</span></div>
                @if ($next)
                    <p class="small text-secondary mb-2">الدرس التالي</p>
                    <h2 id="next-lesson-title">{{ $next['title'] }}</h2>
                    <p>واصل من حيث توقفت، واستكشف موضوعات الدرس وأمثلته.</p>
                    <a class="btn btn-primary" href="{{ route('student.lessons.show', $next['slug']) }}">ابدأ الدرس <i class="bi bi-arrow-left" aria-hidden="true"></i></a>
                @else
                    <h2 id="next-lesson-title">أحسنت، أكملت الدروس المتاحة</h2>
                    <p>يمكنك مراجعة الدروس أو تجربة بنك الامتحانات.</p>
                    <a class="btn btn-primary" href="{{ route('student.exams') }}">افتح بنك الامتحانات</a>
                @endif
            </section>
        </div>
        <div class="col-lg-5">
            <section class="dashboard-panel h-100" aria-labelledby="unit-progress-title">
                <div class="panel-heading"><span class="panel-icon"><i class="bi bi-bar-chart" aria-hidden="true"></i></span><h2 id="unit-progress-title" class="h5 mb-0">التقدم حسب الوحدة</h2></div>
                <ul class="list-unstyled d-grid gap-3 mb-0">
                    @foreach ($sectionProgress as $key => $progress)
                        <li>
                            <div class="d-flex justify-content-between gap-2 mb-1 small"><span id="{{ $key }}-progress-label"><bdi>{{ $units[$key]['label'] }}</bdi></span><strong>{{ $progress['done'] }} من {{ $progress['total'] }}</strong></div>
                            @if ($progress['total'] > 0)<progress class="dashboard-progress" max="{{ $progress['total'] }}" value="{{ $progress['done'] }}" aria-labelledby="{{ $key }}-progress-label"></progress>@endif
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>

    <section aria-labelledby="quick-links-title">
        <h2 id="quick-links-title" class="h4 mb-3">ابدأ من هنا</h2>
        <div class="row g-3">
            @foreach ([
                ['folder2-open', 'الموارد الدراسية', 'حمّل الملفات والوسائط التي يشاركها المشرف.', 'subjects.index'],
                ['journal-text', 'مكتبة الدروس', 'ابحث عن درس أو موضوع وابدأ القراءة.', 'student.lessons.index'],
                ['clipboard-check', 'بنك الامتحانات', 'تدرّب على أسئلة الدروس والوحدات.', 'student.exams'],
            ] as [$icon, $title, $description, $route])
                <div class="col-md-4"><a class="dashboard-link h-100" href="{{ route($route) }}"><span class="panel-icon"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span><strong>{{ $title }}</strong><span>{{ $description }}</span><i class="bi bi-arrow-left" aria-hidden="true"></i></a></div>
            @endforeach
        </div>
    </section>
</div>
@endsection
