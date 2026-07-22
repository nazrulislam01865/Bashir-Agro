@extends('admin.layouts.app')
@section('title',"Owner's Message")
@section('content')
<x-admin.page-header title="Owner's Message" description="Update the portrait, message and owner identity displayed on the homepage." />
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.owner-message.update') }}">@csrf @method('PUT')
<div class="panel">
    <x-admin.panel-header title="Message content" description="Write the owner's main quote in a clear, natural voice." icon="owner" />
    <div class="form-grid">
        <x-admin.input name="eyebrow" label="Eyebrow text" :value="$item->eyebrow" required />
        <x-admin.input name="title" label="Section heading" :value="$item->title" required full />
        <x-admin.textarea name="description" label="Main quote" :value="$item->description" required full help="Quotation marks are added automatically on the website." />
        <x-admin.input name="owner_name" label="Owner name" :value="$item->owner_name" required />
        <x-admin.input name="owner_designation" label="Designation" :value="$item->owner_designation" required />
        <x-admin.image-field :current="$item->image_url" :required="!$item->image_path" label="Owner portrait" :ratio-width="4" :ratio-height="5" ratio-message="The owner portrait must have a 4:5 aspect ratio." help="JPG, PNG or WebP. The portrait must have a 4:5 aspect ratio; any pixel dimensions are accepted. Maximum 5 MB." />
        <x-admin.input name="image_alt" label="Image alt text" :value="$item->image_alt" required help="Describe the portrait for accessibility." />
    </div>
    <div class="form-actions"><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save owner's message</button></div>
</div></form>
@endsection
