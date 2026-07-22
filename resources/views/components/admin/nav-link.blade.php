@props(['route', 'patterns', 'icon', 'label', 'description' => null])
@php
    $matches = is_array($patterns) ? $patterns : [$patterns];
    $active = request()->routeIs(...$matches);
@endphp
<a class="admin-nav-link {{ $active ? 'active' : '' }}" href="{{ route($route) }}" @if($active) aria-current="page" @endif>
    <span class="admin-nav-icon"><x-admin.icon :name="$icon" :size="19" /></span>
    <span class="admin-nav-copy"><strong>{{ $label }}</strong>@if($description)<small>{{ $description }}</small>@endif</span>
    <span class="admin-nav-arrow">›</span>
</a>
