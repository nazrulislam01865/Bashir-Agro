@props(['name','label','type'=>'text','value'=>null,'required'=>false,'full'=>false,'help'=>null,'min'=>null])
<div class="field {{ $full ? 'full' : '' }} {{ $errors->has($name) ? 'has-error' : '' }}">
    <label for="{{ $name }}"><span>{{ $label }}</span>@if($required)<em>Required</em>@endif</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @if($required) required @endif @if($min !== null) min="{{ $min }}" @endif {{ $attributes }}>
    @error($name)<span class="field-error">{{ $message }}</span>@else @if($help)<span class="help">{{ $help }}</span>@endif @enderror
</div>
