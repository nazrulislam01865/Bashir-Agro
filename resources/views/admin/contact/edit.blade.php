@extends('admin.layouts.app')
@section('title','Contact Section')
@section('content')
<x-admin.page-header title="Contact Section" description="Manage the contact details and uploaded images displayed on the public website." />
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.contact.update') }}">@csrf @method('PUT')
<div class="panel">
    <x-admin.panel-header title="Section introduction" description="Heading and supporting text shown beside the contact information." icon="contact" />
    <div class="form-grid">
        <x-admin.input name="eyebrow" label="Eyebrow text" :value="$item->eyebrow" required />
        <x-admin.input name="title" label="Section heading" :value="$item->title" required />
        <x-admin.textarea name="description" label="Description" :value="$item->description" required full />
    </div>
</div>
<div class="panel">
    <x-admin.panel-header title="Business details" description="Keep these details accurate for customers and suppliers." icon="about" />
    <div class="form-grid">
        <x-admin.input name="address" label="Farm address" :value="$item->address" required full />
        <x-admin.input name="phone_primary" label="Primary phone" :value="$item->phone_primary" required />
        <x-admin.input name="phone_secondary" label="Secondary phone" :value="$item->phone_secondary" />
        <x-admin.input name="email" label="Email address" type="email" :value="$item->email" required />
        <x-admin.input name="business_hours" label="Business hours" :value="$item->business_hours" required />
        <x-admin.textarea name="map_embed_url" label="Google Maps link" :value="$item->map_embed_url" required full help="Paste a Google Maps Share link, maps.app.goo.gl short link, full location URL, or iframe embed URL. Exact Google place links are converted and centred automatically." />
        <x-admin.textarea name="note" label="Small note" :value="$item->note" full />
    </div>
</div>
<div class="panel">
    <x-admin.panel-header title="Contact images" description="Upload branded images to replace the previous contact emojis." icon="image" />
    <div class="form-grid contact-icon-grid">
        <x-admin.image-field name="address_icon" label="Address image" :full="false" :max-kb="2048" :current="$item->address_icon_url" :required="blank($item->address_icon_path)" :ratio-width="1" :ratio-height="1" ratio-message="The contact image must be square (1:1)." help="PNG, JPG or WebP. The image must be square (1:1); any pixel dimensions are accepted. Maximum 2 MB." />
        <x-admin.image-field name="phone_icon" label="Phone image" :full="false" :max-kb="2048" :current="$item->phone_icon_url" :required="blank($item->phone_icon_path)" :ratio-width="1" :ratio-height="1" ratio-message="The contact image must be square (1:1)." help="PNG, JPG or WebP. The image must be square (1:1); any pixel dimensions are accepted. Maximum 2 MB." />
        <x-admin.image-field name="email_icon" label="Email image" :full="false" :max-kb="2048" :current="$item->email_icon_url" :required="blank($item->email_icon_path)" :ratio-width="1" :ratio-height="1" ratio-message="The contact image must be square (1:1)." help="PNG, JPG or WebP. The image must be square (1:1); any pixel dimensions are accepted. Maximum 2 MB." />
        <x-admin.image-field name="hours_icon" label="Business hours image" :full="false" :max-kb="2048" :current="$item->hours_icon_url" :required="blank($item->hours_icon_path)" :ratio-width="1" :ratio-height="1" ratio-message="The contact image must be square (1:1)." help="PNG, JPG or WebP. The image must be square (1:1); any pixel dimensions are accepted. Maximum 2 MB." />
    </div>
    <div class="form-actions"><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save contact section</button></div>
</div></form>
@endsection
