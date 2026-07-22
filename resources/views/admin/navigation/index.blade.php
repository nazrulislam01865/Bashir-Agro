@extends('admin.layouts.app')
@section('title','Navigation Menu')
@section('content')
<x-admin.page-header title="Navigation Menu" description="Control the labels and visibility of the website header and footer links."><x-slot:actions><a class="button primary" href="{{ route('admin.navigation-items.create') }}"><x-admin.icon name="plus" :size="17" /> Add menu item</a></x-slot:actions></x-admin.page-header>
<div class="panel">
<x-admin.panel-header title="Website links" description="Each website section can appear once. Use the arrow controls to change menu position." icon="menu"><x-slot:actions><span class="section-count">{{ $items->count() }} links</span></x-slot:actions></x-admin.panel-header>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Menu label</th><th>Website section</th><th>Link</th><th>Status</th><th class="actions-column">Actions</th></tr></thead><tbody>
@forelse($items as $item)<tr><td data-label="Menu label"><strong class="table-primary">{{ $item->label }}</strong></td><td data-label="Website section">{{ $item->section_name }}</td><td data-label="Link"><code>{{ $item->url }}</code></td><td data-label="Status"><span class="status {{ $item->is_active ? '' : 'off' }}"><span></span>{{ $item->is_active ? 'Visible' : 'Hidden' }}</span></td><td data-label="Actions"><div class="row-actions nav-row-actions">
    <form method="POST" action="{{ route('admin.navigation-items.move',$item) }}">@csrf<input type="hidden" name="direction" value="up"><button class="icon-btn" type="submit" aria-label="Move {{ $item->label }} up" @disabled($loop->first)><x-admin.icon name="chevron-up" :size="17" /></button></form>
    <form method="POST" action="{{ route('admin.navigation-items.move',$item) }}">@csrf<input type="hidden" name="direction" value="down"><button class="icon-btn" type="submit" aria-label="Move {{ $item->label }} down" @disabled($loop->last)><x-admin.icon name="chevron-down" :size="17" /></button></form>
    <a class="icon-btn edit" href="{{ route('admin.navigation-items.edit',$item) }}" aria-label="Edit navigation item"><x-admin.icon name="edit" :size="17" /></a>
    <form method="POST" action="{{ route('admin.navigation-items.destroy',$item) }}" data-confirm="Delete this navigation item?">@csrf @method('DELETE')<button class="icon-btn danger" type="submit" aria-label="Delete navigation item"><x-admin.icon name="trash" :size="17" /></button></form>
</div></td></tr>
@empty<tr class="empty-row"><td colspan="5"><div class="empty-state"><span><x-admin.icon name="menu" :size="28" /></span><strong>No navigation items yet</strong><p>Add a link to a homepage section.</p><a class="button secondary" href="{{ route('admin.navigation-items.create') }}">Add menu item</a></div></td></tr>@endforelse
</tbody></table></div></div>
@endsection
