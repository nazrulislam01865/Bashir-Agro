@extends('admin.layouts.app')
@section('title',$item->exists ? 'Edit Focus Area' : 'Add Focus Area')
@section('content')
<x-admin.page-header :title="$item->exists ? 'Edit Focus Area' : 'Add Focus Area'" description="Manage only the content displayed on one focus-area card." />
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.focus-areas.update',$item) : route('admin.focus-areas.store') }}">@csrf @if($item->exists) @method('PUT') @endif
<div class="panel form-panel-narrow">
    <x-admin.panel-header title="Focus area details" description="Keep the title and description concise for a balanced card." icon="focus" />
    <div class="form-grid">
        <x-admin.input name="title" label="Title" :value="$item->title" required />
        <x-admin.input name="tagline" label="Card link text" :value="$item->tagline" required />
        <x-admin.textarea name="description" label="Description" :value="$item->description" required full />
        <x-admin.image-field :current="$item->image_url" :required="blank($item->image_path)" :ratio-width="16" :ratio-height="9" ratio-message="The image must have a 16:9 aspect ratio." help="JPG, PNG or WebP. Any pixel dimensions are accepted, but the image must have a 16:9 aspect ratio. Maximum 5 MB." />
        <x-admin.input name="image_alt" label="Image alt text" :value="$item->image_alt" required full help="Describe the image for accessibility." />
        <div class="field full toggle-field"><x-admin.toggle :checked="$item->exists ? $item->is_active : true" description="Visible in the Focus Areas section" /></div>
    </div>
    <div class="form-actions"><a class="button secondary" href="{{ route('admin.focus-areas.index') }}">Cancel</a><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save focus area</button></div>
</div></form>
@endsection
