@extends('admin.layouts.app')
@section('title','About Story')
@section('content')
<x-admin.page-header title="About Story" description="Manage the farm story, supporting image and checklist from one focused screen." />
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.about.update') }}">@csrf @method('PUT')
<div class="panel">
    <x-admin.panel-header title="Story content" description="These fields control the complete About section on the homepage." icon="about" />
    <div class="form-grid">
        <x-admin.input name="eyebrow" label="Eyebrow text" :value="$item->eyebrow" required />
        <x-admin.input name="title" label="Section heading" :value="$item->title" required full />
        <x-admin.textarea name="description_primary" label="First paragraph" :value="$item->description_primary" required full />
        <x-admin.textarea name="description_secondary" label="Second paragraph" :value="$item->description_secondary" full />
        <x-admin.image-field :current="$item->image_url" :ratio-width="3" :ratio-height="2" ratio-message="The About image must have a 3:2 aspect ratio." help="JPG, PNG or WebP. The image must have a 3:2 aspect ratio; any pixel dimensions are accepted. Maximum 5 MB." />
        <x-admin.input name="image_alt" label="Image alt text" :value="$item->image_alt" required help="Describe the image for accessibility." />
        <x-admin.input name="badge_title" label="Image badge title" :value="$item->badge_title" required />
        <x-admin.textarea name="badge_text" label="Image badge text" :value="$item->badge_text" required />
    </div>
</div>
<div class="panel">
    <x-admin.panel-header title="Key points" description="These check-mark items appear below the story paragraphs." icon="check">
        <x-slot:actions><button class="button secondary" type="button" data-add-point><x-admin.icon name="plus" :size="16" /> Add point</button></x-slot:actions>
    </x-admin.panel-header>
    <div class="repeat-list" data-points-container>
        @foreach($points as $index => $point)
        <div class="repeat-row">
            <input type="hidden" name="points[{{ $index }}][id]" value="{{ $point->id }}">
            <div class="field grow {{ $errors->has('points.'.$index.'.text') ? 'has-error' : '' }}"><label><span>Point text</span><em>Required</em></label><input name="points[{{ $index }}][text]" value="{{ old("points.$index.text",$point->text) }}" required>@error('points.'.$index.'.text')<span class="field-error">{{ $message }}</span>@enderror</div>
            <label class="toggle-control compact"><input type="checkbox" name="points[{{ $index }}][is_active]" value="1" @checked(old("points.$index.is_active",$point->is_active))><span class="toggle-track"><span></span></span><span class="toggle-copy"><b>Active</b></span></label>
            <button type="button" class="icon-btn danger" data-remove-point aria-label="Remove point"><x-admin.icon name="trash" :size="17" /></button>
        </div>
        @endforeach
    </div>
    @error('points')<span class="field-error standalone-error">{{ $message }}</span>@enderror
    <div class="form-actions"><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save about section</button></div>
</div>
</form>
@endsection
