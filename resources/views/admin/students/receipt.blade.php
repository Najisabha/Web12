<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>وصل استلام رقم {{ $payment->id }} | CDI Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --ink: #10254f; --blue: #2446ca; --muted: #60708d; --line: #dce4f1; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #edf2fa; color: var(--ink); font-family: Cairo, Tahoma, sans-serif; }
        .actions { max-width: 820px; margin: 28px auto 0; padding: 0 16px; display: flex; gap: 10px; flex-wrap: wrap; }
        .actions button, .actions a { border: 1px solid var(--blue); border-radius: 9px; padding: 9px 18px; background: var(--blue); color: #fff; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer; }
        .actions a { background: #fff; color: var(--blue); }
        .sheet { position: relative; max-width: 820px; min-height: 650px; margin: 18px auto 40px; padding: 48px 52px 34px; background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 14px 40px #10254f12; overflow: hidden; }
        .sheet::before { content: ''; position: absolute; inset: 0 0 auto; height: 8px; background: linear-gradient(90deg, #211fc5, #2870ff); }
        .head { display: flex; justify-content: space-between; align-items: center; gap: 24px; padding-bottom: 30px; border-bottom: 1px solid var(--line); }
        .identity { display: flex; align-items: center; gap: 15px; }
        .logo { width: 88px; height: 88px; object-fit: contain; }
        .academy { font: 800 22px Cairo, Tahoma, sans-serif; color: #171eb8; direction: ltr; text-align: left; }
        .academy small { display: block; color: var(--muted); font-size: 12px; font-weight: 600; letter-spacing: .09em; text-transform: uppercase; }
        .document-type { text-align: left; }
        h1 { font-size: 25px; line-height: 1.4; margin: 0 0 4px; }
        .document-type p { color: var(--muted); font-size: 13px; margin: 0; }
        .meta { display: flex; flex-wrap: wrap; gap: 24px 45px; margin: 26px 0; }
        .meta-item span, .field span { display: block; color: var(--muted); font-size: 13px; }
        .meta-item strong, .field strong { display: block; margin-top: 5px; font-size: 16px; overflow-wrap: anywhere; }
        .section-title { margin: 26px 0 14px; font-size: 16px; font-weight: 800; }
        .student { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; padding: 20px 24px; background: #f4f7fd; border-radius: 12px; }
        .payment { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .payment th { padding: 13px 16px; background: #eff3fb; color: #3b4c69; font-size: 13px; text-align: right; }
        .payment td { padding: 18px 16px; border-bottom: 1px solid var(--line); font-size: 15px; font-weight: 700; }
        .payment th:last-child, .payment td:last-child { text-align: left; }
        .total { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin: 23px 0 0; padding: 18px 23px; border-radius: 10px; background: var(--blue); color: #fff; font-size: 18px; font-weight: 800; }
        .total bdi { font-size: 23px; }
        .note { margin-top: 24px; padding: 15px 18px; border-right: 3px solid #8595b7; background: #f8faff; border-radius: 5px; overflow-wrap: anywhere; }
        .note span { display: block; color: var(--muted); font-size: 13px; }
        .note strong { display: block; margin-top: 4px; font-size: 14px; }
        .foot { display: flex; justify-content: space-between; gap: 25px; margin-top: 48px; padding-top: 18px; border-top: 1px solid var(--line); color: var(--muted); font-size: 12px; }
        @media (max-width: 600px) { .sheet { min-height: 0; margin: 16px; padding: 28px 20px; } .head { align-items: flex-start; flex-direction: column; } .document-type { text-align: right; } .student { grid-template-columns: 1fr; gap: 16px; } .foot { flex-direction: column; gap: 5px; } }
        @media print { @page { size: A4; margin: 16mm; } body { background: #fff; print-color-adjust: exact; -webkit-print-color-adjust: exact; } .actions { display: none; } .sheet { margin: 0; padding: 0; max-width: none; min-height: 0; border: 0; border-radius: 0; box-shadow: none; overflow: visible; } .sheet::before { display: none; } .head, .student, .payment, .total, .note, .foot { break-inside: avoid; } }
    </style>
</head>
<body>
    <div class="actions"><button type="button" onclick="window.print()">طباعة أو حفظ PDF</button><a href="{{ $backUrl ?? route('admin.students.payments', $student) }}">عودة</a></div>
    <main class="sheet">
        <header class="head">
            <div class="identity">
                <img class="logo" src="{{ asset('web12/CDI.png') }}" alt="شعار CDI Academy" width="88" height="88">
                <div class="academy">CDI Academy<small>Payment receipt</small></div>
            </div>
            <div class="document-type"><h1>وصل استلام</h1><p>إثبات تسجيل دفعة طالب</p></div>
        </header>
        <div class="meta">
            <div class="meta-item"><span>رقم الوصل</span><strong><bdi dir="ltr">WEB12-{{ str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT) }}</bdi></strong></div>
            <div class="meta-item"><span>تاريخ الدفع</span><strong><time dir="ltr" datetime="{{ $payment->paid_at->toDateString() }}">{{ $payment->paid_at->toDateString() }}</time></strong></div>
            <div class="meta-item"><span>تاريخ تسجيل الدفعة</span><strong><time dir="ltr" datetime="{{ $payment->created_at->toDateString() }}">{{ $payment->created_at->toDateString() }}</time></strong></div>
        </div>
        <h2 class="section-title">بيانات الطالب</h2>
        <section class="student" aria-label="بيانات الطالب">
            <div class="field"><span>اسم الطالب</span><strong>{{ $student->name }}</strong></div>
            <div class="field"><span>رقم الطالب</span><strong><bdi dir="ltr">#{{ $student->id }}</bdi></strong></div>
            <div class="field"><span>تاريخ التسجيل في الدورة</span><strong><time dir="ltr" datetime="{{ $student->created_at->toDateString() }}">{{ $student->created_at->toDateString() }}</time></strong></div>
        </section>
        <h2 class="section-title">تفاصيل الدفعة</h2>
        <table class="payment"><thead><tr><th>البيان</th><th>المبلغ</th></tr></thead><tbody><tr><td>دفعة رسوم تعليمية</td><td><bdi dir="ltr">{{ number_format((float) $payment->amount, 2) }}</bdi></td></tr></tbody></table>
        <div class="total"><span>إجمالي المبلغ المستلم</span><bdi dir="ltr">{{ number_format((float) $payment->amount, 2) }}</bdi></div>
        @if ($payment->note)<div class="note"><span>ملاحظة الدفعة</span><strong>{{ $payment->note }}</strong></div>@endif
        <footer class="foot"><span>CDI Academy · وصل صادر من سجل دفعات Web12</span><span>رقم الدفعة: {{ $payment->id }}</span></footer>
    </main>
</body>
</html>
