@extends('admin.layouts.app')
@section('title','Focus Areas')
@section('content')
<x-admin.page-header title="Focus Areas" description="Manage the activity cards shown in the exact public template layout."><x-slot:actions><a class="button primary" href="{{ route('admin.focus-areas.create') }}"><x-admin.icon name="plus" :size="17" /> Add focus area</a></x-slot:actions></x-admin.page-header>
<form method="POST" action="{{ route('admin.section-settings.update', 'focus') }}">@csrf @method('PUT')
<div class="panel">
    <x-admin.panel-header title="Section heading" description="Manage the eyebrow, heading and description displayed above the focus-area cards." icon="edit" />
    <div class="form-grid">
        <x-admin.input name="focus_eyebrow" label="Eyebrow text" :value="$sectionSettings['focus_eyebrow'] ?? ''" required />
        <x-admin.input name="focus_title" label="Main heading" :value="$sectionSettings['focus_title'] ?? ''" required full />
        <x-admin.textarea name="focus_description" label="Description" :value="$sectionSettings['focus_description'] ?? ''" required full />
    </div>
    <div class="form-actions"><button class="button primary" type="submit"><x-admin.icon name="check" :size="17" /> Save section heading</button></div>
</div>
</form>
<div class="panel">
<x-admin.panel-header title="Farm activity cards" description="Keep titles concise so every card remains visually balanced." icon="focus"><x-slot:actions><span class="section-count">{{ $items->count() }} areas</span></x-slot:actions></x-admin.panel-header>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Image</th><th>Area</th><th>Tagline</th><th>Status</th><th class="actions-column">Actions</th></tr></thead><tbody>
@forelse($items as $item)<tr><td data-label="Image"><img class="thumb" src="{{ $item->image_url }}" alt=""></td><td data-label="Area"><strong class="table-primary">{{ $item->title }}</strong></td><td data-label="Tagline">{{ $item->tagline }}</td><td data-label="Status"><span class="status {{ $item->is_active ? '' : 'off' }}"><span></span>{{ $item->is_active ? 'Active' : 'Hidden' }}</span></td><td data-label="Actions"><div class="row-actions"><a class="icon-btn edit" href="{{ route('admin.focus-areas.edit',$item) }}" aria-label="Edit focus area"><x-admin.icon name="edit" :size="17" /></a><form method="POST" action="{{ route('admin.focus-areas.destroy',$item) }}" data-confirm="Delete this focus area?">@csrf @method('DELETE')<button class="icon-btn danger" type="submit" aria-label="Delete focus area"><x-admin.icon name="trash" :size="17" /></button></form></div></td></tr>
@empty<tr class="empty-row"><td colspan="5"><div class="empty-state"><span><x-admin.icon name="focus" :size="28" /></span><strong>No focus areas yet</strong><p>Add an activity card for the public homepage.</p><a class="button secondary" href="{{ route('admin.focus-areas.create') }}">Add focus area</a></div></td></tr>@endforelse
</tbody></table></div></div>
@endsection
