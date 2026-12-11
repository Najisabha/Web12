@extends('layouts.admin')
@section('title', 'إدارة الطلاب')

@section('admin-content')
<header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="mb-0">إدارة الطلاب</h1>
    <a class="btn btn-primary" href="{{ route('admin.students.create') }}"><i class="bi bi-person-plus" aria-hidden="true"></i> إضافة طالب</a>
</header>
<form class="student-search mb-4" action="{{ route('admin.students.index') }}" method="get" role="search">
    <div class="row g-2 align-items-end">
        <div class="col-md">
            <label class="form-label" for="student-search">البحث عن طالب</label>
            <input class="form-control w-100" type="search" id="student-search" name="q" value="{{ $search }}" maxlength="255" placeholder="الاسم الكامل أو اسم المستخدم">
        </div>
        <div class="col-md-auto">
            <label class="form-label" for="student-status">حالة الحساب</label>
            <select class="form-select" id="student-status" name="status">
                <option value="">جميع الحالات</option>
                <option value="active" @selected($status === 'active')>نشط</option>
                <option value="inactive" @selected($status === 'inactive')>غير نشط</option>
            </select>
        </div>
        <div class="col-md-auto d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-outline-primary">بحث</button>
            @if ($search !== '' || $status !== '')
                <a class="btn btn-outline-secondary" href="{{ route('admin.students.index') }}">مسح التصفية</a>
            @endif
        </div>
    </div>
</form>
@error('confirmed') <p class="field-error" role="alert">{{ $message }}</p> @enderror
@error('is_active') <p class="field-error" role="alert">{{ $message }}</p> @enderror
<div class="subject-card p-0">
    <div class="table-responsive" role="region" aria-label="جدول الطلاب" tabindex="0">
        <table class="table student-table align-middle mb-0">
            <thead>
                <tr><th scope="col">رقم الطالب</th><th scope="col">الاسم الكامل</th><th scope="col">اسم المستخدم</th><th scope="col">حالة الحساب</th><th scope="col">تاريخ التسجيل</th><th scope="col">الإجراءات</th></tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <th scope="row"><bdi>{{ $student->name }}</bdi></th>
                        <td><bdi>{{ $student->username }}</bdi></td>
                        <td><span @class(['badge', 'text-bg-success' => $student->is_active, 'text-bg-secondary' => ! $student->is_active])>{{ $student->is_active ? 'نشط' : 'غير نشط' }}</span></td>
                        <td>
                            @if ($student->created_at)
                                <time dir="ltr" datetime="{{ $student->created_at->toDateString() }}">{{ $student->created_at->toDateString() }}</time>
                            @else
                                <span>غير متاح</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-2 student-actions">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.students.edit', $student) }}">تعديل بيانات الطالب</a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.students.password.edit', $student) }}">إعادة تعيين كلمة المرور</a>
                                <form method="post" action="{{ route('admin.students.status', $student) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_active" value="{{ $student->is_active ? '0' : '1' }}">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">{{ $student->is_active ? 'تعطيل الحساب' : 'تفعيل الحساب' }}</button>
                                </form>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-delete-student="{{ route('admin.students.destroy', $student) }}" data-student-name="{{ $student->name }}" aria-haspopup="dialog">حذف الطالب</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="bi bi-people d-block fs-4 mb-2" aria-hidden="true"></i>
                            {{ $search !== '' || $status !== '' ? 'لا يوجد طلاب مطابقون لمعايير البحث.' : 'لا توجد حسابات طلاب في هذه الصفحة.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $students->links('pagination::bootstrap-5') }}</div>
<dialog id="delete-student-dialog" aria-labelledby="delete-student-title">
    <h2 id="delete-student-title" class="h4">حذف الطالب</h2>
    <p>هل تريد حذف حساب الطالب <bdi data-delete-name></bdi>؟</p>
    <div class="d-flex flex-wrap gap-2">
        <form method="dialog"><button class="btn btn-outline-secondary" autofocus>إلغاء</button></form>
        <form method="post" data-delete-form>
            @csrf
            @method('DELETE')
            <input type="hidden" name="confirmed" value="yes">
            <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
        </form>
    </div>
</dialog>
@endsection
