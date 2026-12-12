@php($tableSectionId = $tableSectionId ?? 'textbook-tables')
<section class="textbook-tables" id="{{ $tableSectionId }}" aria-labelledby="{{ $tableSectionId }}-heading">
    <h2 id="{{ $tableSectionId }}-heading" class="h5"><i class="bi bi-table" aria-hidden="true"></i> {{ $sectionTitle }}</h2>
    @foreach ($textbookTables as $reference)
        <div class="textbook-table-card">
            @php($tableTitleId = $tableSectionId.'-title-'.$loop->index)
            <h3 id="{{ $tableTitleId }}" class="h6">{{ $reference['title'] }}</h3>
            @if (isset($reference['scans']))
                @foreach ($reference['scans'] as $image => $height)
                    <a class="d-block mb-2" href="{{ route('student.textbook.example', $image) }}" target="_blank" rel="noopener">
                        <img class="img-fluid rounded" src="{{ route('student.textbook.example', $image) }}"
                            width="1038" height="{{ $height }}" loading="lazy"
                            alt="{{ $reference['title'] }}، صفحة {{ $reference['pages'][$loop->index] }} (يفتح بحجم كامل)">
                    </a>
                @endforeach
            @else
                @php($wide = count($reference['headers']) > 3)
                @if ($wide)
                    <p class="small d-sm-none mb-2">مرّر الجدول أفقيًا لعرض جميع الأعمدة.</p>
                @endif
                <div class="table-responsive" tabindex="0" role="region" aria-labelledby="{{ $tableTitleId }}">
                    <table @class(['table table-bordered align-middle textbook-reference-table mb-0', 'textbook-reference-table-wide' => $wide]) aria-labelledby="{{ $tableTitleId }}">
                        <thead>
                            <tr>
                                @foreach ($reference['headers'] as $heading)
                                    <th scope="col">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reference['rows'] as $row)
                                <tr>
                                    @foreach ($row as $column => $cell)
                                        @php($tag = $loop->first ? 'th' : 'td')
                                        <{{ $tag }} @if($loop->first) scope="row" @endif>
                                            @if (in_array($column, $reference['typeColumns'] ?? [], true))
                                                <bdi class="textbook-data-type">{{ $cell }}</bdi>
                                            @elseif (in_array($column, $reference['codeColumns'] ?? [], true))
                                                <code dir="ltr">{{ $cell }}</code>
                                            @else
                                                <x-learning.data-type-text :text="$cell" />
                                            @endif
                                        </{{ $tag }}>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if (isset($reference['notes']))
                <ul class="mt-2 mb-0">
                    @foreach ($reference['notes'] as $note)
                        <li>{{ $note }}</li>
                    @endforeach
                </ul>
            @endif
            <div class="textbook-table-sources">
                @foreach ($reference['pages'] as $page)
                    <a href="{{ route('student.textbook') }}#page={{ $page + \App\Learning\Curriculum::TEXTBOOK_PAGE_OFFSET }}" target="_blank" rel="noopener">
                        صفحة {{ $page }} في الكتاب <span class="visually-hidden">(تبويب جديد)</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach
</section>
