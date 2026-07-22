@extends('admin.layouts.app')
@section('title','Hero Slider')
@section('content')
<x-admin.page-header title="Hero Slider" description="Manage the shared hero text and background images without changing the public design."><x-slot:actions><a class="button primary" href="{{ route('admin.hero-slides.create') }}"><x-admin.icon name="plus" :size="17" /> Add slide image</a></x-slot:actions></x-admin.page-header>

<form method="POST" action="{{ route('admin.hero-content.update') }}">@csrf @method('PUT')
<div class="panel">
    <x-admin.panel-header title="Hero content" description="This text stays visible while the background images rotate." icon="edit" />
    <div class="form-grid">
        <x-admin.input name="eyebrow" label="Eyebrow text" :value="$hero->eyebrow" required />
        <x-admin.input name="title" label="Main heading" :value="$hero->title" required full />
        <x-admin.textarea name="description" label="Description" :value="$hero->description" required full />
        <x-admin.input name="hero_primary_button" label="Primary button label" :value="$sectionSettings['hero_primary_button'] ?? 'Explore Our Farm'" required />
        <x-admin.input name="hero_secondary_button" label="Secondary button label" :value="$sectionSettings['hero_secondary_button'] ?? 'Talk to Us'" required />
    </div>
    <div class="form-actions"><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save hero content</button></div>
</div></form>

<div class="panel">
    <x-admin.panel-header title="Slider images" description="Add, edit, hide or remove the homepage background images." icon="hero"><x-slot:actions><span class="section-count">{{ $items->count() }} images</span></x-slot:actions></x-admin.panel-header>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Image</th><th>Alt text</th><th>Status</th><th class="actions-column">Actions</th></tr></thead><tbody>
    @forelse($items as $item)<tr><td data-label="Image"><img class="thumb" src="{{ $item->image_url }}" alt=""></td><td data-label="Alt text"><span class="table-primary">{{ $item->image_alt }}</span></td><td data-label="Status"><span class="status {{ $item->is_active ? '' : 'off' }}"><span></span>{{ $item->is_active ? 'Active' : 'Hidden' }}</span></td><td data-label="Actions"><div class="row-actions"><a class="icon-btn edit" href="{{ route('admin.hero-slides.edit',$item) }}" aria-label="Edit slide"><x-admin.icon name="edit" :size="17" /></a><form method="POST" action="{{ route('admin.hero-slides.destroy',$item) }}" data-confirm="Delete this hero slide?">@csrf @method('DELETE')<button class="icon-btn danger" type="submit" aria-label="Delete slide"><x-admin.icon name="trash" :size="17" /></button></form></div></td></tr>
    @empty<tr class="empty-row"><td colspan="4"><div class="empty-state"><span><x-admin.icon name="image" :size="28" /></span><strong>No hero images yet</strong><p>Add the first background image for the homepage slider.</p><a class="button secondary" href="{{ route('admin.hero-slides.create') }}">Add image</a></div></td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
