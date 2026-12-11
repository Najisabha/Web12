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
                    <x-logout />
                @else
                    <a class="nav-link" href="{{ route('login') }}">تسجيل الدخول</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">إنشاء حساب</a>
                @endauth
            </div>
        </div>
    </div>
</nav>