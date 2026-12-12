@props(['name','label','type'=>'text','value'=>'','help'=>null])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @if($type !== 'password') value="{{ is_scalar(old($name,$value)) ? old($name,$value) : '' }}" @endif
        @if($errors->has($name)) aria-invalid="true" aria-describedby="err-{{ $name }}" @endif {{ $attributes }}>
        @if($help)
        <small>{{ $help }}</small>
    @endif
    @error($name)
        <span class="error" id="err-{{ $name }}">{{ $message }}</span>
    @enderror
</div>
