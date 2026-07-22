@props(['title','description'=>null])
<div class="page-header">
    <div class="page-heading">
        <div class="page-breadcrumb"><a href="{{ route('admin.dashboard') }}">Admin</a><span>/</span><span>{{ $title }}</span></div>
        <h1>{{ $title }}</h1>
        @if($description)<p>{{ $description }}</p>@endif
    </div>
    @isset($actions)<div class="page-actions">{{ $actions }}</div>@endisset
</div>
