<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#176b4b">
    <meta name="description" content="Connexion à l’espace de gestion de l’AJUDN.">
    <title>Connexion — AJUDN</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/logo.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-body d-flex justify-content-center align-items-center">
    <main class="login-card" aria-labelledby="login-title">
        <header class="login-brand">
            <a href="{{ route('home') }}" class="login-brand-link" aria-label="Retour au site AJUDN">
                <img src="{{ asset('images/ajudn-logo.png') }}" alt="Logo AJUDN" class="login-logo">
                <span class="login-brand-copy"><strong>AJUDN</strong><small>Ensemble pour Nianghène</small></span>
            </a>
            <span class="login-secure"><i class="bi bi-shield-lock-fill"></i> Espace privé</span>
        </header>

        <div class="login-intro text-center">
            <h1 id="login-title">Connexion</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success login-alert" role="status"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger login-alert" role="alert"><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="login-form">
            @csrf
            <div class="mb-3 login-field">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nom@exemple.com" autocomplete="username" aria-describedby="email-error" required>
                </div>
                @error('email') <div id="email-error" class="text-danger small mt-1" role="alert">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3 login-field">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Saisissez votre mot de passe" autocomplete="current-password" aria-describedby="password-error" required>
                    <button class="input-group-text login-password-toggle" type="button" id="togglePassword" aria-label="Afficher le mot de passe" aria-pressed="false"><i class="bi bi-eye"></i></button>
                </div>
                @error('password') <div id="password-error" class="text-danger small mt-1" role="alert">{{ $message }}</div> @enderror
            </div>

            <div class="login-options">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Se souvenir de moi</label>
                </div>
                <span><i class="bi bi-lock me-1"></i>Connexion sécurisée</span>
            </div>

            <button type="submit" class="btn login-submit w-100"><span>Se connecter</span><i class="bi bi-arrow-right"></i></button>
        </form>
        <footer class="login-footer">
            <a class="login-back" href="{{ route('home') }}"><i class="bi bi-arrow-left me-1"></i>Retour au site AJUDN</a>
            <span>Association des Jeunes Unis pour le Développement de Nianghène</span>
        </footer>
    </main>
    <script>
        const passwordField = document.getElementById('password');
        const passwordToggle = document.getElementById('togglePassword');

        passwordToggle?.addEventListener('click', () => {
            const visible = passwordField.type === 'password';
            passwordField.type = visible ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', String(visible));
            passwordToggle.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            passwordToggle.innerHTML = `<i class="bi ${visible ? 'bi-eye-slash' : 'bi-eye'}"></i>`;
        });
    </script>
</body>
</html>
