@props(['name','label'])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <select name="{{ $name }}" id="{{ $name }}" {{ $attributes }}
        @if($errors->has($name)) aria-invalid="true" aria-describedby="err-{{ $name }}" @endif>{{ $slot }}</select>
    @error($name)
        <span class="error" id="err-{{ $name }}">{{ $message }}</span>
    @enderror
</div>
