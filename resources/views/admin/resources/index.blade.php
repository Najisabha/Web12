@extends('layouts.admin')
@section('title', 'إدارة الموارد الدراسية')

@section('admin-content')
@if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
<section class="auth-card mb-4">
    <h1>إدارة الموارد الدراسية</h1>
    <form method="post" action="{{ route('admin.resources.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label" for="resource-unit">الوحدة</label><select class="form-select" id="resource-unit" name="unit" required><option value="">اختر الوحدة</option>@foreach ($units as $key => $unit)<option value="{{ $key }}" @selected(old('unit') === $key)>{{ $unit['label'] }}</option>@endforeach</select>@error('unit')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="resource-title">العنوان</label><input class="form-control" id="resource-title" name="title" maxlength="255" value="{{ old('title') }}" required>@error('title')<p class="field-error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="mb-3"><label class="form-label" for="resource-description">الوصف</label><textarea class="form-control" id="resource-description" name="description" maxlength="2000" rows="2">{{ old('description') }}</textarea>@error('description')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="row g-3 mb-3">
            <div class="col-md-8"><label class="form-label" for="resource-file">الملف أو الوسيط</label><input class="form-control" type="file" id="resource-file" name="file" accept=".pdf,.png,.jpg,.jpeg,.webp,.mp4,.mp3,.wav,.zip,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt" required><small class="text-secondary">الحد الأقصى 50 MB.</small>@error('file')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="resource-published">الحالة</label><select class="form-select" id="resource-published" name="published"><option value="1">منشور</option><option value="0">مخفي</option></select></div>
        </div>
        <button class="btn btn-primary" type="submit">إضافة المورد</button>
    </form>
</section>
<section class="auth-card">
    <h2 class="h4">الموارد المضافة</h2>
    @forelse ($resources as $resource)
        <article class="border-bottom py-3">
            <form method="post" action="{{ route('admin.resources.update', $resource) }}">
                @csrf @method('PATCH')
                <div class="row g-2 align-items-end">
                    <div class="col-md-3"><label class="form-label" for="unit-{{ $resource->id }}">الوحدة</label><select class="form-select" id="unit-{{ $resource->id }}" name="unit">@foreach ($units as $key => $unit)<option value="{{ $key }}" @selected($resource->unit === $key)>{{ $unit['label'] }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label" for="title-{{ $resource->id }}">العنوان</label><input class="form-control" id="title-{{ $resource->id }}" name="title" value="{{ $resource->title }}" maxlength="255" required></div>
                    <div class="col-md-3"><label class="form-label" for="description-{{ $resource->id }}">الوصف</label><input class="form-control" id="description-{{ $resource->id }}" name="description" value="{{ $resource->description }}" maxlength="2000"></div>
                    <div class="col-md-2"><label class="form-label" for="published-{{ $resource->id }}">الحالة</label><select class="form-select" id="published-{{ $resource->id }}" name="published"><option value="1" @selected($resource->published)>منشور</option><option value="0" @selected(! $resource->published)>مخفي</option></select></div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 mt-2"><small class="text-secondary"><bdi dir="ltr">{{ $resource->original_name }}</bdi></small><button class="btn btn-outline-primary btn-sm" type="submit">حفظ التعديل</button></div>
            </form>
            <form method="post" action="{{ route('admin.resources.destroy', $resource) }}" class="mt-2" onsubmit="return confirm('تأكيد حذف المورد {{ $resource->title }}؟')">
                @csrf @method('DELETE')<input type="hidden" name="confirmed" value="yes"><button class="btn btn-outline-danger btn-sm" type="submit">حذف المورد</button>
            </form>
        </article>
    @empty
        <p>لا توجد موارد مضافة.</p>
    @endforelse
    {{ $resources->links() }}
</section>
@endsection
