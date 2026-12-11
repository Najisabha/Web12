@props(['name', 'label', 'type' => 'text', 'autocomplete', 'repopulate' => true, 'initial' => null])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <div @class(['input-group' => $type === 'password'])>
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
            @class(['form-control', 'is-invalid' => $errors->has($name)])
            @if ($type !== 'password' && $repopulate) value="{{ is_scalar(old($name, $initial)) ? old($name, $initial) : '' }}" @endif
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes }} required>
        @if ($type === 'password')
            <button class="btn btn-outline-secondary" type="button" data-password-toggle="{{ $name }}" aria-controls="{{ $name }}" aria-pressed="false" hidden>إظهار</button>
        @endif
    </div>
    @error($name)<p class="field-error" id="{{ $name }}-error">{{ $message }}</p>@enderror
</div>