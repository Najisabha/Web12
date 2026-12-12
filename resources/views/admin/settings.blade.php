@extends('layouts.admin')
@section('title', 'الإعدادات')
@section('admin-content')
<h1 class="h3 mb-4">إعدادات المنصة</h1>
<form class="subject-card d-grid gap-3" action="{{ route('admin.settings.update') }}" method="post">
    @csrf
    @method('PUT')
    @include('admin.validation')
    <label>رقم واتساب لطلب الحساب واستعادة كلمة المرور مع رمز الدولة دون علامة +
        <input type="tel" dir="ltr" name="whatsapp" class="form-control" pattern="[1-9][0-9]{7,14}" value="{{ old('whatsapp', $settings->whatsapp) }}" required>
    </label>
    <label>المدة الافتراضية لمؤقت التدريب بالدقائق
        <input type="number" min="1" max="180" name="minutes" class="form-control" value="{{ old('minutes', $settings->minutes) }}" required>
    </label>
    <label>إعلان في لوحة الطالب
        <textarea class="form-control" rows="4" name="notice" maxlength="500">{{ old('notice', $settings->notice) }}</textarea>
    </label>
    <div><button class="btn btn-primary">حفظ الإعدادات</button></div>
</form>
@endsection
