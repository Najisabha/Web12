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
                    <a class="nav-link" href="{{ route('subjects.index') }}" @if(request()->routeIs('subjects.index')) aria-current="page" @endif>الموارد الدراسية</a>
                    @guest
                        <a class="nav-link" href="{{ route('home') }}#features">مزايا المنصة</a>
                    @else
                        @if (auth()->user()->role === \App\Models\User::STUDENT)
                            <a class="nav-link" href="{{ route('student.lessons.index') }}" @if(request()->routeIs('student.lessons.*')) aria-current="page" @endif>مكتبة الدروس</a>
                            <a class="nav-link" href="{{ route('student.exams') }}" @if(request()->routeIs('student.exams')) aria-current="page" @endif>بنك الامتحانات</a>
                        @endif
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
            @if (! $admin && auth()->user()->role === \App\Models\User::STUDENT)
                @php
                    $studentNotifications = auth()->user()->studentNotifications();
                    $unreadNotifications = (clone $studentNotifications)->whereNull('read_at')->count();
                    $recentNotifications = (clone $studentNotifications)->latest('id')->limit(5)->get();
                @endphp
                <div class="dropdown nav-notifications">
                    <button class="btn notification-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="الإشعارات، {{ $unreadNotifications }} غير مقروء">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                        @if ($unreadNotifications > 0)<span class="notification-count">{{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}</span>@endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notification-menu">
                        <div class="notification-menu-head"><strong>الإشعارات</strong><a href="{{ route('student.notifications.index') }}">عرض الكل</a></div>
                        @forelse ($recentNotifications as $notification)
                            <a @class(['dropdown-item', 'unread' => ! $notification->read_at]) href="{{ route('student.notifications.index') }}#notification-{{ $notification->id }}">
                                <strong>{{ $notification->title }}</strong>
                                <small>{{ Str::limit($notification->body, 75) }}</small>
                            </a>
                        @empty
                            <p class="m-3 text-secondary">لا توجد إشعارات بعد.</p>
                        @endforelse
                    </div>
                </div>
            @endif
            <div class="dropdown nav-account">
                <button class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="قائمة حساب {{ auth()->user()->name }}">
                    <span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <bdi class="account-name">{{ auth()->user()->name }}</bdi>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <bdi class="account-name d-block px-2 py-2">{{ auth()->user()->name }}</bdi>
                    <a class="dropdown-item" href="{{ route(auth()->user()->dashboardRoute()) }}">لوحة التحكم</a>
                    @if (auth()->user()->role === \App\Models\User::STUDENT)
                        <a class="dropdown-item" href="{{ route('student.account.edit') }}" @if(request()->routeIs('student.account.*')) aria-current="page" @endif>إعدادات الحساب</a>
                    @endif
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
