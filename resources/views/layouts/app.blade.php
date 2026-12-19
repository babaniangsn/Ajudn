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
<body>
@auth
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top" aria-label="Navigation de gestion">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <span class="brand-emblem"><i class="bi bi-people-fill"></i></span>
                <span>AJUDN<small class="d-block">Gestion de l’association</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif><i class="bi bi-grid-1x2-fill me-1"></i> Tableau de bord</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('membres.*') ? 'active' : '' }}" href="{{ route('membres.index') }}" @if(request()->routeIs('membres.*')) aria-current="page" @endif><i class="bi bi-person-vcard me-1"></i> Membres</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('cotisations.*') ? 'active' : '' }}" href="{{ route('cotisations.index') }}" @if(request()->routeIs('cotisations.*')) aria-current="page" @endif><i class="bi bi-cash-coin me-1"></i> Cotisations</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('backup.*') ? 'active' : '' }}" href="{{ route('backup.index') }}" @if(request()->routeIs('backup.*')) aria-current="page" @endif><i class="bi bi-database-fill-down me-1"></i> Sauvegardes</a></li>
                </ul>
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item"><a class="nav-link public-home-link" href="{{ route('home') }}"><i class="bi bi-house me-1"></i> Site public</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-person-circle fs-5"></i><span>{{ auth()->user()->name }}</span></a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button></form></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
@endauth
<main class="py-4 px-3 px-lg-4">
    <div class="container-fluid">
        @if (session('success'))<div class="alert alert-success alert-dismissible fade show shadow-sm" role="status"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>@endif
        @if (session('error'))<div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>@endif
        @if ($errors->any())<div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i>Veuillez corriger les erreurs suivantes :<ul class="mb-0 mt-1">@foreach ($errors->all() as $erreur)<li>{{ $erreur }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>@endif
        @yield('contenu')
    </div>
</main>
<footer class="app-footer text-center py-3"><span><strong>AJUDN</strong> · Application de gestion des cotisations · {{ now()->year }}</span></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>