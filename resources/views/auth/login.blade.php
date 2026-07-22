<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#103c2b">
    <meta name="robots" content="noindex,nofollow">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
    <title>Admin Login | {{ $sharedBrandName }}</title>
    <x-favicon />
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="login-body" data-login-page>
<div class="login-page">
    <section class="login-visual">
        <div class="login-visual-overlay"></div>
        <div class="login-decor login-decor-one"></div>
        <div class="login-decor login-decor-two"></div>
        <a class="login-public-link" href="{{ route('home') }}"><span>←</span> Back to website</a>
        <div class="login-visual-content">
            <div class="login-visual-brand logo-only"><img src="{{ $sharedLogoUrl }}" alt="{{ $sharedLogoAlt }}"></div>
            <div class="login-kicker"><span></span> Secure content workspace</div>
            <h1>Keep your farm story fresh and connected.</h1>
            <p>Update every public website section from one focused, easy-to-use control center.</p>
            <div class="login-benefits">
                <div><span><x-admin.icon name="check" :size="17" /></span><strong>Section-wise control</strong><small>Manage only the content used on the website.</small></div>
                <div><span><x-admin.icon name="image" :size="17" /></span><strong>Simple media updates</strong><small>Preview images before publishing them.</small></div>
                <div><span><x-admin.icon name="direction" :size="17" /></span><strong>Instant publishing</strong><small>Saved updates appear on the live site immediately.</small></div>
            </div>
        </div>
        <div class="login-visual-footer"><span>Fresh food. Local roots.</span><span>© {{ date('Y') }} {{ $sharedBrandName }}</span></div>
    </section>

    <section class="login-card-wrap">
        <form class="login-card" method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="login-card-heading">
                <span class="login-welcome-icon"><x-admin.icon name="lock" :size="23" /></span>
                <div class="eyebrow">Admin access</div>
                <h2>Welcome back</h2>
                <p>Enter your administrator credentials to continue.</p>
            </div>

            @php
                $displayLoginError = $loginError ?? session('error') ?? ($errors->any() ? $errors->first() : null);
            @endphp
            @if($displayLoginError)
                <div class="login-error" role="alert"><x-admin.icon name="warning" :size="18" /><span>{{ $displayLoginError }}</span></div>
            @elseif(session('status'))
                <div class="login-status" role="status"><x-admin.icon name="check" :size="18" /><span>{{ session('status') }}</span></div>
            @endif

            <div class="login-field {{ $errors->has('login') ? 'has-error' : '' }}">
                <label for="login">Username or email</label>
                <div class="login-input-wrap"><x-admin.icon name="user" :size="19" /><input id="login" name="login" type="text" value="{{ old('login') }}" placeholder="Enter username or email" autocomplete="username" maxlength="255" required autofocus></div>
            </div>

            <div class="login-field {{ $errors->has('password') ? 'has-error' : '' }}">
                <div class="login-label-row"><label for="password">Password</label></div>
                <div class="login-input-wrap"><x-admin.icon name="lock" :size="19" /><input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required data-password-input><button class="password-toggle" type="button" data-password-toggle aria-label="Show password"><x-admin.icon name="eye" :size="19" /><span>Show</span></button></div>
                <span class="caps-lock-hint" data-caps-lock><x-admin.icon name="warning" :size="14" /> Caps Lock is on</span>
            </div>

            <label class="remember"><input type="checkbox" name="remember" value="1"><span class="check-box"><x-admin.icon name="check" :size="14" /></span><span>Keep me signed in on this device</span></label>
            <button class="button primary login-submit" type="submit"><span>Sign in to dashboard</span><x-admin.icon name="cta" :size="18" /></button>
            <div class="login-security-note"><x-admin.icon name="lock" :size="14" /><span>This is a protected administrator area.</span></div>
        </form>
    </section>
</div>
</body>
</html>
