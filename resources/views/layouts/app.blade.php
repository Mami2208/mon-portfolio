<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Portfolio') }}</title>

    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body>

<header class="nav">
    <div class="container-pro nav-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-dot"></span>
            <span class="brand-name">Mame Penda</span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('home') }}">{{ __('portfolio.nav_home') }}</a>
            <a href="{{ route('about') }}">{{ __('portfolio.nav_about') }}</a>
            <a href="{{ route('projects') }}">{{ __('portfolio.nav_projects') }}</a>
            <a href="{{ route('contact') }}">{{ __('portfolio.nav_contact') }}</a>
            <div style="margin-left: 20px; display: inline-flex; gap: 10px; align-items: center;">
    @auth
        {{-- Si je suis connecté --}}
        <a href="{{ route('admin.projects.index') }}" 
           style="background: #e0f2fe; color: #0284c7; padding: 8px 16px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.9rem;">
            Tableau de bord
        </a>
        
        {{-- Bouton Déconnexion --}}
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" style="background: none; border: none; cursor: pointer; color: #64748b; font-weight: 600;">
                Déconnexion
            </button>
        </form>
    @else
        {{-- Si je suis visiteur --}}
        <a href="{{ route('login') }}" 
           style="color: var(--ink); text-decoration: none; font-weight: 600; margin-right: 10px;">
            Connexion
        </a>
        
        
    @endauth
</div>
        </nav>

        <div class="lang-switch">
            <a class="lang-btn" href="{{ route('lang.switch', 'fr') }}">FR</a>
            <a class="lang-btn" href="{{ route('lang.switch', 'en') }}">EN</a>
        </div>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="container-pro">
        © {{ date('Y') }} Mame Penda Diaw — Portfolio
    </div>
</footer>

</body>
</html>
