@php
$label = ucfirst($name) ?? '';
$type = $type ?? 'text';
$name = $name ?? '';
$value = $value ?? '';
$class = $class ?? '';
@endphp

<div class="mb-3 {{ $class }}">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>


    @if($type === 'textarea')
        <textarea class="form-control @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}">{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" class="form-control @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}">
    @endif

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
