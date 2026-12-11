@extends('layouts.admin')
@section('title', 'إدارة الموضوعات')
@section('admin-content')
<div class="d-flex justify-content-between flex-wrap gap-3 mb-4">
    <h1>إدارة الموضوعات</h1>
    <a class="btn btn-primary align-self-start" href="{{ route('admin.topics.create') }}">إضافة موضوع</a>
</div>
@error('confirmed') <p class="alert alert-danger">{{ $message }}</p> @enderror
<div class="subject-card table-responsive">
    <table class="table align-middle">
        <thead><tr><th>الموضوع</th><th>الدرس</th><th>الترتيب</th><th>الإجراءات</th></tr></thead>
        <tbody>
            @forelse ($topics as $topic)
                <tr>
                    <td>{{ $topic->title }}</td><td>{{ $lessons[$topic->lesson_slug] ?? $topic->lesson_slug }}</td><td>{{ $topic->position }}</td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.topics.edit', $topic) }}">تعديل</a>
                        <details class="mt-2">
                            <summary>حذف</summary>
                            <form method="post" action="{{ route('admin.topics.destroy', $topic) }}">
                                @csrf
                                @method('DELETE')
                                <p class="my-1">سيختفي الموضوع من مكتبة الطلاب.</p>
                                <button class="btn btn-sm btn-danger" name="confirmed" value="yes">تأكيد الحذف</button>
                            </form>
                        </details>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">لا توجد موضوعات.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $topics->links('pagination::bootstrap-5') }}</div>
@endsection
