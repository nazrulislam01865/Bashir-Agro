<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['meta_title'] ?? 'Bashir Agro | Fresh Food, Local Roots' }}</title>
    <meta name="description" content="{{ $settings['meta_description'] ?? '' }}">
    <x-favicon />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/site.css', 'resources/js/site.js'])
</head>
<body>
<header id="header">
    <div class="container nav">
        <a class="brand brand-image" href="#home" aria-label="{{ $settings['brand_name'] ?? 'Bashir Agro' }} home">
            <img class="brand-logo" src="{{ $sharedLogoUrl }}" alt="{{ $sharedLogoAlt }}">
        </a>
        <nav class="nav-links" id="navLinks">
            @foreach($navigationItems as $menuItem)
                <a href="{{ $menuItem->url }}">{{ $menuItem->label }}</a>
            @endforeach
        </nav>
        <button class="menu-btn" id="menuBtn" aria-label="Open menu">☰</button>
    </div>
</header>

<main>
<section class="hero" id="home">
    <div class="hero-slider" aria-hidden="true">
        @foreach($heroSlides as $slide)
            <div class="hero-slide {{ $loop->first ? 'active' : '' }}" style="background-image:url('{{ $slide->image_url }}')"></div>
        @endforeach
    </div>
    <div class="float-decor"></div>
    <div class="container hero-content reveal visible">
        <div class="eyebrow" style="color:#c6ef9d">{{ $heroSection?->eyebrow }}</div>
        <h1>{{ $heroSection?->title }}</h1>
        <p>{{ $heroSection?->description }}</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="#focus">{{ $settings['hero_primary_button'] ?? 'Explore Our Farm' }} <span>→</span></a>
            <a class="btn btn-ghost" href="#contact">{{ $settings['hero_secondary_button'] ?? 'Talk to Us' }}</a>
        </div>
    </div>
    @if($heroSlides->count() > 1)
        <button class="slider-arrow slider-prev" aria-label="Previous banner image">←</button>
        <button class="slider-arrow slider-next" aria-label="Next banner image">→</button>
    @endif
</section>

@if($statistics->isNotEmpty())
<div class="container stats-wrap reveal">
    <div class="stats">
        @foreach($statistics as $stat)
            <div class="stat">
                <div class="stat-icon"><img src="{{ $stat->image_url }}" alt="" loading="lazy"></div>
                <strong data-count="{{ $stat->value }}" data-suffix="{{ $stat->suffix }}">0</strong>
                <span>{{ $stat->label }}</span>
            </div>
        @endforeach
    </div>
</div>
@endif

@if($about)
<section class="section" id="about">
    <div class="container story-grid">
        <div class="story-visual reveal"><img src="{{ $about->image_url }}" alt="{{ $about->image_alt }}">
            <div class="story-badge"><strong>{{ $about->badge_title }}</strong><span>{{ $about->badge_text }}</span></div>
        </div>
        <div class="reveal">
            <div class="eyebrow">{{ $about->eyebrow }}</div>
            <h2 class="section-title">{{ $about->title }}</h2>
            <p class="section-copy">{{ $about->description_primary }}</p>
            @if($about->description_secondary)<p class="section-copy">{{ $about->description_secondary }}</p>@endif
            <div class="checks">
                @foreach($aboutPoints as $point)
                    <div class="check"><i>✓</i><span>{{ $point->text }}</span></div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

<section class="section focus" id="focus">
    <div class="container">
        <div class="eyebrow reveal">{{ $settings['focus_eyebrow'] ?? 'What we do' }}</div>
        <h2 class="section-title reveal">{{ $settings['focus_title'] ?? 'Four areas. One connected farm.' }}</h2>
        <p class="section-copy reveal">{{ $settings['focus_description'] ?? '' }}</p>
        <div class="cards">
            @foreach($focusAreas as $area)
                <article class="card reveal"><img src="{{ $area->image_url }}" alt="{{ $area->image_alt }}" loading="lazy"><div class="card-body"><h3>{{ $area->title }}</h3><p>{{ $area->description }}</p><span class="card-tag">{{ $area->tagline }} →</span></div></article>
            @endforeach
        </div>
    </div>
</section>

<section class="section mv" id="mission">
    <div class="container">
        <div class="eyebrow reveal" style="color:#bfe88f">{{ $settings['direction_eyebrow'] ?? 'Direction' }}</div>
        <h2 class="section-title reveal">{{ $settings['direction_title'] ?? 'From a local need to a bigger promise.' }}</h2>
        <div class="mv-grid">
            @foreach($directionCards as $card)
                <article class="mv-card reveal"><div class="mv-icon"><img src="{{ $card->image_url }}" alt="" loading="lazy"></div><div class="num">{{ $card->number }}</div><h3>{{ $card->title }}</h3><p>{{ $card->description }}</p></article>
            @endforeach
        </div>
    </div>
</section>

