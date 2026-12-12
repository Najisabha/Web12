@foreach ($examples as $example)
    <figure class="border rounded-3 p-3 mb-3">
        @php($transcription = $example['transcription'])
        <figcaption class="fw-bold mb-2">مثال {{ $example['number'] }} من الكتاب <span class="d-block">{{ $example['title'] }}</span></figcaption>
        @if (isset($transcription['intro']))
            <p class="mb-2">{{ $transcription['intro'] }}</p>
        @endif
        @foreach ($example['parts'] as $part)
            @if (! $transcription || in_array($part['image'], $transcription['illustrations'] ?? [], true))
                <div class="mb-2">
                    <a href="{{ route('student.textbook.example', $part['image']) }}" target="_blank" rel="noopener" aria-label="تكبير مثال {{ $example['number'] }} من صفحة {{ $part['page'] }} (تبويب جديد)">
                        <img class="img-fluid border rounded" src="{{ route('student.textbook.example', $part['image']) }}"
                             width="{{ $part['width'] }}" height="{{ $part['height'] }}" loading="lazy"
                             alt="{{ $part['alt'] ?? ($example['title'].'، صفحة '.$part['page']) }}">
                    </a>
                </div>
            @endif
        @endforeach
        @if (isset($transcription['sequence']))
            @include('learning.textbook-sequence', ['sequence' => $transcription['sequence']])
        @elseif ($transcription)
            @foreach ($transcription['blocks'] as $caption => $code)
                @include('learning.textbook-code-block', ['caption' => $caption, 'code' => $code])
            @endforeach
            @if (isset($transcription['result']))
                <div class="lesson-result mb-2"><p>{{ $transcription['result'] }}</p></div>
            @endif
        @endif
        @include('learning.textbook-page-links', ['pages' => [...array_column($example['parts'], 'page'), ...($transcription['extraPages'] ?? [])]])
    </figure>
@endforeach
