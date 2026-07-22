@extends('admin.layouts.app')
@section('title','Mission, Vision & Values')
@section('content')
<x-admin.page-header title="Mission, Vision & Values" description="Manage the direction cards while preserving their existing public design."><x-slot:actions><a class="button primary" href="{{ route('admin.direction-cards.create') }}"><x-admin.icon name="plus" :size="17" /> Add card</a></x-slot:actions></x-admin.page-header>
<form method="POST" action="{{ route('admin.section-settings.update', 'direction') }}">@csrf @method('PUT')
<div class="panel">
    <x-admin.panel-header title="Section heading" description="Manage the eyebrow and heading displayed above the Mission, Vision and Values cards." icon="edit" />
    <div class="form-grid">
        <x-admin.input name="direction_eyebrow" label="Eyebrow text" :value="$sectionSettings['direction_eyebrow'] ?? ''" required />
        <x-admin.input name="direction_title" label="Main heading" :value="$sectionSettings['direction_title'] ?? ''" required full />
    </div>
    <div class="form-actions"><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save section heading</button></div>
</div>
</form>
<div class="panel">
<x-admin.panel-header title="Direction cards" description="One record is normally used for Mission, Vision and Values." icon="direction"><x-slot:actions><span class="section-count">{{ $items->count() }} cards</span></x-slot:actions></x-admin.panel-header>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Number</th><th>Image</th><th>Title</th><th>Status</th><th class="actions-column">Actions</th></tr></thead><tbody>
@forelse($items as $item)<tr><td data-label="Number"><span class="number-cell">{{ $item->number }}</span></td><td data-label="Image"><img class="content-icon-thumb" src="{{ $item->image_url }}" alt=""></td><td data-label="Title"><strong class="table-primary">{{ $item->title }}</strong></td><td data-label="Status"><span class="status {{ $item->is_active ? '' : 'off' }}"><span></span>{{ $item->is_active ? 'Active' : 'Hidden' }}</span></td><td data-label="Actions"><div class="row-actions"><a class="icon-btn edit" href="{{ route('admin.direction-cards.edit',$item) }}" aria-label="Edit card"><x-admin.icon name="edit" :size="17" /></a><form method="POST" action="{{ route('admin.direction-cards.destroy',$item) }}" data-confirm="Delete this direction card?">@csrf @method('DELETE')<button class="icon-btn danger" type="submit" aria-label="Delete card"><x-admin.icon name="trash" :size="17" /></button></form></div></td></tr>
@empty<tr class="empty-row"><td colspan="5"><div class="empty-state"><span><x-admin.icon name="direction" :size="28" /></span><strong>No direction cards yet</strong><p>Add Mission, Vision or Values content.</p><a class="button secondary" href="{{ route('admin.direction-cards.create') }}">Add card</a></div></td></tr>@endforelse
</tbody></table></div></div>
@endsection
