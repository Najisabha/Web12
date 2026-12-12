@props(['units'])
<select class="form-select" name="unit" aria-label="تصفية حسب الوحدة">
    <option value="">كل الوحدات</option>
    @foreach ($units as $slug => $unit)
        <option value="{{ $slug }}" @selected(request('unit') === $slug)>{{ $unit['label'] }}</option>
    @endforeach
</select>
