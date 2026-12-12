@extends('layouts.web12')
@section('title', $current['title'])

@push('head')
    <link href="{{ asset('web12/learning.css') }}" rel="stylesheet">
    <script src="{{ asset('web12/learning.js') }}" defer></script>
@endpush

@section('content')
@php($showSections = isset($current['sections']) && (empty($current['topics']) || $textbookExamples))
<div class="container section-space">
    <nav class="lesson-breadcrumb" aria-label="المسار الحالي">
        <a href="{{ route('student.lessons.index') }}">مكتبة الدروس</a>
        <i class="bi bi-chevron-left" aria-hidden="true"></i>
        <a href="{{ route('student.lessons.index', ['unit' => $current['unit']]) }}"><bdi>{{ $unit['label'] }}</bdi></a>
    </nav>

    <header class="learning-hero mb-4">
        <p class="learning-kicker"><i class="bi bi-{{ $unit['icon'] }}" aria-hidden="true"></i> {{ $unit['title'] }}</p>
        <h1>{{ $current['title'] }}</h1>
        <p>{{ $current['summary'] }}</p>
        <div class="lesson-meta">
            @isset($current['pages'])
            <a href="{{ route('student.textbook') }}#page={{ $current['pages'][0] + \App\Learning\Curriculum::TEXTBOOK_PAGE_OFFSET }}" target="_blank" rel="noopener">
                <i class="bi bi-book" aria-hidden="true"></i> صفحات الكتاب <bdi>{{ implode('–', $current['pages']) }}</bdi>
                <span class="visually-hidden">(يفتح في تبويب جديد)</span>
            </a>
            @endisset
            @if ($completed->containsStrict($current['slug']))
                <span><i class="bi bi-check-circle" aria-hidden="true"></i> مكتمل</span>
            @endif
        </div>
    </header>

    <div class="lesson-layout">
        <aside class="lesson-outline">
            <nav class="subject-card" aria-label="محتوى الدرس">
                <p class="fw-bold mb-2">في هذا الدرس</p>
                <a href="#objectives">ماذا ستتعلم؟</a>
                @if ($textbookTables)
                    <a href="#textbook-tables">جدول العمل</a>
                @endif
                @foreach ($current['topics'] ?? [] as $anchor => $topic)
                    <a href="{{ route('student.lessons.topic', [$current['slug'], $anchor]) }}">{{ $topic['title'] }}</a>
                @endforeach
                @if ($showSections)
                    <a href="#explanation">الشرح</a>
                @endif
                @isset($current['example'])
                <a href="#example">المثال التطبيقي</a>
                <a href="#practice">دورك الآن</a>
                <a href="#self-check">اختبر فهمك</a>
                @endisset
            </nav>
        </aside>
        <div class="lesson-body">
            <section class="subject-card lesson-section" id="objectives">
                <h2>ماذا ستتعلم؟</h2>
                <ul class="objective-list">
                    @foreach ($current['objectives'] as $objective)
                        <li><i class="bi bi-check2-circle" aria-hidden="true"></i>{{ $objective }}</li>
                    @endforeach
                </ul>
            </section>

            @if ($textbookTables)
                @include('learning.textbook-tables', ['sectionTitle' => 'جدول العمل في الكتاب'])
            @endif

            @if (isset($current['topics']))
                <section class="subject-card lesson-section" id="{{ $showSections ? 'lesson-topics' : 'explanation' }}">
                    <h2>موضوعات الدرس</h2>
                    <ol class="mb-0">
                        @forelse ($current['topics'] as $anchor => $topic)
                            <li><a href="{{ route('student.lessons.topic', [$current['slug'], $anchor]) }}">{{ $topic['title'] }}</a></li>
                        @empty
                            <li>لم تُنشر موضوعات هذا الدرس بعد.</li>
                        @endforelse
                    </ol>
                </section>
            @endif

            @if ($showSections)
                <section class="subject-card lesson-section" id="explanation">
                    <h2>الشرح</h2>
                    @foreach ($current['sections'] as $heading => $paragraph)
                        <h3>{{ $heading }}</h3>
                        <p>{{ $paragraph }}</p>
                        @if (isset($textbookExamples[$heading]))
                            @include('learning.textbook-examples', ['examples' => $textbookExamples[$heading]])
                        @endif
                    @endforeach
                    @if (isset($current['references']))
                        <ul class="mt-3 mb-0">
                            @foreach ($current['references'] as $title => $url)
                                <li><a href="{{ $url }}">{{ $title }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endif
            @isset($current['example'])
            <section class="subject-card lesson-section" id="example">
                <h2>المثال التطبيقي</h2>
                <p>{{ $current['example']['intro'] }}</p>
                <div class="lesson-code my-3">
                    <div class="code-toolbar">
                        <bdi>{{ $current['example']['filename'] }}</bdi>
                        <div class="d-flex gap-2">
                            <button hidden class="btn btn-sm btn-outline-light" type="button" data-copy-example>نسخ</button>
                            <a class="btn btn-sm btn-outline-light" href="{{ route('student.lessons.download', $current['slug']) }}"><i class="bi bi-download" aria-hidden="true"></i> تنزيل</a>
                        </div>
                    </div>
                    <pre dir="ltr" tabindex="0"><code data-example-code>{{ $current['example']['code'] }}</code></pre>
                    <p class="visually-hidden" role="status" data-copy-status></p>
                </div>
                <div class="lesson-result"><strong>ما الذي ستلاحظه؟</strong><p>{{ $current['example']['result'] }}</p></div>
            </section>

            <section class="subject-card lesson-section" id="practice">
                <h2>دورك الآن</h2>
                <p>{{ $current['practice']['task'] }}</p>
                <details class="lesson-hint">
                    <summary>أظهر التلميح</summary>
                    <p>{{ $current['practice']['hint'] }}</p>
                </details>
                <p class="mt-3"><strong>معيار التحقّق</strong> {{ $current['practice']['check'] }}</p>
            </section>

            <section class="subject-card lesson-section" id="self-check">
                <h2>اختبر فهمك</h2>
                <form data-self-check>
                    @foreach ($current['questions'] as $question)
                        <fieldset class="lesson-question">
                            <legend>{{ $question['prompt'] }}</legend>
                            @php($questionNumber = $loop->index)
                            @foreach ($question['choices'] as $choice)
                                <label class="lesson-choice">
                                    <input type="radio" name="question-{{ $questionNumber }}" required @if($loop->index === $question['answer']) data-correct @endif>
                                    <span>{{ $choice }}</span>
                                </label>
                            @endforeach
                            <div class="question-feedback" hidden>
                                <strong data-question-result></strong>
                                <p>{{ $question['why'] }}</p>
                            </div>
                        </fieldset>
                    @endforeach
                    <button class="btn btn-outline-primary mt-3" type="submit" hidden>تحقّق من إجاباتي</button>
                    <p class="mt-2" data-quiz-result role="status"></p>
                    <noscript>
                        <details class="lesson-hint">
                            <summary>عرض الإجابات وشرحها</summary>
                            <ol class="mb-0">
                                @foreach ($current['questions'] as $question)
                                    <li>{{ $question['choices'][$question['answer']] }}. {{ $question['why'] }}</li>
                                @endforeach
                            </ol>
                        </details>
                    </noscript>
                </form>
            </section>

            @endisset
            <div class="continue-panel" id="lesson-progress">
                <form method="post" action="{{ route('student.lessons.progress', $current['slug']) }}">
                    @csrf
                    @php($isComplete = $completed->containsStrict($current['slug']))
                    <input type="hidden" name="completed" value="{{ $isComplete ? '0' : '1' }}">
                    <button type="submit" class="btn {{ $isComplete ? 'btn-outline-primary' : 'btn-primary' }}">
                        {{ $isComplete ? 'إلغاء إكمال الدرس' : 'سجّل الدرس كمكتمل' }}
                    </button>
                </form>
                @if (session('lesson_status'))
                    <span class="lesson-completed" role="status">{{ session('lesson_status') }}</span>
                @endif
            </div>
            @if ($previous || $next)
                <nav class="lesson-pagination" aria-label="التنقل بين الدروس">
                    @if ($previous)
                        <a href="{{ route('student.lessons.show', $previous['slug']) }}"><small>الدرس السابق</small>{{ $previous['title'] }}</a>
                    @endif
                    @if ($next)
                        <a href="{{ route('student.lessons.show', $next['slug']) }}"><small>الدرس التالي</small>{{ $next['title'] }}</a>
                    @endif
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection
