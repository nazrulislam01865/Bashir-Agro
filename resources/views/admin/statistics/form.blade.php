@extends('admin.layouts.app')
@section('title',$item->exists ? 'Edit Statistic' : 'Add Statistic')
@section('content')
<x-admin.page-header :title="$item->exists ? 'Edit Statistic' : 'Add Statistic'" description="Each record controls one visible counter card below the hero." />
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.statistics.update',$item) : route('admin.statistics.store') }}">@csrf @if($item->exists) @method('PUT') @endif
<div class="panel form-panel-narrow">
    <x-admin.panel-header title="Statistic details" description="Upload a clear image and keep the number and label easy to scan." icon="stats" />
    <div class="form-grid">
        <x-admin.image-field :current="$item->image_url" :required="blank($item->image_path)" label="Statistic image" :max-kb="3072" :ratio-width="1" :ratio-height="1" ratio-message="The statistic image must be square (1:1)." help="PNG, JPG or WebP. The image must be square (1:1); any pixel dimensions are accepted. Maximum 3 MB." />
        <x-admin.input name="value" label="Counter value" type="number" min="0" :value="$item->value ?? 0" required />
        <x-admin.input name="suffix" label="Suffix" :value="$item->suffix" help="Optional. Example: %" />
        <x-admin.input name="label" label="Label" :value="$item->label" required full />
        <div class="field full toggle-field"><x-admin.toggle :checked="$item->exists ? $item->is_active : true" description="Visible on the homepage" /></div>
    </div>
    <div class="form-actions"><a class="button secondary" href="{{ route('admin.statistics.index') }}">Cancel</a><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save statistic</button></div>
</div></form>
@endsection
