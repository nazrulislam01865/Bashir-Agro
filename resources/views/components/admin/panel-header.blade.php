@props(['title', 'description' => null, 'icon' => null])
<div class="panel-header">
    <div class="panel-heading-group">
        @if($icon)<span class="panel-heading-icon"><x-admin.icon :name="$icon" :size="19" /></span>@endif
        <div><h2 class="panel-title">{{ $title }}</h2>@if($description)<p>{{ $description }}</p>@endif</div>
    </div>
    @isset($actions)<div class="panel-actions">{{ $actions }}</div>@endisset
</div>
