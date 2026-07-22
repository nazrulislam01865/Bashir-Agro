@props(['name','label','value'=>null,'required'=>false,'full'=>false,'help'=>null,'rows'=>5])
<div class="field {{ $full ? 'full' : '' }} {{ $errors->has($name) ? 'has-error' : '' }}">
    <label for="{{ $name }}"><span>{{ $label }}</span>@if($required)<em>Required</em>@endif</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @if($required) required @endif {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)<span class="field-error">{{ $message }}</span>@else @if($help)<span class="help">{{ $help }}</span>@endif @enderror
</div>
