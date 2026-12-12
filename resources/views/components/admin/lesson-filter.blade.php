@props(['lessons', 'lessonUnits' => null])
<select class="form-select" name="lesson" aria-label="تصفية حسب الدرس">
    <option value="">كل الدروس</option>
    @foreach ($lessons as $slug => $name)
        <option value="{{ $slug }}" @if ($lessonUnits) data-unit="{{ $lessonUnits[$slug] }}" @endif @selected(request('lesson') === $slug)>{{ $name }}</option>
    @endforeach
</select>
