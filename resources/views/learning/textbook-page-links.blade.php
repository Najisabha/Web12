<div class="d-flex flex-wrap gap-2 small">
    @foreach (array_unique($pages) as $page)
        <a href="{{ route('student.textbook') }}#page={{ $page + \App\Learning\Curriculum::TEXTBOOK_PAGE_OFFSET }}" target="_blank" rel="noopener">
            صفحة {{ $page }} في الكتاب <span class="visually-hidden">(تبويب جديد)</span>
        </a>
    @endforeach
</div>
