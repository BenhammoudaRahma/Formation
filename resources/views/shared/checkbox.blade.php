@php
    $class ??= null;
@endphp

<div @class(["form-check form-switch", $class])>

    
    <input type="hidden" name="{{ $name }}" value="0">

    
    <input
        type="checkbox"
        class="form-check-input"
        id="{{ $name }}"
        name="{{ $name }}"
        value="1"
        {{ old($name, $value) ? 'checked' : '' }}
    >

    <label class="form-check-label" for="{{ $name }}">
        {{ $label }}
    </label>

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>
