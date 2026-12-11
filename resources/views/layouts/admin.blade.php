@extends('layouts.web12')

@section('navigation')
<nav class="site-nav admin-top" aria-label="شريط الإدارة">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2 py-3">
        <x-brand />
        <button class="btn btn-outline-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMenu" aria-controls="adminMenu">
            <i class="bi bi-list" aria-hidden="true"></i> قائمة الإدارة
        </button>
        <div class="d-flex align-items-center flex-wrap gap-3">
            <bdi class="account-name">{{ auth()->user()->name }}</bdi>
            <x-logout />
        </div>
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
                <li>
                    <a @class(['admin-link', 'active' => request()->routeIs('admin.dashboard')]) @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid" aria-hidden="true"></i> لوحة التحكم
                    </a>
                </li>
                <li>
                    <a @class(['admin-link', 'active' => request()->routeIs('admin.students.*')]) @if(request()->routeIs('admin.students.index')) aria-current="page" @endif href="{{ route('admin.students.index') }}">
                        <i class="bi bi-people" aria-hidden="true"></i> إدارة الطلاب
                    </a>
                </li>
                <li>
                    <a @class(['admin-link', 'active' => request()->routeIs('admin.topics.*')]) href="{{ route('admin.topics.index') }}">
                        <i class="bi bi-journal-text" aria-hidden="true"></i> إدارة الموضوعات
                    </a>
                </li>
                @foreach ([
                    'collection' => 'إدارة المواد',
                    'layers' => 'إدارة الوحدات',
                    'journal-text' => 'إدارة الدروس',
                    'question-circle' => 'بنك الأسئلة',
                    'clipboard-check' => 'إدارة الامتحانات',
                    'card-checklist' => 'نتائج الطلاب',
                    'bar-chart' => 'التقارير والإحصائيات',
                    'gear' => 'الإعدادات',
                ] as $icon => $section)
                    <li class="admin-link"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i> {{ $section }} <small>قريبًا</small></li>
                @endforeach
                <li class="px-2 pt-2"><x-logout /></li>
            </ul>
        </nav>
    </aside>
    <div class="admin-content">
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @yield('admin-content')
    </div>
</div>
@endsection
