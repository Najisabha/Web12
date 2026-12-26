@extends('layouts.admin')

@php($heading = $student->exists ? 'تعديل بيانات الطالب' : 'إضافة طالب')
@section('title', $heading)

@section('admin-content')
<div class="student-editor">
    <header class="student-editor-head">
        <div>
            <p class="mb-1">إدارة الطلاب</p>
            <h1 class="mb-1">{{ $heading }}</h1>
            @if ($student->exists)<span><bdi>{{ $student->name }}</bdi> · <bdi dir="ltr">#{{ $student->id }}</bdi></span>@endif
        </div>
        <a class="btn btn-outline-primary" href="{{ route('admin.students.index') }}">العودة إلى الطلاب</a>
    </header>

    @if ($student->exists)
        <section class="student-summary" aria-label="ملخص الطالب">
            @foreach ([
                ['إجمالي المدفوع', number_format((float) $summary['paymentsTotal'], 2), 'cash-stack'],
                ['الدفعات', $summary['paymentsCount'], 'receipt'],
                ['الدروس المكتملة', $summary['completedLessons'], 'journal-check'],
                ['الامتحانات المسلّمة', $summary['submittedExams'], 'clipboard-check'],
                ['الإشعارات غير المقروءة', $summary['unreadNotifications'], 'bell'],
            ] as [$label, $value, $icon])
                <div class="student-summary-item"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span><strong dir="ltr">{{ $value }}</strong></div>
            @endforeach
        </section>
        <nav class="student-editor-actions" aria-label="إجراءات حساب الطالب">
            <a class="btn btn-outline-primary" href="{{ route('admin.students.payments', $student) }}"><i class="bi bi-receipt" aria-hidden="true"></i> الدفعات والفواتير</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.notifications.index', ['recipient' => $student->id]) }}"><i class="bi bi-chat-dots" aria-hidden="true"></i> رسالة شخصية</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.students.password.edit', $student) }}"><i class="bi bi-key" aria-hidden="true"></i> إعادة تعيين كلمة المرور</a>
        </nav>
    @endif

    <form method="post" action="{{ $student->exists ? route('admin.students.update', $student) : route('admin.students.store') }}">
        @csrf
        @if ($student->exists) @method('PATCH') @endif
        <div class="row g-3">
            <div class="col-xl-7">
                <section class="student-editor-panel h-100" aria-labelledby="identity-title">
                    <div class="student-editor-panel-title"><i class="bi bi-person-vcard" aria-hidden="true"></i><div><h2 id="identity-title">بيانات الحساب</h2><p>الاسم وبيانات الدخول والتواصل.</p></div></div>
                    <div class="row g-3">
                        <div class="col-md-6"><x-form-field name="name" label="الاسم الكامل" autocomplete="name" maxlength="255" :initial="$student->name" /></div>
                        <div class="col-md-6"><x-form-field name="username" label="اسم المستخدم" autocomplete="username" dir="ltr" maxlength="40" :initial="$student->username" /></div>
                        <div class="col-12">
                            <label class="form-label" for="email">البريد الإلكتروني <span class="text-secondary fw-normal">(اختياري)</span></label>
                            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" autocomplete="email" maxlength="255" dir="ltr" value="{{ old('email', $student->email) }}">
                            @error('email')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    @unless ($student->exists)
                        <div class="student-editor-divider"></div>
                        <h3 class="h5 mb-3">كلمة المرور الأولية</h3>
                        <div class="row g-3"><div class="col-md-6"><x-form-field name="password" label="كلمة المرور" type="password" autocomplete="new-password" minlength="8" /></div><div class="col-md-6"><x-form-field name="password_confirmation" label="تأكيد كلمة المرور" type="password" autocomplete="new-password" minlength="8" /></div></div>
                    @endunless
                    @if ($student->exists)
                        <div class="student-editor-divider"></div>
                        <div class="student-editor-dates"><span>تاريخ التسجيل <strong dir="ltr">{{ $student->created_at?->toDateString() ?? '—' }}</strong></span><span>آخر تحديث <strong dir="ltr">{{ $student->updated_at?->toDateString() ?? '—' }}</strong></span></div>
                    @endif
                </section>
            </div>
            <div class="col-xl-5">
                <section class="student-editor-panel h-100" aria-labelledby="access-title">
                    <div class="student-editor-panel-title"><i class="bi bi-shield-check" aria-hidden="true"></i><div><h2 id="access-title">الوصول والصلاحية</h2><p>حالة الحساب وتاريخ انتهاء الوصول.</p></div></div>
                    <div class="mb-3">
                        <label class="form-label" for="is_active">حالة الحساب</label>
                        <select name="is_active" id="is_active" @class(['form-select', 'is-invalid' => $errors->has('is_active')])>
                            <option value="1" @selected((string) old('is_active', (int) $student->is_active) === '1')>نشط</option>
                            <option value="0" @selected((string) old('is_active', (int) $student->is_active) === '0')>غير نشط</option>
                        </select>
                        @error('is_active')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="expiry_mode">انتهاء صلاحية الحساب</label>
                        <select class="form-select" name="expiry_mode" id="expiry_mode">
                            <option value="none" @selected(old('expiry_mode', $student->expires_at ? 'date' : 'none') === 'none')>دون تاريخ انتهاء</option>
                            <option value="date" @selected(old('expiry_mode', $student->expires_at ? 'date' : 'none') === 'date')>تاريخ محدد</option>
                            <option value="days" @selected(old('expiry_mode') === 'days')>بعد عدد من الأيام</option>
                            <option value="months" @selected(old('expiry_mode') === 'months')>بعد عدد من الأشهر</option>
                        </select>
                        @error('expiry_mode')<p class="field-error">{{ $message }}</p>@enderror
                        <p class="form-text mb-0">يظل الحساب صالحًا حتى نهاية يوم الانتهاء. تُحسب المدة من يوم الحفظ.</p>
                    </div>
                    <div class="row g-2">
                        <div class="col-12"><label class="form-label" for="expires_at">تاريخ الانتهاء</label><input class="form-control" type="date" name="expires_at" id="expires_at" value="{{ old('expires_at', $student->expires_at?->toDateString()) }}">@error('expires_at')<p class="field-error">{{ $message }}</p>@enderror</div>
                        <div class="col-6"><label class="form-label" for="expiry_days">عدد الأيام</label><input class="form-control" type="number" min="1" max="36500" name="expiry_days" id="expiry_days" value="{{ old('expiry_days') }}">@error('expiry_days')<p class="field-error">{{ $message }}</p>@enderror</div>
                        <div class="col-6"><label class="form-label" for="expiry_months">عدد الأشهر</label><input class="form-control" type="number" min="1" max="1200" name="expiry_months" id="expiry_months" value="{{ old('expiry_months') }}">@error('expiry_months')<p class="field-error">{{ $message }}</p>@enderror</div>
                    </div>
                </section>
            </div>
        </div>
        <div class="student-editor-footer"><button class="btn btn-primary" type="submit">{{ $student->exists ? 'حفظ التعديلات' : 'إنشاء حساب الطالب' }}</button><a class="btn btn-outline-secondary" href="{{ route('admin.students.index') }}">إلغاء</a></div>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const mode = document.getElementById('expiry_mode');
    const fields = {date: document.getElementById('expires_at'), days: document.getElementById('expiry_days'), months: document.getElementById('expiry_months')};
    const update = () => {
        for (const [type, input] of Object.entries(fields)) {
            input.disabled = mode.value !== type;
            input.required = mode.value === type;
        }
    };
    mode.addEventListener('change', update);
    update();
});
</script>
@endsection
