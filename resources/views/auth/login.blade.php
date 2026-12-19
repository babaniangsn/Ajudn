<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#176b4b">
    <title>Connexion | AJUDN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-body d-flex justify-content-center align-items-center">
    <main class="login-card">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="login-icon" aria-label="Retour à l’accueil"><i class="bi bi-people-fill"></i></a>
            <span class="eyebrow d-block mt-3 text-uppercase" style="font-size:11px;letter-spacing:1.2px;color:#176b4b;font-weight:800">Ensemble pour Nianghène</span>
            <h1 class="fw-bold mt-2 mb-2">Bienvenue sur AJUDN</h1>
            <p class="text-secondary mb-0" style="font-size:14px;line-height:1.7">Espace de gestion de l’Association des Jeunes Unis pour le Développement de Nianghène.</p>
        </div>
        @if(session('success'))<div class="alert alert-success" role="status"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}</div>@endif
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="exemple@gmail.com" autocomplete="username" autofocus required></div>
                @error('email')<div class="text-danger small mt-1" role="alert">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span><input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Votre mot de passe" autocomplete="current-password" required></div>
                @error('password')<div class="text-danger small mt-1" role="alert">{{ $message }}</div>@enderror
            </div>
            <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}><label class="form-check-label small" for="remember">Se souvenir de moi</label></div>
            <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-2"></i>Se connecter</button>
        </form>
        <div class="text-center border-top mt-4 pt-3"><a class="login-back" href="{{ route('home') }}"><i class="bi bi-arrow-left me-1"></i>Retour au site AJUDN</a></div>
    </main>
</body>
</html>