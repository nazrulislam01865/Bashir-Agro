@extends('admin.layouts.app')
@section('title',$item->exists ? 'Edit Slide Image' : 'Add Slide Image')
@section('content')
<x-admin.page-header :title="$item->exists ? 'Edit Slide Image' : 'Add Slide Image'" description="A slide contains only the fields required by the background-image carousel." />
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.hero-slides.update',$item) : route('admin.hero-slides.store') }}">@csrf @if($item->exists) @method('PUT') @endif
<div class="panel form-panel-narrow">
    <x-admin.panel-header title="Slide details" description="Use a wide, high-quality image for the best homepage result." icon="hero" />
    <div class="form-grid">
        <x-admin.image-field :current="$item->image_url" :required="blank($item->image_path)" label="Background image" :ratio-width="16" :ratio-height="9" ratio-message="The background image must have a 16:9 aspect ratio." help="JPG, PNG or WebP. The image must have a 16:9 aspect ratio; any pixel dimensions are accepted. Maximum 5 MB." />
        <x-admin.input name="image_alt" label="Image alt text" :value="$item->image_alt" required full help="Briefly describe what appears in the image." />
        <div class="field full toggle-field"><x-admin.toggle :checked="$item->exists ? $item->is_active : true" description="Visible in the homepage slider" /></div>
    </div>
    <div class="form-actions"><a class="button secondary" href="{{ route('admin.hero-slides.index') }}">Cancel</a><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save slide image</button></div>
</div></form>
@endsection
