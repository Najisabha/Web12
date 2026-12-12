@props(['title', 'rows', 'columns', 'url' => null, 'search' => '', 'placeholder' => 'بحث', 'empty' => 'لا توجد سجلات مطابقة.'])
<section class="admin-directory" aria-labelledby="directory-title">
    <header class="d-flex flex-wrap align-items-center gap-2">
        <h1 class="h4 mb-0" id="directory-title">{{ $title }}</h1>
        <span class="admin-count">{{ $rows->total() }}</span>
        @isset($create)
            <div class="ms-auto">{{ $create }}</div>
        @endisset
    </header>
    @if ($url)
        <form class="admin-search" action="{{ $url }}" method="get" role="search">
            <label class="admin-query">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input class="form-control" type="search" name="q" value="{{ $search }}" maxlength="255" aria-label="{{ $placeholder }}" placeholder="{{ $placeholder }}">
            </label>
            {{ $filter ?? '' }}
            <x-admin.tool type="submit" class="primary" icon="arrow-left" label="بحث" />
            @if ($search !== '' || request()->anyFilled(['unit', 'lesson', 'level', 'status']))
                <x-admin.tool :href="$url" icon="x-lg" label="مسح التصفية" />
            @endif
        </form>
    @endif
    {{ $toolbar ?? '' }}
    <table class="table admin-table align-middle mb-0" aria-labelledby="directory-title">
        <thead>
            <tr>
                @foreach ($columns as $column)
                    <th scope="col" @class(['text-center' => $column === 'الإجراءات'])>{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @if ($rows->isEmpty())
                <tr><td colspan="{{ count($columns) }}" class="text-center text-secondary py-4">{{ $empty }}</td></tr>
            @else
                {{ $slot }}
            @endif
        </tbody>
    </table>
</section>
@if ($rows->hasPages())
    <div class="mt-3">{{ $rows->links('pagination::bootstrap-5') }}</div>
@endif
