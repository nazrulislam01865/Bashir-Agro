@extends('admin.layouts.app')
@section('title',$item->exists ? 'Edit Menu Item' : 'Add Menu Item')
@section('content')
<x-admin.page-header :title="$item->exists ? 'Edit Menu Item' : 'Add Menu Item'" description="Choose the homepage section, set its visible label and control whether it appears." />
<form method="POST" action="{{ $item->exists ? route('admin.navigation-items.update',$item) : route('admin.navigation-items.store') }}">@csrf @if($item->exists) @method('PUT') @endif
<div class="panel form-panel-narrow">
    <x-admin.panel-header title="Menu item details" description="Only sections that exist in the current template are available." icon="menu" />
    <div class="form-grid">
        <x-admin.input name="label" label="Menu label" :value="$item->label" required />
        <div class="field {{ $errors->has('section_key') ? 'has-error' : '' }}">
            <label for="section_key"><span>Website section</span><em>Required</em></label>
            <select id="section_key" name="section_key" required>
                <option value="">Select a section</option>
                @foreach($sections as $key => $label)<option value="{{ $key }}" @selected(old('section_key',$item->section_key)===$key)>{{ $label }}</option>@endforeach
            </select>
            @error('section_key')<span class="field-error">{{ $message }}</span>@else<span class="help">A section can only be added once.</span>@enderror
        </div>
        <div class="field full toggle-field"><x-admin.toggle :checked="$item->exists ? $item->is_active : true" label="Visible" description="Show this link in the public header and footer" /></div>
    </div>
    <div class="form-actions"><a class="button secondary" href="{{ route('admin.navigation-items.index') }}">Cancel</a><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save menu item</button></div>
</div></form>
@endsection
