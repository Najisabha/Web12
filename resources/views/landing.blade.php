@extends('layouts.web12')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <p class="eyebrow"><i class="bi bi-mortarboard" aria-hidden="true"></i> الصف الثاني عشر</p>
                <h1>تعلّم بناء مواقع الويب<br><span>خطوة بخطوة</span></h1>
                <p class="hero-description">منصة تعليمية عربية تجمع برمجة الويب وقواعد البيانات وإدارة المحتوى في مكان واحد.</p>
                <div class="d-flex flex-wrap gap-2">
                    @guest
                        <a class="btn btn-primary btn-lg" href="{{ route('login') }}">تسجيل الدخول <i class="bi bi-arrow-left" aria-hidden="true"></i></a>
                        <x-request-account class="btn-lg" />
                    @else
                        <a class="btn btn-primary btn-lg" href="{{ route(auth()->user()->dashboardRoute()) }}">لوحة التحكم</a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual" dir="ltr" aria-hidden="true">
                    <div class="visual-bar"><span></span><span></span><span></span></div>
                    <div class="visual-main"><i class="bi bi-code-square"></i></div>
                    <div class="visual-subjects"><span>PHP</span><span>MySQL</span><span>WordPress</span></div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="container section-space" id="subjects" aria-labelledby="subjects-title">
    <h2 id="subjects-title">الموارد الدراسية</h2>
    <p>ملفات ووسائط تعليمية تساعدك في دراسة PHP وMySQL وWordPress.</p>
    <a class="btn btn-primary" href="{{ route('subjects.index') }}">استعرض الموارد الدراسية <i class="bi bi-arrow-left" aria-hidden="true"></i></a>
</section>
<section id="features" class="platform-features" aria-labelledby="features-title">
    <div class="container section-space">
        <h2 id="features-title">مزايا المنصة</h2>
        <div class="row g-3">
            @foreach ([
                ['translate', 'واجهة عربية', 'تصفّح المنصة باللغة العربية مع عرض واضح لأسماء التقنيات.'],
                ['phone', 'تصميم متجاوب', 'افتح المنصة من الهاتف أو الجهاز اللوحي أو الحاسوب.'],
                ['person-circle', 'حساب للطالب', 'ادخل إلى لوحة الطالب باستخدام الحساب الذي توفّره إدارة المنصة.'],
            ] as [$icon, $title, $description])
                <div class="col-md-4">
                    <div class="subject-card h-100">
                        <span class="subject-icon indigo"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
