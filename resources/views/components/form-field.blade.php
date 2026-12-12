@props(['name', 'label', 'type' => 'text', 'autocomplete', 'repopulate' => true, 'initial' => null, 'icon' => null])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <div @class(['position-relative', 'password-field' => $type === 'password'])>
        @if ($icon)
            <i class="field-icon bi bi-{{ $icon }}" aria-hidden="true"></i>
        @endif
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
            @class(['form-control', 'is-invalid' => $errors->has($name)])
            @if ($type !== 'password' && $repopulate) value="{{ is_scalar(old($name, $initial)) ? old($name, $initial) : '' }}" @endif
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes }} required>
        @if ($type === 'password')
            <button class="password-eye" type="button" data-password-toggle="{{ $name }}" aria-controls="{{ $name }}" aria-label="إظهار كلمة المرور" aria-pressed="false" hidden>
                <i class="bi bi-eye-slash" aria-hidden="true"></i>
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
        @endif
    </div>
    @error($name)<p class="field-error" id="{{ $name }}-error">{{ $message }}</p>@enderror
</div>
