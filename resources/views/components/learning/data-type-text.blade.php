@props(['text', 'enabled' => true])
@php
    $englishTypes = 'string|int(?:eger)?|float|double|bool(?:ean)?|array|object|resource|null|varchar|char|varbinary|binary|bigint|smallint|tinyint|decimal|datetime|timestamp';
    $arabicTypes = preg_replace('/\p{L}/u', '$0\p{M}*', 'النصية|عدد صحيح|الأعداد الصحيحة|عدد عشري|الأعداد العشرية|قيمة منطقية|القيمة المنطقية|القيم المنطقية|مصفوفة|المصفوفة|المصفوفات|الكائنات|القيم الفارغة');
    $types = $englishTypes.'|'.$arabicTypes;
    $parts = $enabled ? preg_split('/(?<![\p{L}\p{M}\p{N}_$])('.$types.')(?![\p{L}\p{M}\p{N}_])/iu', $text, -1, PREG_SPLIT_DELIM_CAPTURE) : [$text];

    foreach ($parts as $index => $part) {
        echo $index % 2 ? '<bdi class="textbook-data-type">'.e($part).'</bdi>' : e($part);
    }
@endphp
