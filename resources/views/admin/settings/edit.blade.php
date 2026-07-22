@extends('admin.layouts.app')
@section('title','Site & Footer Settings')
@section('content')
<x-admin.page-header title="Site & Footer Settings" description="Manage the website logo, favicon, metadata, shared headings and footer content." />
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
    <div class="panel settings-panel">
        <x-admin.panel-header title="System Branding" description="One logo is used throughout the public website, admin panel and login screen. The favicon appears in browser tabs and bookmarks." icon="image" />
        <div class="form-grid">
            <x-admin.image-field
                name="logo"
                label="Main website logo"
                :current="$logoUrl"
                :required="!$logoUrl"
                :max-kb="3072"
                help="PNG, JPG or WebP. A transparent horizontal logo works best. Changing it updates the public header, public footer, admin sidebar and login screen. Maximum 3 MB."
            />

            <x-admin.image-field
                name="favicon"
                label="Browser favicon"
                :current="$faviconUrl"
                :max-kb="1024"
                accept=".ico,image/x-icon,image/vnd.microsoft.icon,image/png,image/jpeg,image/webp"
                allowed-types="image/x-icon,image/vnd.microsoft.icon,image/png,image/jpeg,image/webp"
                allowed-extensions="ico,png,jpg,jpeg,webp"
                type-message="Please select an ICO, PNG, JPG, JPEG or WebP favicon."
                help="Recommended: a square 32 × 32, 64 × 64 or 512 × 512 image. Maximum 1 MB. If no favicon is uploaded, the current main logo is used automatically."
            />
        </div>
    </div>

    @foreach($groups as $group => $settings)
        <div class="panel settings-panel">
            <x-admin.panel-header :title="$group" :description="'Shared settings for the '.$group.' area.'" icon="settings" />
            <div class="form-grid">
                @foreach($settings as $setting)
                    @if($setting->input_type === 'textarea')
                        <div class="field full {{ $errors->has('settings.'.$setting->key) ? 'has-error' : '' }}">
                            <label for="setting_{{ $setting->key }}"><span>{{ $setting->label }}</span>@if(in_array($setting->key,['meta_description','focus_description','gallery_description','footer_summary']))<em>Required</em>@endif</label>
                            <textarea id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]">{{ old('settings.'.$setting->key, $setting->value) }}</textarea>
                            @error('settings.'.$setting->key)<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    @else
                        <div class="field {{ $errors->has('settings.'.$setting->key) ? 'has-error' : '' }}">
                            <label for="setting_{{ $setting->key }}"><span>{{ $setting->label }}</span>@if($setting->key !== 'footer_note')<em>Required</em>@endif</label>
                            <input id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}">
                            @error('settings.'.$setting->key)<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endforeach
    <div class="sticky-form-actions"><span><x-admin.icon name="settings" :size="17" /> Branding and content changes apply across the complete system.</span><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save all settings</button></div>
</form>
@endsection
