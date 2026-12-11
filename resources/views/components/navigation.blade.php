<nav class="navbar navbar-expand-md site-nav" aria-label="التنقل الرئيسي">
    <div class="container">
        <x-brand />
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="فتح القائمة">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto align-items-md-center gap-2">
                <a class="nav-link" href="{{ route('home') }}">الرئيسية</a>
                <a class="nav-link" href="{{ route('home') }}#subjects">المواد</a>
                @auth
                    <a class="nav-link" href="{{ route(auth()->user()->dashboardRoute()) }}">لوحة التحكم</a>
                    @if (auth()->user()->role === \App\Models\User::STUDENT)
                        <a @class(['nav-link', 'active' => request()->routeIs('student.lessons.*')]) href="{{ route('student.lessons.index') }}">مكتبة الدروس</a>
                        <bdi class="account-name">{{ auth()->user()->name }}</bdi>
                    @endif
                    <x-logout />
                @endauth
            </div>
        </div>
    </div>
</nav>
