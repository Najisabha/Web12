@extends('layouts.web12')
@section('title', 'مكتبة الدروس')

@push('head')
    <link href="{{ asset('web12/learning.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container section-space">
    <header class="learning-hero mb-4">
        <h1>مكتبة الدروس</h1>
        <p class="mb-0">اختر مسارًا أو ابحث عن موضوع في منهج الصف الثاني عشر.</p>
    </header>

    <nav class="learning-filters mb-3" aria-label="تصفية الدروس حسب المسار">
        <a class="btn {{ $unit === '' ? 'btn-primary' : 'btn-outline-primary' }}" @if($unit === '') aria-current="page" @endif href="{{ route('student.lessons.index', $search === '' ? [] : ['q' => $search]) }}">كل الدروس</a>
        @foreach ($units as $key => $item)
            <a class="btn {{ $unit === $key ? 'btn-primary' : 'btn-outline-primary' }}" @if($unit === $key) aria-current="page" @endif href="{{ route('student.lessons.index', ['unit' => $key] + ($search === '' ? [] : ['q' => $search])) }}"><bdi>{{ $item['label'] }}</bdi></a>
        @endforeach
    </nav>

    <form class="subject-card learning-search mb-4" method="get" action="{{ route('student.lessons.index') }}" role="search">
        @if ($unit !== '')
            <input type="hidden" name="unit" value="{{ $unit }}">
        @endif
        <label class="form-label" for="lesson-search">البحث في الدروس</label>
        <div class="d-flex flex-wrap gap-2">
            <input class="form-control" id="lesson-search" type="search" name="q" value="{{ $search }}" maxlength="120" placeholder="مثل: الحلقات أو SELECT أو القوالب">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i> بحث</button>
            @if ($search !== '')
                <a class="btn btn-outline-secondary" href="{{ route('student.lessons.index', $unit === '' ? [] : ['unit' => $unit]) }}">مسح البحث</a>
            @endif
        </div>
    </form>

    @if ($results->isEmpty())
        <div class="subject-card text-center py-5">
            <i class="bi bi-search fs-3" aria-hidden="true"></i>
            <h2 class="h5 mt-3 mb-2">لا توجد دروس مطابقة</h2>
            <p>جرّب كلمة أقصر أو ابحث في جميع المسارات.</p>
        </div>
    @else
        @foreach ($results->groupBy('unit') as $key => $unitLessons)
            <section class="library-group mb-4" aria-labelledby="unit-{{ $key }}">
                <header class="d-flex align-items-center gap-3 mb-3">
                    <span class="subject-icon {{ $units[$key]['tone'] }} mb-0"><i class="bi bi-{{ $units[$key]['icon'] }}" aria-hidden="true"></i></span>
                    <h2 id="unit-{{ $key }}" class="h4 mb-0">{{ $units[$key]['title'] }}</h2>
                </header>
                    @foreach ($unitLessons->filter(fn ($lesson) => isset($lesson['topics'])) as $lesson)
                        <section class="library-chapter mb-4" aria-labelledby="chapter-{{ $lesson['slug'] }}">
                            <header class="mb-3">
                                <h3 id="chapter-{{ $lesson['slug'] }}" class="h5 mb-2">
                                    <a href="{{ route('student.lessons.show', $lesson['slug']) }}">{{ $lesson['title'] }}</a>
                                </h3>
                                <div class="lesson-meta">
                                    <span>{{ count($lesson['topics']) }} موضوعًا</span>
                                    @if ($completed->containsStrict($lesson['slug']))
                                        <span class="lesson-completed"><i class="bi bi-check-circle" aria-hidden="true"></i> مكتمل</span>
                                    @endif
                                </div>
                            </header>
                            <div class="row g-3">
                                @foreach ($lesson['topics'] as $anchor => $topic)
                                    <div class="col-sm-6 col-lg-4">
                                        <article class="subject-card lesson-card h-100">
                                            <h4 class="h6 mb-2">
                                                <a class="stretched-link" href="{{ route('student.lessons.topic', [$lesson['slug'], $anchor]) }}">{{ $topic['title'] }}</a>
                                            </h4>
                                            <span class="lesson-meta"><span>ص. {{ $topic['page'] }}</span></span>
                                        </article>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                <div class="row g-3">
                    @foreach ($unitLessons->reject(fn ($lesson) => isset($lesson['topics'])) as $lesson)
                        <div class="col-md-6 col-xl-4">
                            <article class="subject-card lesson-card h-100">
                                <div class="lesson-meta mb-2">
                                    <span><i class="bi bi-clock" aria-hidden="true"></i> {{ $lesson['minutes'] }} د</span>
                                    @if ($completed->containsStrict($lesson['slug']))
                                        <span class="lesson-completed"><i class="bi bi-check-circle" aria-hidden="true"></i> مكتمل</span>
                                    @endif
                                </div>
                                <h3 class="h5 mb-2"><a class="stretched-link" href="{{ route('student.lessons.show', $lesson['slug']) }}">{{ $lesson['title'] }}</a></h3>
                                <p>{{ $lesson['summary'] }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    @endif
</div>
@endsection
