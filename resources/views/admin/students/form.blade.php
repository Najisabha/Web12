@extends('layouts.admin')

@php($heading = $student->exists ? 'تعديل بيانات الطالب' : 'إضافة طالب')
@section('title', $heading)

@section('admin-content')
<section class="auth-card" aria-labelledby="student-form-title">
    <h1 id="student-form-title">{{ $heading }}</h1>
    <form method="post" action="{{ $student->exists ? route('admin.students.update', $student) : route('admin.students.store') }}">
        @csrf
        @if ($student->exists) @method('PATCH') @endif
        <x-form-field name="name" label="الاسم الكامل" autocomplete="name" maxlength="255" :initial="$student->name" />
        <x-form-field name="username" label="اسم المستخدم" autocomplete="username" dir="ltr" maxlength="40" :initial="$student->username" />
        @unless ($student->exists)
            <x-student-password-fields />
        @endunless
        <div class="mb-3">
            <label class="form-label" for="is_active">حالة الحساب</label>
            <select name="is_active" id="is_active" @class(['form-select', 'is-invalid' => $errors->has('is_active')])
                @error('is_active') aria-invalid="true" aria-describedby="status-error" @enderror>
                <option value="1" @selected((string) old('is_active', (int) $student->is_active) === '1')>نشط</option>
                <option value="0" @selected((string) old('is_active', (int) $student->is_active) === '0')>غير نشط</option>
            </select>
            @error('is_active') <p class="field-error" id="status-error">{{ $message }}</p> @enderror
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary" type="submit">حفظ</button>
            <a class="btn btn-outline-primary" href="{{ route('admin.students.index') }}">إلغاء</a>
        </div>
    </form>
</section>
@endsection
