@props(['label', 'icon', 'href' => null, 'type' => 'button'])
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class('admin-tool') }} aria-label="{{ $label }}" title="{{ $label }}">
        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class('admin-tool') }} aria-label="{{ $label }}" title="{{ $label }}">
        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
    </button>
@endif
