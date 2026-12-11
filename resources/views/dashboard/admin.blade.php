@extends('layouts.web12')
@section('title', 'لوحة الإدارة')

@section('navigation')
<nav class="site-nav admin-top" aria-label="شريط الإدارة">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2 py-3">
        <x-brand />
        <button class="btn btn-outline-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMenu" aria-controls="adminMenu">
            <i class="bi bi-list" aria-hidden="true"></i> قائمة الإدارة
        </button>
        <x-logout />
    </div>
</nav>
@endsection

@section('content')
<div class="container admin-layout section-space">
    <aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminMenu" aria-label="قائمة الإدارة">
        <div class="offcanvas-header">
            <h2 class="h5">قائمة الإدارة</h2>
            <button class="btn-close" type="button" data-bs-dismiss="offcanvas" data-bs-target="#adminMenu" aria-label="إغلاق"></button>
        </div>
        <nav class="offcanvas-body" aria-label="أقسام الإدارة">
            <ul class="list-unstyled w-100 mb-0">
                <li><a class="admin-link active" aria-current="page" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid" aria-hidden="true"></i> لوحة التحكم</a></li>
                @foreach (['people' => 'الطلاب', 'collection' => 'المواد', 'layers' => 'الوحدات', 'journal-text' => 'الدروس', 'question-circle' => 'بنك الأسئلة', 'clipboard-check' => 'الامتحانات', 'bar-chart' => 'النتائج', 'gear' => 'الإعدادات'] as $icon => $section)
                    <li class="admin-link"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i> {{ $section }} <small>قريبًا</small></li>
                @endforeach
            </ul>
        </nav>
    </aside>
    <div class="admin-content">
        <section class="welcome-panel mb-4">
            <p class="eyebrow">لوحة الإدارة</p>
            <h1>مرحبًا، <bdi>{{ auth()->user()->name }}</bdi></h1>
        </section>
        <section class="subject-card admin-stat" aria-labelledby="student-count">
            <span class="subject-icon blue"><i class="bi bi-people" aria-hidden="true"></i></span>
            <h2 id="student-count" class="h5">إجمالي الطلاب المسجلين</h2>
            <strong>{{ number_format($studentCount) }}</strong>
        </section>
    </div>
</div>
@endsection