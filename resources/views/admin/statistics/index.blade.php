@extends('admin.layouts.app')
@section('title','Statistics')
@section('content')
<x-admin.page-header title="Statistics" description="Manage the counter cards displayed directly below the homepage hero."><x-slot:actions><a class="button primary" href="{{ route('admin.statistics.create') }}"><x-admin.icon name="plus" :size="17" /> Add statistic</a></x-slot:actions></x-admin.page-header>
<div class="panel">
<x-admin.panel-header title="Counter cards" description="Each card uses an uploaded image, value and short label." icon="stats"><x-slot:actions><span class="section-count">{{ $items->count() }} items</span></x-slot:actions></x-admin.panel-header>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Image</th><th>Value</th><th>Label</th><th>Status</th><th class="actions-column">Actions</th></tr></thead><tbody>
@forelse($items as $item)<tr><td data-label="Image"><img class="content-icon-thumb" src="{{ $item->image_url }}" alt=""></td><td data-label="Value"><strong class="table-number">{{ $item->value }}{{ $item->suffix }}</strong></td><td data-label="Label"><span class="table-primary">{{ $item->label }}</span></td><td data-label="Status"><span class="status {{ $item->is_active ? '' : 'off' }}"><span></span>{{ $item->is_active ? 'Active' : 'Hidden' }}</span></td><td data-label="Actions"><div class="row-actions"><a class="icon-btn edit" href="{{ route('admin.statistics.edit',$item) }}" aria-label="Edit statistic"><x-admin.icon name="edit" :size="17" /></a><form method="POST" action="{{ route('admin.statistics.destroy',$item) }}" data-confirm="Delete this statistic?">@csrf @method('DELETE')<button class="icon-btn danger" type="submit" aria-label="Delete statistic"><x-admin.icon name="trash" :size="17" /></button></form></div></td></tr>
@empty<tr class="empty-row"><td colspan="5"><div class="empty-state"><span><x-admin.icon name="stats" :size="28" /></span><strong>No statistics yet</strong><p>Add a counter card to show a key farm number.</p><a class="button secondary" href="{{ route('admin.statistics.create') }}">Add statistic</a></div></td></tr>@endforelse
</tbody></table></div></div>
@endsection
