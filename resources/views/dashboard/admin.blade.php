@extends('layouts.admin')
@section('title', 'لوحة الإدارة')

@section('admin-content')
<div class="admin-dashboard">
    <header class="admin-dashboard-head">
        <div>
            <p class="mb-1">نظرة عامة على Web12</p>
            <h1 class="mb-2">لوحة الإدارة</h1>
            <p class="mb-0">مرحبًا، <bdi>{{ auth()->user()->name }}</bdi>. هذه بيانات المنصة الحالية.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-light" href="{{ route('admin.students.create') }}"><i class="bi bi-person-plus" aria-hidden="true"></i> إضافة طالب</a>
            <a class="btn btn-outline-light" href="{{ route('admin.notifications.index') }}"><i class="bi bi-send" aria-hidden="true"></i> إرسال رسالة</a>
        </div>
    </header>

    <section class="row g-3 my-3" aria-label="مؤشرات المنصة">
        @foreach ([
            ['الطلاب المسجلون', $studentCount, 'people', route('admin.students.index')],
            ['الطلاب النشطون', $activeStudentCount, 'person-check', route('admin.students.index', ['status' => 'active'])],
            ['الطلاب غير النشطين', $inactiveStudentCount, 'person-dash', route('admin.students.index', ['status' => 'inactive'])],
            ['تنتهي حساباتهم خلال 7 أيام', $expiringSoon, 'calendar-event', route('admin.students.index')],
            ['المحاولات المسلّمة', $results['submitted'], 'clipboard-check', route('admin.results')],
            ['الدفعات المسجلة', $payments['count'], 'receipt', route('admin.students.index')],
        ] as [$label, $value, $icon, $url])
            <div class="col-sm-6 col-xl-4"><a class="admin-kpi" href="{{ $url }}"><span class="admin-kpi-icon"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span><span>{{ $label }}</span><strong>{{ number_format($value) }}</strong></a></div>
        @endforeach
    </section>

    <div class="row g-3 mb-4">
        <div class="col-md-6"><section class="admin-dash-panel h-100"><h2><i class="bi bi-cash-stack" aria-hidden="true"></i> إجمالي المدفوع</h2><strong class="admin-dash-value" dir="ltr">{{ number_format((float) $payments['total'], 2) }}</strong><p class="text-secondary mb-0">من {{ number_format($payments['count']) }} دفعة مسجلة</p></section></div>
        <div class="col-md-6"><section class="admin-dash-panel h-100"><h2><i class="bi bi-bar-chart-line" aria-hidden="true"></i> متوسط نتائج الامتحانات</h2><strong class="admin-dash-value" dir="ltr">{{ $results['average'] === null ? '—' : number_format((float) $results['average'], 1).'%' }}</strong><p class="text-secondary mb-0">للمحاولات المسلّمة فقط</p></section></div>
    </div>

    <section class="admin-dash-panel mb-4" aria-labelledby="catalog-title">
        <div class="admin-dash-panel-head"><h2 id="catalog-title">المحتوى التعليمي</h2><a href="{{ route('admin.manage', 'units') }}">إدارة الوحدات</a></div>
        <div class="admin-catalog-grid">
            @foreach ([
                ['الوحدات', $catalog['units'], $catalog['publishedUnits'], 'layers', route('admin.manage', 'units')],
                ['الدروس', $catalog['lessons'], $catalog['publishedLessons'], 'journal-text', route('admin.manage', 'lessons')],
                ['الموضوعات', $catalog['topics'], null, 'bookmark', route('admin.topics.index')],
                ['الموارد', $catalog['resources'], $catalog['publishedResources'], 'folder2-open', route('admin.resources.index')],
                ['الأسئلة', $catalog['questions'], $catalog['publishedQuestions'], 'question-circle', route('admin.manage', 'questions')],
                ['الامتحانات', $catalog['exams'], $catalog['publishedExams'], 'clipboard-check', route('admin.manage', 'exams')],
            ] as [$label, $total, $published, $icon, $url])
                <a class="admin-catalog-item" href="{{ $url }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i><strong>{{ number_format($total) }}</strong><span>{{ $label }}</span>@if ($published !== null)<small>{{ number_format($published) }} منشور</small>@endif</a>
            @endforeach
        </div>
    </section>

    <div class="row g-3">
        <div class="col-xl-6"><section class="admin-dash-panel h-100"><div class="admin-dash-panel-head"><h2>أحدث الطلاب</h2><a href="{{ route('admin.students.index') }}">عرض الكل</a></div>
            @forelse ($recentStudents as $student)
                <div class="admin-dash-row"><div><strong>{{ $student->name }}</strong><small dir="ltr">{{ $student->username }}</small></div><div class="admin-dash-actions"><span @class(['admin-state', 'enabled' => $student->canAccessStudentArea()])>{{ $student->canAccessStudentArea() ? 'نشط' : 'غير نشط' }}</span><a href="{{ route('admin.notifications.index', ['recipient' => $student->id]) }}" aria-label="إرسال رسالة شخصية إلى {{ $student->name }}" title="إرسال رسالة شخصية"><i class="bi bi-chat-dots" aria-hidden="true"></i></a></div></div>
            @empty <p class="text-secondary">لا يوجد طلاب بعد.</p> @endforelse
        </section></div>
        <div class="col-xl-6"><section class="admin-dash-panel h-100"><div class="admin-dash-panel-head"><h2>أحدث الدفعات</h2><a href="{{ route('admin.students.index') }}">إدارة الطلاب</a></div>
            @forelse ($recentPayments as $payment)
                <div class="admin-dash-row"><div><strong>{{ $payment->student_name }}</strong><small dir="ltr">{{ $payment->paid_at }}</small></div><a href="{{ route('admin.students.payments.receipt', [$payment->student_id, $payment->id]) }}" aria-label="وصل دفعة {{ $payment->student_name }}" title="عرض الوصل"><bdi dir="ltr">{{ number_format((float) $payment->amount, 2) }}</bdi> <i class="bi bi-arrow-left" aria-hidden="true"></i></a></div>
            @empty <p class="text-secondary">لا توجد دفعات بعد.</p> @endforelse
        </section></div>
        <div class="col-12"><section class="admin-dash-panel"><div class="admin-dash-panel-head"><h2>أحدث نتائج الامتحانات</h2><a href="{{ route('admin.results') }}">النتائج والتقارير</a></div>
            @forelse ($recentAttempts as $attempt)
                <div class="admin-dash-row"><div><strong>{{ $attempt->student_name }}</strong><small>{{ $attempt->title }}</small></div><div class="text-end"><strong><bdi dir="ltr">{{ $attempt->correct }}/{{ $attempt->total }}</bdi></strong><small dir="ltr">{{ $attempt->submitted_at }}</small></div></div>
            @empty <p class="text-secondary">لا توجد نتائج مسلّمة بعد.</p> @endforelse
        </section></div>
    </div>
</div>
@endsection
