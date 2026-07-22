@extends('admin.layouts.app')
@section('title','Gallery')
@section('content')
<x-admin.page-header title="Farm Gallery" description="Upload and manage the images used by the homepage lightbox gallery."><x-slot:actions><a class="button primary" href="{{ route('admin.gallery-items.create') }}"><x-admin.icon name="plus" :size="17" /> Add image</a></x-slot:actions></x-admin.page-header>
<form method="POST" action="{{ route('admin.section-settings.update', 'gallery') }}">@csrf @method('PUT')
<div class="panel">
    <x-admin.panel-header title="Section heading" description="Manage the eyebrow, heading and description displayed above the gallery images." icon="edit" />
    <div class="form-grid">
        <x-admin.input name="gallery_eyebrow" label="Eyebrow text" :value="$sectionSettings['gallery_eyebrow'] ?? ''" required />
        <x-admin.input name="gallery_title" label="Main heading" :value="$sectionSettings['gallery_title'] ?? ''" required full />
        <x-admin.textarea name="gallery_description" label="Description" :value="$sectionSettings['gallery_description'] ?? ''" required full />
    </div>
    <div class="form-actions"><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save section heading</button></div>
</div>
</form>
<div class="panel">
<x-admin.panel-header title="Gallery images" description="Use clear alt text to keep the public website accessible." icon="gallery"><x-slot:actions><span class="section-count">{{ $items->count() }} images</span></x-slot:actions></x-admin.panel-header>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Image</th><th>Alt text</th><th>Status</th><th class="actions-column">Actions</th></tr></thead><tbody>
@forelse($items as $item)<tr><td data-label="Image"><img class="thumb" src="{{ $item->image_url }}" alt=""></td><td data-label="Alt text"><span class="table-primary">{{ $item->image_alt }}</span></td><td data-label="Status"><span class="status {{ $item->is_active ? '' : 'off' }}"><span></span>{{ $item->is_active ? 'Active' : 'Hidden' }}</span></td><td data-label="Actions"><div class="row-actions"><a class="icon-btn edit" href="{{ route('admin.gallery-items.edit',$item) }}" aria-label="Edit gallery image"><x-admin.icon name="edit" :size="17" /></a><form method="POST" action="{{ route('admin.gallery-items.destroy',$item) }}" data-confirm="Delete this gallery image?">@csrf @method('DELETE')<button class="icon-btn danger" type="submit" aria-label="Delete gallery image"><x-admin.icon name="trash" :size="17" /></button></form></div></td></tr>
@empty<tr class="empty-row"><td colspan="4"><div class="empty-state"><span><x-admin.icon name="gallery" :size="28" /></span><strong>No gallery images yet</strong><p>Add the first farm photograph to the homepage.</p><a class="button secondary" href="{{ route('admin.gallery-items.create') }}">Add image</a></div></td></tr>@endforelse
</tbody></table></div></div>
@endsection
