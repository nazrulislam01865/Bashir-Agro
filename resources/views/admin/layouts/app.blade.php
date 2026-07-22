<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#103c2b">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | {{ $sharedBrandName }}</title>
    <x-favicon />
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body
    class="admin-body"
    data-admin-idle-timeout="{{ max(1, (int) config('admin.session_timeout_minutes', 30)) * 60 }}"
    data-admin-heartbeat-url="{{ route('admin.session.heartbeat') }}"
    data-admin-session-expired-url="{{ route('session.expired') }}"
    data-admin-user-id="{{ auth()->id() }}"
>
<div class="admin-shell">
    <aside class="admin-sidebar" data-sidebar>
        <div class="sidebar-glow sidebar-glow-one"></div>
        <div class="sidebar-glow sidebar-glow-two"></div>

        <div class="sidebar-head">
            <a class="admin-brand admin-brand-image" href="{{ route('admin.dashboard') }}" aria-label="{{ $sharedBrandName }} admin dashboard">
                <img src="{{ $sharedLogoUrl }}" alt="{{ $sharedLogoAlt }}">
            </a>
            <button class="sidebar-close" type="button" data-sidebar-close aria-label="Close navigation"><x-admin.icon name="close" :size="20" /></button>
        </div>

        <div class="sidebar-site-status">
            <span class="status-pulse"></span>
            <div><strong>Website is live</strong><small>Content changes publish instantly</small></div>
        </div>

        <div class="sidebar-scroll">
            <div class="nav-section">Overview</div>
            <nav class="admin-nav" aria-label="Overview navigation">
                <x-admin.nav-link route="admin.dashboard" patterns="admin.dashboard" icon="dashboard" label="Dashboard" description="Website overview" />
                <x-admin.nav-link route="admin.settings.edit" patterns="admin.settings.*" icon="settings" label="Site & Footer" description="Branding, SEO and footer" />
                <x-admin.nav-link route="admin.navigation-items.index" patterns="admin.navigation-items.*" icon="menu" label="Navigation Menu" description="Header and footer links" />
            </nav>

            <div class="nav-section">Homepage content</div>
            <nav class="admin-nav" aria-label="Homepage content navigation">
                <x-admin.nav-link route="admin.hero-slides.index" patterns="admin.hero-slides.*" icon="hero" label="Hero Slider" description="Banner and headline" />
                <x-admin.nav-link route="admin.statistics.index" patterns="admin.statistics.*" icon="stats" label="Statistics" description="Counter cards" />
                <x-admin.nav-link route="admin.about.edit" patterns="admin.about.*" icon="about" label="About Story" description="Story and key points" />
                <x-admin.nav-link route="admin.focus-areas.index" patterns="admin.focus-areas.*" icon="focus" label="Focus Areas" description="Farm activity cards" />
                <x-admin.nav-link route="admin.direction-cards.index" patterns="admin.direction-cards.*" icon="direction" label="Mission & Vision" description="Direction cards" />
                <x-admin.nav-link route="admin.owner-message.edit" patterns="admin.owner-message.*" icon="owner" label="Owner's Message" description="Portrait and message" />
                <x-admin.nav-link route="admin.gallery-items.index" patterns="admin.gallery-items.*" icon="gallery" label="Gallery" description="Farm photography" />
                <x-admin.nav-link route="admin.contact.edit" patterns="admin.contact.*" icon="contact" label="Contact" description="Details, images and map" />
                <x-admin.nav-link route="admin.cta.edit" patterns="admin.cta.*" icon="cta" label="Call to Action" description="Wholesale banner" />
            </nav>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sidebar-logout" type="submit" aria-label="Logout"><x-admin.icon name="logout" :size="18" /></button>
            </form>
        </div>
    </aside>

    <div class="sidebar-overlay" data-sidebar-overlay></div>

    <main class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Open navigation"><x-admin.icon name="menu" :size="23" /></button>
                <div class="topbar-title"><small>Content management</small><strong>@yield('title', 'Dashboard')</strong></div>
            </div>
            <div class="topbar-actions">
                <a class="site-link" href="{{ route('home') }}" target="_blank" rel="noopener"><x-admin.icon name="external" :size="17" /><span>View website</span></a>
                <div class="profile-menu-wrap">
                    <button class="profile-trigger" type="button" data-profile-trigger aria-expanded="false">
                        <span class="user-avatar small">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="profile-trigger-copy"><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></span>
                        <x-admin.icon name="chevron-down" :size="15" />
                    </button>
                    <div class="profile-menu" data-profile-menu>
                        <div class="profile-menu-head"><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></div></div>
                        <a href="{{ route('home') }}" target="_blank" rel="noopener"><x-admin.icon name="external" :size="17" /> Open public website</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><x-admin.icon name="logout" :size="17" /> Sign out</button></form>
                    </div>
                </div>
            </div>
        </header>

        <div class="admin-content">
            @if(session('success'))
                <div class="alert alert-success" data-alert><span class="alert-icon"><x-admin.icon name="check" :size="19" /></span><div><strong>Changes saved</strong><p>{{ session('success') }}</p></div><button type="button" data-alert-close aria-label="Dismiss message"><x-admin.icon name="close" :size="17" /></button></div>
            @endif
            @if(session('status'))
                <div class="alert alert-success" data-alert><span class="alert-icon"><x-admin.icon name="check" :size="19" /></span><div><strong>Signed in</strong><p>{{ session('status') }}</p></div><button type="button" data-alert-close aria-label="Dismiss message"><x-admin.icon name="close" :size="17" /></button></div>
            @endif
            @if($errors->any())
                <div class="alert alert-error" data-alert><span class="alert-icon"><x-admin.icon name="warning" :size="19" /></span><div><strong>Please review the form</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div><button type="button" data-alert-close aria-label="Dismiss message"><x-admin.icon name="close" :size="17" /></button></div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
