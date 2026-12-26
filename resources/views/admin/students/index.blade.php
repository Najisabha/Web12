@extends('layouts.admin')
@section('title', 'إدارة الطلاب')

@section('admin-content')
@error('confirmed') <p class="field-error" role="alert">{{ $message }}</p> @enderror
@error('is_active') <p class="field-error" role="alert">{{ $message }}</p> @enderror

<x-admin.directory title="إدارة الطلاب" :rows="$students" :columns="['الطالب', 'حالة الحساب', 'تاريخ الانتهاء', 'الإجراءات']"
    :url="route('admin.students.index')" :search="$search" placeholder="الاسم الكامل أو اسم المستخدم"
    :empty="$search !== '' || $status !== '' ? 'لا يوجد طلاب مطابقون لمعايير البحث.' : 'لا توجد حسابات طلاب في هذه الصفحة.'">
    <x-slot:create>
        <x-admin.tool class="primary" icon="person-plus" label="إضافة طالب" :href="route('admin.students.create')" />
    </x-slot:create>
    <x-slot:filter>
        <select class="form-select" id="student-status" name="status" aria-label="حالة الحساب">
            <option value="">جميع الحالات</option>
            <option value="active" @selected($status === 'active')>نشط</option>
            <option value="inactive" @selected($status === 'inactive')>غير نشط</option>
        </select>
    </x-slot:filter>
    @foreach ($students as $student)
        <tr class="admin-row">
            <th scope="row">
                <div class="student-identity">
                    <span class="avatar" aria-hidden="true">{{ mb_substr($student->name, 0, 1) }}</span>
                    <div>
                        <bdi>{{ $student->name }}</bdi>
                        <small class="d-block"><bdi dir="ltr">{{ $student->username }}</bdi> · <bdi dir="ltr">#{{ $student->id }}</bdi></small>
                    </div>
                </div>
            </th>
            <td><span @class(['admin-state', 'enabled' => $student->canAccessStudentArea()])>{{ $student->canAccessStudentArea() ? 'نشط' : ($student->is_active && $student->expires_at ? 'منتهي الصلاحية' : 'غير نشط') }}</span></td>
            <td class="student-date">
                <span class="d-sm-none">تاريخ الانتهاء</span>
                @if ($student->expires_at)
                    <time dir="ltr" datetime="{{ $student->expires_at->toDateString() }}">{{ $student->expires_at->toDateString() }}</time>
                @else
                    <span>دون انتهاء</span>
                @endif
            </td>
            <td>
                <div class="admin-actions" role="group" aria-label="إجراءات {{ $student->name }}">
                    <x-admin.tool icon="pencil-square" label="تعديل بيانات الطالب" :href="route('admin.students.edit', $student)" />
                    <x-admin.tool icon="receipt" label="فواتير ودفعات الطالب" :href="route('admin.students.payments', $student)" />
                    <x-admin.tool icon="chat-dots" label="إرسال رسالة شخصية إلى {{ $student->name }}" :href="route('admin.notifications.index', ['recipient' => $student->id])" />
                    <x-admin.tool icon="key" label="إعادة تعيين كلمة المرور" :href="route('admin.students.password.edit', $student)" />
                    <form method="post" action="{{ route('admin.students.status', $student) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="is_active" value="{{ $student->is_active ? '0' : '1' }}">
                        @php($action = $student->is_active ? 'تعطيل الحساب' : 'تفعيل الحساب')
                        <x-admin.tool type="submit" :class="$student->is_active ? 'pause' : 'resume'" :label="$action" :icon="$student->is_active ? 'pause-circle' : 'play-circle'" />
                    </form>
                    <x-admin.tool class="remove" icon="trash3" label="حذف الطالب" :data-delete-url="route('admin.students.destroy', $student)" :data-delete-name="$student->name" aria-haspopup="dialog" />
                </div>
            </td>
        </tr>
    @endforeach
</x-admin.directory>
<x-admin.delete-dialog title="حذف الطالب" message="هل تريد حذف حساب الطالب" />
@endsection
