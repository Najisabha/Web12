@extends('layouts.web12')
@section('title', 'بنك الامتحانات')

@push('head')
    <link href="{{ asset('web12/exams.css') }}" rel="stylesheet">
    <script src="{{ asset('web12/exam-highlight.js') }}" defer></script>
    <script src="{{ asset('web12/exams.js') }}" defer></script>
@endpush

@section('content')
<div class="container exam-page" data-student="{{ auth()->id() }}"
     data-start="{{ route('student.exams.start') }}" data-submit="{{ route('student.exams.submit') }}">
    <script type="application/json" id="exam-bank">{!! Illuminate\Support\Js::encode($bank) !!}</script>
    <a class="exam-back" href="{{ route('student.dashboard') }}"><i class="bi bi-arrow-right"></i> العودة إلى لوحة الطالب</a>
    <header class="exam-card exam-intro">
        <small>تدرّب واختبر فهمك</small>
        <h1>الامتحانات الإلكترونية</h1>
        <p class="mb-0">اختر المادة والدرس، وخصّص امتحانك. تُحفظ محاولاتك تلقائيًا في هذا المتصفح.</p>
    </header>
    <p class="mt-3 small">تظهر نتائج المحاولات الجديدة للمشرف. حذف السجل أدناه يزيل النسخة المحلية فقط.</p>
    <div id="exam-error" class="alert alert-danger" role="alert" hidden></div>
    <div id="published">
        @if ($exams->isNotEmpty())
            <section class="exam-card">
                <h2 class="mb-3">امتحانات المشرف</h2>
                @foreach ($exams as $exam)
                    <div class="exam-record">
                        <div><strong>{{ $exam->title }}</strong>
                            <p class="mb-0">{{ $lessons[$exam->lesson]['title'] }} · {{ $exam->amount }} أسئلة · {{ $exam->minutes }} دقيقة</p>
                        </div>
                        <button class="btn btn-primary" data-exam="{{ $exam->id }}">ابدأ الامتحان</button>
                    </div>
                @endforeach
            </section>
        @endif
    </div>
    <form class="exam-card" id="setup">
        @csrf
        <div class="exam-heading">
            <div><small>إعداد الامتحان</small><h2>حدّد خياراتك</h2></div>
            <i class="bi bi-check-lg subject-icon indigo mb-0" aria-hidden="true"></i>
        </div>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label" for="subject">المادة</label>
                <select class="form-select" id="subject" required>
                    <option value="">اختر المادة</option>
                    @foreach ($bank as $key => $unit)
                        <option value="{{ $key }}">{{ $unit['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="lesson">الدرس</label>
                <select class="form-select" id="lesson" required disabled><option value="">اختر المادة أولًا</option></select>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="amount">عدد الأسئلة</label>
                <select class="form-select" id="amount">
                    @foreach ([5, 10, 15, 20, 30, 50] as $count)
                        <option value="{{ $count }}" @selected($count === 10)>{{ $count }} {{ $count <= 10 ? 'أسئلة' : 'سؤالًا' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="difficulty">مستوى الصعوبة</label>
                <select class="form-select" id="difficulty">
                    <option value="mixed">مختلط</option>
                    <option value="easy">سهل</option>
                    <option value="medium">متوسط</option>
                    <option value="hard">صعب</option>
                </select>
            </div>
            <div class="col-sm-6 d-flex gap-4 align-items-end">
                <label class="d-flex gap-2 align-items-center text-nowrap form-label">
                    <input type="checkbox" class="form-check-input mt-0" id="timed"> تفعيل المؤقت
                </label>
                <div>
                    <label class="form-label" for="duration">مدة الامتحان</label>
                    <div class="input-group">
                        <input class="form-control" id="duration" type="number" min="1" max="180" value="{{ $minutes }}" required disabled>
                        <span class="input-group-text">دقيقة</span>
                    </div>
                </div>
            </div>
        </div>
        <p class="my-3 small" id="availability" role="status"></p>
        <button class="btn btn-primary px-4 py-2" id="start">ابدأ الامتحان <i class="bi bi-arrow-left me-2"></i></button>
    </form>
    <section id="attempt" hidden>
        <div class="exam-heading">
            <h2 tabindex="-1" id="exam-title"></h2>
            <bdi id="clock" role="timer"></bdi>
        </div>
        <div class="exam-card">
            <p id="score" role="status" hidden></p>
            <div class="exam-line" aria-live="polite">
                <span id="position"></span><bdi id="percentage"></bdi>
            </div>
            <progress id="exam-progress" aria-label="موضع السؤال"></progress>
            <div id="questions"></div>
            <nav class="exam-line exam-pager" aria-label="التنقل بين الأسئلة">
                <button type="button" class="btn" id="previous">السابق</button>
                <button type="button" class="btn" id="next">التالي</button>
            </nav>
        </div>
        <nav class="exam-card" aria-label="التنقل السريع">
            <div class="exam-line">
                <div><small>تنقّل سريع</small><h3 class="h5 mt-1">أسئلة الامتحان</h3></div>
                <span class="exam-key">مُجاب <i></i> غير مُجاب</span>
            </div>
            <div id="jump"></div>
        </nav>
        <div class="exam-line mt-3">
            <span id="remaining" role="status"></span>
            <button type="button" class="btn btn-danger" id="finish">إنهاء الامتحان</button>
            <button type="button" class="btn btn-primary" id="restart" hidden>امتحان جديد</button>
        </div>
    </section>
    <section class="exam-card" id="records">
        <div class="exam-heading">
            <div><small>نتائجك على هذا الجهاز</small><h2>سجل المحاولات</h2></div>
            <button class="btn btn-sm btn-outline-danger" id="clear">حذف السجل المحلي</button>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-6"><div class="exam-stat"><span id="count-label"></span><strong id="count"></strong></div></div>
            <div class="col-6"><div class="exam-stat"><span id="best-label"></span><strong id="best"></strong></div></div>
        </div>
        <div id="history-list"></div>
    </section>
    <p id="storage-warning" role="alert" hidden>تعذّر حفظ السجل في المتصفح. تبقى النتائج متاحة حتى مغادرة الصفحة.</p>
</div>
@endsection
