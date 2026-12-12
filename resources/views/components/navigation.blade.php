@props(['admin' => false])
<nav class="navbar navbar-expand-lg site-nav" aria-label="{{ $admin ? 'شريط الإدارة' : 'التنقل الرئيسي' }}">
    <div class="container">
        <x-brand />
        @if ($admin)
            <span class="admin-caption d-none d-lg-flex"><i class="bi bi-shield-check"></i> إدارة المنصة</span>
        @else
            <div class="collapse navbar-collapse" id="mainNav">
                <div class="navbar-nav mx-auto">
                    <a class="nav-link" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>الرئيسية</a>
                    <a class="nav-link" href="{{ route('home') }}#subjects">المواد الدراسية</a>
                    @guest
                        <a class="nav-link" href="{{ route('home') }}#features">مزايا المنصة</a>
                    @else
                        @if (auth()->user()->role === \App\Models\User::STUDENT)
                            <a class="nav-link" href="{{ route('student.lessons.index') }}" @if(request()->routeIs('student.lessons.*')) aria-current="page" @endif>مكتبة الدروس</a>
                            <a class="nav-link" href="{{ route('student.exams') }}" @if(request()->routeIs('student.exams')) aria-current="page" @endif>بنك الامتحانات</a>
                        @endif
                        <a class="nav-link" href="{{ route(auth()->user()->dashboardRoute()) }}" @if(request()->routeIs(auth()->user()->dashboardRoute())) aria-current="page" @endif>لوحة التحكم</a>
                    @endguest
                </div>
            </div>
        @endif
        @guest
            <div class="nav-guest-actions">
                <a class="btn btn-primary nav-login" href="{{ route('login') }}">تسجيل الدخول <i class="bi bi-arrow-left" aria-hidden="true"></i></a>
                <x-request-account />
            </div>
        @else
            <div class="dropdown nav-account">
                <button class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="قائمة حساب {{ auth()->user()->name }}">
                    <span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <bdi class="account-name">{{ auth()->user()->name }}</bdi>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <bdi class="account-name d-block px-2 py-2">{{ auth()->user()->name }}</bdi>
                    @unless($admin)
                    <a class="dropdown-item" href="{{ route(auth()->user()->dashboardRoute()) }}">لوحة التحكم</a>
                    @endunless
                    <div class="dropdown-divider"></div>
                    <x-logout />
                </div>
            </div>
        @endguest
        @if ($admin)
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMenu" aria-controls="adminMenu" aria-label="قائمة الإدارة"><i class="bi bi-list"></i></button>
        @else
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="القائمة الرئيسية"><i class="bi bi-list"></i></button>
        @endif
    </div>
</nav>
