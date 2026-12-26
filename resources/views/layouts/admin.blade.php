@extends('layouts.web12')

@section('navigation')
    <x-navigation admin />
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
                @foreach ([
                    ['dashboard', 'grid', 'لوحة التحكم'],
                    ['students.index', 'people', 'إدارة الطلاب'],
                    ['notifications.index', 'bell', 'إشعارات الطلاب'],
                    ['manage', 'layers', 'المواد والوحدات', 'units'],
                    ['resources.index', 'folder2-open', 'الموارد الدراسية'],
                    ['manage', 'journal-text', 'إدارة الدروس', 'lessons'],
                    ['topics.index', 'journal-bookmark', 'إدارة الموضوعات'],
                    ['manage', 'question-circle', 'بنك الأسئلة', 'questions'],
                    ['manage', 'clipboard-check', 'إدارة الامتحانات', 'exams'],
                    ['results', 'bar-chart', 'النتائج والتقارير'],
                    ['settings', 'gear', 'الإعدادات'],
                ] as $link)
                    @php
                        $active = isset($link[3]) ? request()->route('section') === $link[3]
                            : request()->routeIs('admin.'.str_replace('.index', '.*', $link[0]));
                    @endphp
                    <li>
                        <a @class(['admin-link', 'active' => $active]) @if($active) aria-current="page" @endif
                           @if ($link[0] === 'results') title="نتائج الطلاب والتقارير والإحصائيات" @endif
                           href="{{ route('admin.'.$link[0], $link[3] ?? []) }}">
                            <i class="bi bi-{{ $link[1] }}" aria-hidden="true"></i> {{ $link[2] }}
                        </a>
                    </li>
                @endforeach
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
