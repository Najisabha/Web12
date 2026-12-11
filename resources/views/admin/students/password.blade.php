@extends('layouts.admin')
@section('title', 'إعادة تعيين كلمة المرور')

@section('admin-content')
<section class="auth-card" aria-labelledby="password-title">
    <h1 id="password-title">إعادة تعيين كلمة المرور</h1>
    <p><bdi>{{ $student->name }}</bdi></p>
    <form method="post" action="{{ route('admin.students.password.update', $student) }}">
        @csrf
        @method('PATCH')
        <x-student-password-fields />
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary" type="submit">حفظ كلمة المرور</button>
            <a class="btn btn-outline-primary" href="{{ route('admin.students.index') }}">إلغاء</a>
        </div>
    </form>
</section>
@endsection
