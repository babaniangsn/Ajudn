<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#176b4b">
    <title>@yield('titre', 'Espace de gestion') — AJUDN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body @auth class="has-app-sidebar" @endauth>
@auth
    <div class="mobile-app-bar d-lg-none">
        <a href="{{ route('dashboard') }}" class="mobile-app-brand"><img class="mobile-brand-logo" src="{{ asset('images/ajudn-logo.png') }}" alt=""> AJUDN</a>
        <button class="btn sidebar-toggle" id="sidebarToggle" type="button" aria-controls="appSidebar" aria-expanded="false" aria-label="Ouvrir le menu"><i class="bi bi-list fs-3"></i></button>
    </div>
    <button class="sidebar-backdrop" id="sidebarBackdrop" type="button" aria-label="Fermer le menu"></button>
    <aside class="app-sidebar" id="appSidebar" aria-label="Navigation de gestion" style="width: 240px;">
        <a class="sidebar-brand" href="{{ route('dashboard') }}">
            <img class="sidebar-brand-logo" src="{{ asset('images/ajudn-logo.png') }}" alt="">
            <span><strong>AJUDN</strong><small>Gestion de l’association</small></span>
        </a>
        <div class="sidebar-section-label">GESTION</div>
        <nav class="sidebar-nav">
            <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif><i class="bi bi-grid-1x2-fill"></i><span>Tableau de bord</span></a>
            <a class="sidebar-link {{ request()->routeIs('membres.*') ? 'active' : '' }}" href="{{ route('membres.index') }}" @if(request()->routeIs('membres.*')) aria-current="page" @endif><i class="bi bi-person-vcard-fill"></i><span>Membres</span></a>
            <a class="sidebar-link {{ request()->routeIs('activites.*') ? 'active' : '' }}" href="{{ route('activites.index') }}" @if(request()->routeIs('activites.*')) aria-current="page" @endif><i class="bi bi-stars"></i><span>Activités</span></a>
            <a class="sidebar-link {{ request()->routeIs('reunions.*') ? 'active' : '' }}" href="{{ route('reunions.index') }}" @if(request()->routeIs('reunions.*')) aria-current="page" @endif><i class="bi bi-calendar2-week-fill"></i><span>Réunions</span></a>
            <a class="sidebar-link {{ request()->routeIs('cotisations.*') ? 'active' : '' }}" href="{{ route('cotisations.index') }}" @if(request()->routeIs('cotisations.*')) aria-current="page" @endif><i class="bi bi-cash-coin"></i><span>Cotisations</span></a>
            <a class="sidebar-link {{ request()->routeIs('depenses.*') ? 'active' : '' }}" href="{{ route('depenses.index') }}" @if(request()->routeIs('depenses.*')) aria-current="page" @endif><i class="bi bi-receipt-cutoff"></i><span>Dépenses</span></a>
            <a class="sidebar-link {{ request()->routeIs('backup.*') ? 'active' : '' }}" href="{{ route('backup.index') }}" @if(request()->routeIs('backup.*')) aria-current="page" @endif><i class="bi bi-database-fill-down"></i><span>Sauvegardes</span></a>
        </nav>
        <div class="sidebar-bottom">
            <a class="sidebar-link" href="{{ route('home') }}"><i class="bi bi-house"></i><span>Site public</span><i class="bi bi-arrow-up-right ms-auto sidebar-external"></i></a>
            <div class="sidebar-user"><span class="sidebar-user-icon">
                <img src="{{asset('images/ajudn-logo.png')}}" alt="Logo AJUDN" style="width: 30px; border-radius: 50%;">
                </span><span class="sidebar-user-name">{{ auth()->user()->name }}</span></div>
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="sidebar-link sidebar-logout w-100 border-0"><i class="bi bi-box-arrow-right"></i><span>Déconnexion</span></button></form>
        </div>
    </aside>
@endauth
<main class="app-main py-4 px-3 px-lg-4">
    <div class="container-fluid">
        @if (session('success'))<div class="alert alert-success alert-dismissible fade show shadow-sm" role="status"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>@endif
        @if (session('error'))<div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>@endif
        @if ($errors->any())<div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i>Veuillez corriger les erreurs suivantes :<ul class="mb-0 mt-1">@foreach ($errors->all() as $erreur)<li>{{ $erreur }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>@endif
        @yield('contenu')
    </div>
</main>
<footer class="app-footer text-center py-3"><span><strong>AJUDN</strong> · Application de gestion · {{ now()->year }}</span></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@auth
<script>
    (() => {
        const sidebar = document.getElementById('appSidebar');
        const toggle = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (!sidebar || !toggle || !backdrop) return;

        const setOpen = (open) => {
            sidebar.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-visible', open);
            toggle.setAttribute('aria-expanded', String(open));
            document.body.classList.toggle('sidebar-open', open);
        };

        toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-open')));
        backdrop.addEventListener('click', () => setOpen(false));
        sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setOpen(false);
        });
    })();
</script>
@endauth

@stack('scripts')

</body>
</html>
