@extends('admin.layouts.app')
@section('title','Call to Action')
@section('content')
<x-admin.page-header title="Call to Action" description="Manage the wholesale and supply banner displayed above the footer." />
<form method="POST" action="{{ route('admin.cta.update') }}">@csrf @method('PUT')
<div class="panel form-panel-narrow">
    <x-admin.panel-header title="Banner content" description="Use a clear heading and one direct action for visitors." icon="cta" />
    <div class="form-grid">
        <x-admin.input name="eyebrow" label="Eyebrow text" :value="$item->eyebrow" required />
        <x-admin.input name="title" label="Heading" :value="$item->title" required full />
        <x-admin.textarea name="description" label="Description" :value="$item->description" required full />
        <x-admin.input name="button_label" label="Button label" :value="$item->button_label" required />
        <x-admin.input name="button_url" label="Button URL" :value="$item->button_url" required help="Examples: tel:+880... or mailto:hello@example.com" />
    </div>
    <div class="form-actions"><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save call to action</button></div>
</div></form>
@endsection
