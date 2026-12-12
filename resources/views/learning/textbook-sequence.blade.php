@foreach ($sequence as $step)
    @if (is_string($step))
        <p class="mb-2"><x-learning.data-type-text :text="$step" /></p>
    @elseif (isset($step['code']))
        @include('learning.textbook-code-block', ['caption' => $step['caption'], 'code' => $step['code']])
    @elseif (isset($step['result']))
        <div class="lesson-result mb-3">
            <strong>الناتج</strong>
            <div class="textbook-result-text" dir="auto">{{ $step['result'] }}</div>
        </div>
    @elseif (isset($step['image']))
        <a class="d-block mb-3" href="{{ route('student.textbook.example', $step['image']) }}" target="_blank" rel="noopener">
            <img class="img-fluid border rounded" src="{{ route('student.textbook.example', $step['image']) }}"
                 width="{{ $step['width'] }}" height="{{ $step['height'] }}" loading="lazy" alt="{{ $step['alt'] }}">
        </a>
    @elseif (isset($step['table']))
        @include('learning.textbook-tables', [
            'sectionTitle' => $step['sectionTitle'] ?? 'جدول النشاط',
            'tableSectionId' => 'textbook-tables-'.md5($step['table']),
            'textbookTables' => array_filter($textbookTables, fn ($table) => $table['title'] === $step['table']),
        ])
    @endif
@endforeach
