@extends('layouts.admin')
@section('title', 'إدارة الموضوعات')
@section('admin-content')
@error('confirmed') <p class="alert alert-danger">{{ $message }}</p> @enderror
<x-admin.directory title="إدارة الموضوعات" :rows="$topics" :columns="['الموضوع', 'الدرس', 'الترتيب', 'الإجراءات']"
    :url="route('admin.topics.index')" :search="$search" placeholder="ابحث عن موضوع">
    <x-slot:create>
        <x-admin.tool class="primary" icon="plus-lg" label="إضافة موضوع" :href="route('admin.topics.create')" />
    </x-slot:create>
    <x-slot:filter>
        <x-admin.unit-filter :units="$units" />
        <x-admin.lesson-filter :lessons="$lessons" :lesson-units="$lessonUnits" />
    </x-slot:filter>
    @foreach ($topics as $topic)
        <tr class="admin-row">
            <th scope="row">{{ $topic->title }}</th>
            <td class="admin-detail">{{ $lessons[$topic->lesson_slug] ?? $topic->lesson_slug }}</td>
            <td><span class="admin-count"><span class="visually-hidden">الترتيب </span>{{ $topic->position }}</span></td>
            <td>
                <div class="admin-actions" role="group" aria-label="إجراءات {{ $topic->title }}">
                    <x-admin.tool icon="pencil-square" label="تعديل الموضوع" :href="route('admin.topics.edit', $topic)" />
                    <x-admin.tool class="remove" icon="trash3" label="حذف الموضوع" :data-delete-url="route('admin.topics.destroy', $topic)" :data-delete-name="$topic->title" aria-haspopup="dialog" />
                </div>
            </td>
        </tr>
    @endforeach
</x-admin.directory>
<x-admin.delete-dialog title="حذف الموضوع" message="هل تريد حذف الموضوع من مكتبة الطلاب" />
@endsection
