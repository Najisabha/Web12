<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-intro">
                <x-brand />
                <p>منصة تعليمية عربية لطلاب الصف الثاني عشر، تجمع دروس تطوير الويب والأمثلة العملية وأسئلة المنهاج.</p>
            </div>
            <nav aria-label="روابط التذييل">
                <h2>المنصة</h2>
                <a href="{{ route('home') }}">الرئيسية</a>
                <a href="{{ route('home') }}#features">مزايا المنصة</a>
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}">لوحة التحكم</a>
                @else
                    <a href="{{ route('login') }}">تسجيل الدخول</a>
                @endauth
            </nav>
            <nav aria-label="المواد الدراسية">
                <h2>المواد الدراسية</h2>
                @foreach ($publicUnits as $key => $unit)
                    <a href="{{ auth()->user()?->role === \App\Models\User::STUDENT ? route('student.lessons.index', ['unit' => $key]) : route('home').'#subject-'.$key }}">
                        <i class="bi bi-{{ $unit['icon'] }}" aria-hidden="true"></i><bdi>{{ $unit['label'] }}</bdi>
                    </a>
                @endforeach
            </nav>
        </div>
        <div class="footer-base">
            <span>جميع الحقوق محفوظة <bdi dir="ltr">© {{ now()->year }} Web12</bdi></span>
            <a href="#top">العودة للأعلى <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
        </div>
    </div>
</footer>
