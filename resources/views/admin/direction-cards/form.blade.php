@extends('admin.layouts.app')
@section('title',$item->exists ? 'Edit Direction Card' : 'Add Direction Card')
@section('content')
<x-admin.page-header :title="$item->exists ? 'Edit Direction Card' : 'Add Direction Card'" description="Use one record for Mission, Vision or Values." />
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.direction-cards.update',$item) : route('admin.direction-cards.store') }}">@csrf @if($item->exists) @method('PUT') @endif
<div class="panel form-panel-narrow">
    <x-admin.panel-header title="Direction card details" description="Use an uploaded image instead of an emoji so the section matches your brand." icon="direction" />
    <div class="form-grid">
        <x-admin.image-field :current="$item->image_url" :required="blank($item->image_path)" label="Card image" :max-kb="3072" :ratio-width="1" :ratio-height="1" ratio-message="The card image must be square (1:1)." help="PNG, JPG or WebP. The image must be square (1:1); any pixel dimensions are accepted. Maximum 3 MB." />
        <x-admin.input name="number" label="Number" :value="$item->number" required help="Example: 01" />
        <x-admin.input name="title" label="Title" :value="$item->title" required />
        <x-admin.textarea name="description" label="Description" :value="$item->description" required full />
        <div class="field full toggle-field"><x-admin.toggle :checked="$item->exists ? $item->is_active : true" description="Visible in the direction section" /></div>
    </div>
    <div class="form-actions"><a class="button secondary" href="{{ route('admin.direction-cards.index') }}">Cancel</a><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save card</button></div>
</div></form>
@endsection
