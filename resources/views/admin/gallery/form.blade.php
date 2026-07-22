@extends('admin.layouts.app')
@section('title',$item->exists ? 'Edit Gallery Image' : 'Add Gallery Image')
@section('content')
<x-admin.page-header :title="$item->exists ? 'Edit Gallery Image' : 'Add Gallery Image'" description="Manage the image, accessibility text and visibility." />
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.gallery-items.update',$item) : route('admin.gallery-items.store') }}">@csrf @if($item->exists) @method('PUT') @endif
<div class="panel form-panel-narrow">
    <x-admin.panel-header title="Gallery image details" description="Use an original, clear farm image whenever possible." icon="gallery" />
    <div class="form-grid">
        <x-admin.image-field :current="$item->image_url" :required="blank($item->image_path)" :ratio-width="3" :ratio-height="2" ratio-message="The gallery image must have a 3:2 aspect ratio." help="JPG, PNG or WebP. The image must have a 3:2 aspect ratio; any pixel dimensions are accepted. Maximum 5 MB." />
        <x-admin.input name="image_alt" label="Image alt text" :value="$item->image_alt" required full help="Briefly describe the image for screen readers." />
        <div class="field full toggle-field"><x-admin.toggle :checked="$item->exists ? $item->is_active : true" description="Visible in the homepage gallery" /></div>
    </div>
    <div class="form-actions"><a class="button secondary" href="{{ route('admin.gallery-items.index') }}">Cancel</a><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save image</button></div>
</div></form>
@endsection
