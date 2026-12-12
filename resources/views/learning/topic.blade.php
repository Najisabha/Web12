@extends('layouts.web12')
@section('title', $topic['title'])

@push('head')
    <link href="{{ asset('web12/learning.css') }}" rel="stylesheet">
    <link href="{{ asset('web12/topic.css') }}" rel="stylesheet">
    <script src="{{ asset('web12/learning.js') }}" defer></script>
@endpush

@section('content')
@php
    $check = $topic['knowledge_check'] ?? null;
    $highlightTypes = in_array($lesson['unit'], ['php', 'mysql'], true);
    $inlineTableTitles = collect($textbookActivities)
        ->pluck('sequence')
        ->concat(array_column(array_column($textbookExamples, 'transcription'), 'sequence'))
        ->flatMap(fn ($sequence) => array_column($sequence, 'table'));
    $standaloneTables = array_filter($textbookTables, fn ($table) => ! $inlineTableTitles->contains($table['title']));
    $tableAnchor = $standaloneTables ? 'textbook-tables' : 'textbook-tables-'.md5($inlineTableTitles->first() ?? '');
@endphp
<div class="container topic-shell">
    <nav class="lesson-breadcrumb topic-breadcrumb" aria-label="المسار الحالي">
        <a href="{{ route('student.lessons.index', ['unit' => $lesson['unit']]) }}">مكتبة الدروس</a>
        <i class="bi bi-chevron-left" aria-hidden="true"></i>
        <a href="{{ route('student.lessons.show', $lesson['slug']) }}">{{ $lesson['title'] }}</a>
    </nav>

    <header class="topic-hero">
        <div class="topic-meta">
            <span><i class="bi bi-signpost-split" aria-hidden="true"></i> الموضوع {{ $topicNumber }} من {{ $topicCount }}</span>
            <a href="{{ route('student.textbook') }}#page={{ $topic['page'] + \App\Learning\Curriculum::TEXTBOOK_PAGE_OFFSET }}" target="_blank" rel="noopener">
                <i class="bi bi-book" aria-hidden="true"></i> صفحة {{ $topic['page'] }} في الكتاب
                <span class="visually-hidden"> (تبويب جديد)</span>
            </a>
        </div>
        <h1 id="{{ $topic['slug'] }}-heading"><x-learning.data-type-text :text="$topic['title']" :enabled="$highlightTypes" /></h1>
        @if ($topic['takeaway'] ?? null)
            <p class="topic-takeaway"><x-learning.data-type-text :text="$topic['takeaway']" :enabled="$highlightTypes" /></p>
        @endif
        <i class="bi bi-code-slash topic-hero-art" aria-hidden="true"></i>
    </header>

    <div class="topic-layout">
        <aside class="topic-aside">
            <nav class="topic-map" aria-label="أقسام الموضوع">
                <p class="topic-map-title">في هذه الصفحة</p>
                @if ($textbookTables)
                    <a href="#{{ $tableAnchor }}"><i class="bi bi-table" aria-hidden="true"></i> جداول الكتاب</a>
                @endif
                @if ($syntaxGuides)
                    <a href="#topic-syntax"><i class="bi bi-braces" aria-hidden="true"></i> الصيغة ولماذا نكتبها</a>
                @endif
                <a href="#topic-explanation"><i class="bi bi-lightbulb" aria-hidden="true"></i> الفكرة والشرح</a>
                @if ($textbookExamples)
                    <a href="#textbook-examples"><i class="bi bi-book" aria-hidden="true"></i> أمثلة الكتاب</a>
                @endif
                @if ($textbookActivities)
                    <a href="#textbook-activities"><i class="bi bi-pencil-square" aria-hidden="true"></i> أنشطة الكتاب</a>
                @endif
                @if (($topic['code'] ?? null) || ($topic['result'] ?? null))
                    <a href="#topic-example"><i class="bi bi-code-square" aria-hidden="true"></i> المثال</a>
                @endif
                @if ($check)
                    <a href="#topic-check"><i class="bi bi-patch-check" aria-hidden="true"></i> اختبر فهمك</a>
                @endif
                @if ($textbookQuestions)
                    <a href="#topic-unit-check"><i class="bi bi-patch-check" aria-hidden="true"></i> أسئلة الاختيار من متعدد</a>
                @endif
                @if (! empty($topic['review']))
                    <a href="#topic-review"><i class="bi bi-card-checklist" aria-hidden="true"></i> راجع إجاباتك</a>
                @endif
            </nav>
        </aside>

        <article class="topic-content" aria-labelledby="{{ $topic['slug'] }}-heading">
            @if ($standaloneTables)
                @include('learning.textbook-tables', ['sectionTitle' => 'جداول الكتاب', 'textbookTables' => $standaloneTables])
            @endif
            @if ($syntaxGuides)
                @include('learning.topic-syntax')
            @endif
            <section class="topic-panel" id="topic-explanation" aria-labelledby="topic-explanation-heading">
                <h2 id="topic-explanation-heading"><span class="topic-icon indigo"><i class="bi bi-lightbulb" aria-hidden="true"></i></span> الفكرة والشرح</h2>
                @foreach ($topic['walkthrough'] ?? [] as $step)
                    <div class="topic-walkthrough">
                        @if (count($topic['walkthrough']) > 1 || $step['heading'] !== $topic['title'])
                            <h3><x-learning.data-type-text :text="$step['heading']" :enabled="$highlightTypes" /></h3>
                        @endif
                        <p class="topic-reading"><x-learning.data-type-text :text="$step['explanation']" :enabled="$highlightTypes" /></p>
                        @if ($step['code'] ?? null)
                            <div class="lesson-code topic-code">
                                <div class="code-toolbar">
                                    <span>مثال</span>
                                    <button hidden class="btn btn-sm btn-outline-light" type="button" data-copy-example>نسخ الكود</button>
                                </div>
                                <pre dir="ltr" tabindex="0" aria-label="كود المثال"><code data-example-code>{{ $step['code'] }}</code></pre>
                                <p class="visually-hidden px-3 pb-2" role="status" data-copy-status></p>
                            </div>
                        @endif
                        @if (isset($step['prompt'], $step['answer']))
                            <details class="topic-reveal">
                                <summary><i class="bi bi-pencil-square" aria-hidden="true"></i> <x-learning.data-type-text :text="$step['prompt']" :enabled="$highlightTypes" /></summary>
                                <p><x-learning.data-type-text :text="$step['answer']" :enabled="$highlightTypes" /></p>
                            </details>
                        @endif
                    </div>
                @endforeach
                @if (! empty($topic['walkthrough']))
                    <details class="topic-reveal topic-more">
                        <summary>الشرح التفصيلي</summary>
                @endif
                <div class="topic-reading">
                    @foreach ($topic['paragraphs'] as $paragraph)
                        <p><x-learning.data-type-text :text="$paragraph" :enabled="$highlightTypes" /></p>
                    @endforeach
                </div>
                @if (! empty($topic['walkthrough']))
                    </details>
                @endif
            </section>

            @if ($textbookExamples)
                <section class="topic-panel" id="textbook-examples" aria-labelledby="textbook-examples-heading">
                    <h2 id="textbook-examples-heading"><span class="topic-icon blue"><i class="bi bi-book" aria-hidden="true"></i></span> أمثلة الكتاب</h2>
                    @include('learning.textbook-examples', ['examples' => $textbookExamples])
                </section>
            @endif

            @includeWhen($textbookActivities && ! $textbookQuestions, 'learning.textbook-activities')

            @if (($topic['code'] ?? null) || ($topic['result'] ?? null))
                <section class="topic-panel" id="topic-example" aria-labelledby="topic-example-heading">
                    <h2 id="topic-example-heading"><span class="topic-icon blue"><i class="bi bi-code-square" aria-hidden="true"></i></span> شاهد المثال</h2>
                    @if ($topic['code'] ?? null)
                        <div class="lesson-code topic-code">
                            <div class="code-toolbar">
                                <span>مثال الموضوع</span>
                                <button hidden class="btn btn-sm btn-outline-light" type="button" data-copy-example>نسخ الكود</button>
                            </div>
                            <pre dir="ltr" tabindex="0" aria-label="كود المثال"><code data-example-code>{{ $topic['code'] }}</code></pre>
                            <p class="visually-hidden px-3 pb-2" role="status" data-copy-status></p>
                        </div>
                    @endif
                    @if ($topic['result'] ?? null)
                        <details class="topic-reveal">
                            <summary><i class="bi bi-eye" aria-hidden="true"></i> توقّع النتيجة ثم اكشفها</summary>
                            <p><x-learning.data-type-text :text="$topic['result']" :enabled="$highlightTypes" /></p>
                        </details>
                    @endif
                </section>
            @endif

            @if ($check)
                <section class="topic-panel topic-check" id="topic-check" aria-labelledby="topic-check-heading">
                    <h2 id="topic-check-heading"><span class="topic-icon teal"><i class="bi bi-patch-check" aria-hidden="true"></i></span> اختبر فهمك</h2>
                    <form data-self-check data-topic-check>
                        <fieldset class="lesson-question">
                        <legend><x-learning.data-type-text :text="$check['prompt']" :enabled="$highlightTypes" /></legend>
                            @foreach ($check['choices'] as $choice)
                                <label class="lesson-choice">
                                    <input type="radio" name="topic-answer" required @if($loop->index === $check['answer']) data-correct @endif>
                                    <span><x-learning.data-type-text :text="$choice" :enabled="$highlightTypes" /></span>
                                </label>
                            @endforeach
                            <div class="question-feedback mt-3" hidden>
                                <strong data-question-result></strong>
                                <p class="mb-0"><x-learning.data-type-text :text="$check['explanation']" :enabled="$highlightTypes" /></p>
                            </div>
                        </fieldset>
                        <button class="btn btn-primary mt-3" type="submit" hidden>تحقّق من إجابتي</button>
                        <p class="visually-hidden" data-quiz-result role="status"></p>
                        <noscript>
                            <details class="topic-reveal">
                                <summary>اعرض الإجابة وسببها</summary>
                                <p><x-learning.data-type-text :text="$check['choices'][$check['answer']].'. '.$check['explanation']" :enabled="$highlightTypes" /></p>
                            </details>
                        </noscript>
                    </form>
                </section>
            @endif

            @if ($textbookQuestions)
                <section class="topic-panel topic-check" id="topic-unit-check" aria-labelledby="textbook-quiz-heading">
                    <h2 id="textbook-quiz-heading">السؤال الأوّل: أضع دائرة حول رمز الإجابة الصحيحة فيما يأتي:</h2>
                    <form data-self-check class="d-grid gap-3">
                        @foreach ($textbookQuestions as $questionIndex => $question)
                            <fieldset class="lesson-question">
                                <legend>{{ $question['prompt'] }}</legend>
                                @foreach ($question['choices'] as $choice)
                                    <label class="lesson-choice">
                                        <input type="radio" name="textbook-answer-{{ $questionIndex }}" required @if ($loop->index === $question['answer']) data-correct @endif>
                                        <span>{{ $choice }}</span>
                                    </label>
                                @endforeach
                                <div class="question-feedback mt-3" hidden>
                                    <strong data-question-result></strong>
                                    <p class="mb-0">الإجابة الصحيحة {{ $question['choices'][$question['answer']] }}</p>
                                    <p class="mb-0">{{ $question['explanation'] }}</p>
                                </div>
                                <noscript>
                                    <details class="topic-reveal">
                                        <summary>اعرض الإجابة وسببها</summary>
                                        <p>{{ $question['choices'][$question['answer']] }} {{ $question['explanation'] }}</p>
                                    </details>
                                </noscript>
                            </fieldset>
                        @endforeach
                        <div><button class="btn btn-primary" type="submit" hidden>تحقّق من إجاباتك</button></div>
                        <p class="mb-0" data-quiz-result role="status"></p>
                    </form>
                </section>
            @endif

            @if (! empty($topic['review']))
                <section class="topic-panel" id="topic-review" aria-labelledby="topic-review-heading">
                    <h2 id="topic-review-heading"><span class="topic-icon indigo"><i class="bi bi-card-checklist" aria-hidden="true"></i></span> راجع إجاباتك</h2>
                    @foreach ($topic['review'] as $prompt => $answer)
                        <details class="topic-reveal">
                            <summary class="topic-review-prompt"><x-learning.data-type-text :text="$prompt" :enabled="$highlightTypes" /></summary>
                            <p><x-learning.data-type-text :text="$answer" :enabled="$highlightTypes" /></p>
                        </details>
                    @endforeach
                </section>
            @endif

            @includeWhen($textbookActivities && $textbookQuestions, 'learning.textbook-activities')

            <nav class="topic-navigation" aria-label="التنقل بين الموضوعات">
                @if ($previous)
                    <a class="topic-nav-link" href="{{ route('student.lessons.topic', [$lesson['slug'], $previous['slug']]) }}">
                        <small><i class="bi bi-arrow-right" aria-hidden="true"></i> السابق</small>{{ $previous['title'] }}
                    </a>
                @endif
                @if ($next)
                    <a class="topic-nav-link topic-nav-next" href="{{ route('student.lessons.topic', [$lesson['slug'], $next['slug']]) }}">
                        <small>التالي <i class="bi bi-arrow-left" aria-hidden="true"></i></small>{{ $next['title'] }}
                    </a>
                @else
                    <a class="topic-nav-link topic-nav-next" href="{{ route('student.lessons.show', $lesson['slug']).'#lesson-progress' }}">
                        <small>لقد وصلت إلى آخر موضوع</small> العودة إلى الدرس وتسجيل الإكمال
                    </a>
                @endif
            </nav>
        </article>
    </div>
</div>
@endsection
