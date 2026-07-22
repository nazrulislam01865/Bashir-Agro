@extends('admin.layouts.app')
@section('title','Dashboard')
@section('content')
<x-admin.page-header title="Dashboard" description="Manage the live Bashir Agro website section by section." />

<section class="welcome-banner">
    <div class="welcome-copy">
        <span class="welcome-badge"><span></span> Website control center</span>
        <h2>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}.</h2>
        <p>Your public website is live. Choose a section below to keep the content accurate and up to date.</p>
        <div class="welcome-actions"><a class="button primary" href="{{ route('admin.hero-slides.index') }}"><x-admin.icon name="edit" :size="17" /> Update homepage</a><a class="button glass" href="{{ route('home') }}" target="_blank" rel="noopener"><x-admin.icon name="external" :size="17" /> Preview website</a></div>
    </div>
    <div class="welcome-illustration" aria-hidden="true"><span class="illustration-sun"></span><span class="illustration-hill hill-one"></span><span class="illustration-hill hill-two"></span><span class="illustration-leaf leaf-one"><x-admin.icon name="leaf" :size="38" /></span><span class="illustration-leaf leaf-two"><x-admin.icon name="leaf" :size="29" /></span></div>
</section>

@php($metricIcons = ['hero', 'stats', 'focus', 'gallery'])
<div class="metric-grid">
    @foreach($counts as $label => $count)<article class="metric"><span class="metric-icon"><x-admin.icon :name="$metricIcons[$loop->index % count($metricIcons)]" :size="22" /></span><div><strong>{{ $count }}</strong><span>{{ $label }}</span></div><small>Managed items</small></article>@endforeach
</div>

<div class="panel dashboard-section-panel">
    <x-admin.panel-header title="Website controls" description="Each area maps directly to the public website." icon="dashboard"><x-slot:actions><span class="section-count">10 sections</span></x-slot:actions></x-admin.panel-header>
    <div class="dashboard-links">
        <a class="dashboard-link" href="{{ route('admin.settings.edit') }}"><span class="dashboard-link-icon"><x-admin.icon name="image" :size="22" /></span><span class="dashboard-link-copy"><strong>Logo & Settings</strong><small>Logo, metadata and shared content</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.navigation-items.index') }}"><span class="dashboard-link-icon"><x-admin.icon name="menu" :size="22" /></span><span class="dashboard-link-copy"><strong>Navigation Menu</strong><small>{{ $navigationCount }} managed header and footer links</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.hero-slides.index') }}"><span class="dashboard-link-icon"><x-admin.icon name="hero" :size="22" /></span><span class="dashboard-link-copy"><strong>Hero Slider</strong><small>Banner images and headline content</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.statistics.index') }}"><span class="dashboard-link-icon"><x-admin.icon name="stats" :size="22" /></span><span class="dashboard-link-copy"><strong>Statistics</strong><small>Homepage counter cards and images</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.about.edit') }}"><span class="dashboard-link-icon"><x-admin.icon name="about" :size="22" /></span><span class="dashboard-link-copy"><strong>About Story</strong><small>Farm story, image and key points</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.focus-areas.index') }}"><span class="dashboard-link-icon"><x-admin.icon name="focus" :size="22" /></span><span class="dashboard-link-copy"><strong>Focus Areas</strong><small>Vegetable, fish, cattle and feed cards</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.direction-cards.index') }}"><span class="dashboard-link-icon"><x-admin.icon name="direction" :size="22" /></span><span class="dashboard-link-copy"><strong>Mission & Vision</strong><small>Mission, vision and values cards</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.owner-message.edit') }}"><span class="dashboard-link-icon"><x-admin.icon name="owner" :size="22" /></span><span class="dashboard-link-copy"><strong>Owner's Message</strong><small>Portrait, quote and identity</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.gallery-items.index') }}"><span class="dashboard-link-icon"><x-admin.icon name="gallery" :size="22" /></span><span class="dashboard-link-copy"><strong>Gallery</strong><small>Farm photography</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.contact.edit') }}"><span class="dashboard-link-icon"><x-admin.icon name="contact" :size="22" /></span><span class="dashboard-link-copy"><strong>Contact</strong><small>Details, uploaded images and map</small></span><span class="dashboard-link-arrow">→</span></a>
        <a class="dashboard-link" href="{{ route('admin.cta.edit') }}"><span class="dashboard-link-icon"><x-admin.icon name="cta" :size="22" /></span><span class="dashboard-link-copy"><strong>Call to Action</strong><small>Wholesale and supply banner</small></span><span class="dashboard-link-arrow">→</span></a>
    </div>
</div>
@endsection
