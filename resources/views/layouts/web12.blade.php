<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'منصة الصف الثاني عشر') | Web12</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('web12/platform.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('web12/platform.js') }}" defer></script>
    @stack('head')
</head>
<body>
    <a class="visually-hidden-focusable skip" href="#main">انتقل إلى المحتوى</a>
    @section('navigation')
        <x-navigation />
    @show
    <main id="main" class="flex-grow-1" tabindex="-1">
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="container d-flex justify-content-between flex-wrap gap-3">
            <span><b dir="ltr">Web12</b> · منصة الصف الثاني عشر</span>
            <nav class="d-flex gap-3" aria-label="روابط التذييل">
                <a href="{{ route('home') }}">الرئيسية</a>
                <a href="{{ route('home') }}#subjects">المواد الدراسية</a>
            </nav>
        </div>
    </footer>
</body>
</html>