@if($ownerMessage)
<section class="section" id="message">
    <div class="container owner-grid">
        <div class="owner-photo reveal"><img src="{{ $ownerMessage->image_url }}" alt="{{ $ownerMessage->image_alt }}" loading="lazy"></div>
        <div class="owner-message reveal">
            <div class="eyebrow">{{ $ownerMessage->eyebrow }}</div>
            <h2 class="section-title">{{ $ownerMessage->title }}</h2>
            <p class="quote">“{{ $ownerMessage->quote }}”</p>
            <p class="section-copy">{{ $ownerMessage->description }}</p>
            <p class="signature">{{ $ownerMessage->owner_name }} <span>{{ $ownerMessage->owner_designation }}</span></p>
        </div>
    </div>
</section>
@endif

<section class="section gallery" id="gallery">
    <div class="container">
        <div class="eyebrow reveal">{{ $settings['gallery_eyebrow'] ?? 'Farm gallery' }}</div>
        <h2 class="section-title reveal">{{ $settings['gallery_title'] ?? 'A look at our everyday work.' }}</h2>
        <p class="section-copy reveal">{{ $settings['gallery_description'] ?? '' }}</p>
        <div class="gallery-grid">
            @foreach($galleryItems as $image)
                <div class="gitem reveal"><img src="{{ $image->image_url }}" alt="{{ $image->image_alt }}" loading="lazy"></div>
            @endforeach
        </div>
    </div>
</section>

@if($contact)
<section class="section" id="contact">
    <div class="container contact-grid">
        <div class="contact-card reveal">
            <div class="eyebrow" style="color:#c7ec9a">{{ $contact->eyebrow }}</div>
            <h2 class="section-title">{{ $contact->title }}</h2>
            <p style="color:#d9e9df">{{ $contact->description }}</p>
            <div class="contact-list">
                <div class="contact-item"><div class="contact-icon"><img src="{{ $contact->address_icon_url }}" alt=""></div><div><strong>Farm Address</strong><br>{{ $contact->address }}</div></div>
                <div class="contact-item"><div class="contact-icon"><img src="{{ $contact->phone_icon_url }}" alt=""></div><div><strong>Phone</strong><br>@if($contact->phone_primary)<a href="tel:{{ preg_replace('/\s+/', '', $contact->phone_primary) }}">{{ $contact->phone_primary }}</a>@endif @if($contact->phone_secondary)<br><a href="tel:{{ preg_replace('/\s+/', '', $contact->phone_secondary) }}">{{ $contact->phone_secondary }}</a>@endif</div></div>
                <div class="contact-item"><div class="contact-icon"><img src="{{ $contact->email_icon_url }}" alt=""></div><div><strong>Email</strong><br><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></div></div>
                <div class="contact-item"><div class="contact-icon"><img src="{{ $contact->hours_icon_url }}" alt=""></div><div><strong>Hours</strong><br>{{ $contact->business_hours }}</div></div>
            </div>
            @if($contact->note)<p class="note">{{ $contact->note }}</p>@endif
        </div>
        <div class="map-frame reveal">
            <iframe class="map" title="Bashir Agro location map" loading="lazy" allowfullscreen src="{{ $contact->map_display_url }}" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>
@endif

@if($cta)
<section class="cta">
    <div class="container">
        <div class="cta-box reveal">
            <div><div class="eyebrow" style="color:#c7ec9a">{{ $cta->eyebrow }}</div><h2>{{ $cta->title }}</h2><p style="margin:0;color:#dcebe1">{{ $cta->description }}</p></div>
            <a class="btn btn-primary" href="{{ $cta->button_url }}">{{ $cta->button_label }} →</a>
        </div>
    </div>
</section>
@endif
</main>

<footer>
    <div class="container">
        <div class="footer-grid">
            <div><a class="brand brand-image footer-brand" href="#home" aria-label="{{ $settings['brand_name'] ?? 'Bashir Agro' }} home"><img class="brand-logo" src="{{ $sharedLogoUrl }}" alt="{{ $sharedLogoAlt }}"></a><p style="max-width:450px">{{ $settings['footer_summary'] ?? '' }}</p></div>
            <div><div class="footer-title">Quick links</div><div class="footer-links">@foreach($navigationItems as $menuItem)<a href="{{ $menuItem->url }}">{{ $menuItem->label }}</a>@endforeach</div></div>
            <div><div class="footer-title">Contact</div><div class="footer-links"><a href="tel:{{ preg_replace('/\s+/', '', $contact?->phone_primary ?? '') }}">{{ $contact?->phone_primary }}</a><a href="mailto:{{ $contact?->email }}">{{ $contact?->email }}</a><span>{{ $contact?->address }}</span></div></div>
        </div>
        <div class="footer-bottom" aria-label="Copyright and development credit">
            <p class="footer-legal-line">© <span id="year"></span> {{ $settings['copyright_text'] ?? (($settings['brand_name'] ?? 'Bashir Agro').'. All rights reserved.') }} Website designed and developed by <a class="footer-credit-link" href="https://itqanconsulting.com/" target="_blank" rel="noopener noreferrer">ITQAN Consulting</a>.</p>
        </div>
    </div>
</footer>

<button class="back-to-top" id="backToTop" type="button" aria-label="Back to top" title="Back to top">
    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path d="M12 19V5M6.5 10.5 12 5l5.5 5.5" />
    </svg>
</button>

<div class="lightbox" id="lightbox"><button aria-label="Close image">×</button><img src="" alt="Expanded gallery view"></div>
</body>
</html>
