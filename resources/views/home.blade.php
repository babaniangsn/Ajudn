<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#104d38">
    <meta name="description" content="Découvrez AJUDN, l’association des jeunes engagés pour la solidarité, les initiatives locales et le développement de Nianghène.">
    <title>AJUDN — Ensemble pour Nianghène</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --green: #176b4b;
            --green-dark: #104d38;
            --green-deep: #0b2e21;
            --green-soft: #eaf3e8;
            --lime: #c9e8a7;
            --ink: #18352a;
            --muted: #68776d;
            --line: #e3eae1;
            --paper: #f7f9f5;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 92px; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: "DM Sans", sans-serif; }
        a { color: inherit; text-decoration: none; }
        button, a { -webkit-tap-highlight-color: transparent; }
        a:focus-visible, button:focus-visible { outline: 3px solid #d2a34e; outline-offset: 3px; }
        .container { width: min(1160px, calc(100% - 48px)); margin: 0 auto; }

        .topbar { background: #09271c; color: #d7e4d9; font-size: 12px; }
        .topbar-inner { min-height: 36px; display: flex; align-items: center; justify-content: space-between; gap: 18px; }
        .topbar span { display: inline-flex; align-items: center; gap: 8px; }
        .topbar i { color: var(--lime); }
        .site-header { position: sticky; top: 0; z-index: 20; background: rgba(255,255,255,.96); border-bottom: 1px solid var(--line); backdrop-filter: blur(14px); }
        .nav { min-height: 78px; display: flex; align-items: center; justify-content: space-between; gap: 28px; position: relative; }
        .brand { display: inline-flex; align-items: center; gap: 11px; flex: 0 0 auto; }
        .brand img { width: 48px; height: 48px; object-fit: contain; }
        .brand-name { font: 800 20px/1.1 Manrope, sans-serif; letter-spacing: -.6px; }
        .brand-name small { display: block; margin-top: 4px; color: var(--muted); font: 600 10px/1.2 "DM Sans", sans-serif; letter-spacing: .25px; }
        .links { display: flex; align-items: center; justify-content: flex-end; gap: clamp(15px, 2.3vw, 29px); color: #485b51; font-size: 12px; font-weight: 800; letter-spacing: .055em; text-transform: uppercase; }
        .links > a:not(.nav-cta) { padding: 10px 0; border-bottom: 2px solid transparent; }
        .links > a:not(.nav-cta):hover { color: var(--green); border-color: var(--green); }
        .nav-cta, .button { min-height: 46px; display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 12px 19px; border: 1px solid transparent; border-radius: 8px; background: var(--green); color: #fff; font-size: 13px; font-weight: 750; transition: background .18s ease, transform .18s ease, border-color .18s ease; }
        .nav-cta:hover, .button:hover { background: var(--green-dark); transform: translateY(-1px); }
        .menu-toggle { display: none; width: 44px; height: 44px; border: 1px solid var(--line); border-radius: 9px; background: #fff; color: var(--ink); font-size: 23px; }

        .hero { position: relative; overflow: hidden; padding: 86px 0 74px; background: radial-gradient(ellipse at 80% 15%, rgba(201,232,167,.16), transparent 34%), linear-gradient(120deg, #0b2e21, #104d38 60%, #176b4b); color: #fff; }
        .hero::after { content: ""; position: absolute; width: 520px; height: 520px; right: -205px; bottom: -350px; border: 1px solid rgba(255,255,255,.12); border-radius: 50%; box-shadow: 0 0 0 48px rgba(255,255,255,.025), 0 0 0 96px rgba(255,255,255,.02); pointer-events: none; }
        .hero-grid { position: relative; z-index: 1; display: grid; grid-template-columns: 1.12fr .88fr; align-items: center; gap: clamp(40px, 7vw, 92px); }
        .eyebrow { display: inline-flex; align-items: center; gap: 9px; color: var(--green); font-size: 11px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
        .hero .eyebrow { color: var(--lime); }
        .eyebrow-dot { width: 8px; height: 8px; display: inline-block; border-radius: 50%; background: var(--lime); box-shadow: 0 0 0 5px rgba(201,232,167,.12); }
        .hero h1 { max-width: 700px; margin: 20px 0 17px; font: 800 clamp(42px, 5.4vw, 68px)/1.06 Manrope, sans-serif; letter-spacing: -.055em; }
        .hero h1 span { color: var(--lime); }
        .hero-copy { max-width: 610px; margin: 0; color: #d8e6db; font-size: 16px; line-height: 1.8; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 27px; }
        .hero-actions .button-light { background: var(--lime); color: var(--green-deep); }
        .hero-actions .button-light:hover { background: #d8efbd; }
        .hero-actions .button-outline { border-color: rgba(255,255,255,.43); background: transparent; color: #fff; }
        .hero-actions .button-outline:hover { background: rgba(255,255,255,.1); border-color: #fff; }
        .hero-slider { position: relative; min-height: 492px; overflow: hidden; border: 1px solid rgba(255,255,255,.27); border-radius: 24px; background: #163c2c; box-shadow: 0 28px 70px rgba(2,21,14,.3); isolation: isolate; }
        .hero-slide { position: absolute; inset: 0; opacity: 0; pointer-events: none; transform: scale(1.035); transition: opacity .75s ease, transform 6s ease; }
        .hero-slide.is-active { opacity: 1; pointer-events: auto; transform: scale(1); }
        .hero-slide img { display: block; width: 100%; height: 100%; object-fit: cover; }
        .hero-slide::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(5,28,19,.06) 8%, rgba(5,28,19,.06) 31%, rgba(5,28,19,.88) 100%); }
        .hero-slide-copy { position: absolute; z-index: 1; right: 26px; bottom: 82px; left: 26px; color: #fff; }
        .hero-slide-label { display: inline-flex; align-items: center; gap: 7px; padding: 7px 10px; border: 1px solid rgba(255,255,255,.32); border-radius: 999px; color: #f2f7ef; background: rgba(11,46,33,.38); font-size: 9px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; backdrop-filter: blur(8px); }
        .hero-slide-label i { color: var(--lime); }
        .hero-slide-copy h2 { max-width: 350px; margin: 15px 0 7px; color: #fff; font: 800 clamp(24px, 3vw, 34px)/1.12 Manrope, sans-serif; letter-spacing: -.04em; }
        .hero-slide-copy p { max-width: 350px; margin: 0; color: #e1ebe2; font-size: 12px; line-height: 1.65; }
        .hero-slider-controls { position: absolute; z-index: 2; right: 18px; bottom: 17px; left: 18px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .hero-slider-dots, .hero-slider-tools { display: flex; align-items: center; gap: 7px; }
        .hero-slider-dot, .hero-slider-tool { display: grid; width: 35px; height: 35px; padding: 0; place-items: center; border: 1px solid rgba(255,255,255,.35); border-radius: 50%; color: #fff; background: rgba(9,39,28,.42); cursor: pointer; backdrop-filter: blur(8px); transition: background .18s ease, transform .18s ease, border-color .18s ease; }
        .hero-slider-dot { width: 9px; height: 9px; border: 0; background: rgba(255,255,255,.58); }
        .hero-slider-dot[aria-current="true"] { width: 25px; border-radius: 999px; background: var(--lime); }
        .hero-slider-tool:hover, .hero-slider-dot:hover { border-color: #fff; background-color: rgba(255,255,255,.25); transform: scale(1.06); }
        .hero-slide-number { margin-right: 4px; color: #e4eee5; font: 700 10px Manrope, sans-serif; letter-spacing: .08em; }
        .hero-photo-note { margin: 10px 0 0; color: #bfcebf; font-size: 9px; text-align: right; }

        .gallery-section { padding-top: 72px; }
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .gallery-card { overflow: hidden; border: 1px solid var(--line); border-radius: 17px; background: #fff; box-shadow: 0 10px 25px rgba(23,53,36,.045); transition: transform .25s ease, box-shadow .25s ease; }
        .gallery-card:hover { transform: translateY(-5px); box-shadow: 0 17px 35px rgba(23,53,36,.11); }
        .gallery-photo { position: relative; height: 235px; overflow: hidden; background: #d9e6d9; }
        .gallery-photo img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
        .gallery-card:hover .gallery-photo img { transform: scale(1.045); }
        .gallery-photo::after { content: ""; position: absolute; inset: 45% 0 0; background: linear-gradient(transparent, rgba(8,35,25,.53)); pointer-events: none; }
        .gallery-tag { position: absolute; z-index: 1; top: 13px; left: 13px; padding: 7px 10px; border: 1px solid rgba(255,255,255,.5); border-radius: 999px; color: #fff; background: rgba(8,35,25,.55); font-size: 9px; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; backdrop-filter: blur(8px); }
        .gallery-card-body { padding: 17px 18px 18px; }
        .gallery-card-body h3 { margin: 0 0 6px; color: var(--ink); font: 750 15px Manrope, sans-serif; }
        .gallery-card-body p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.65; }
        .gallery-credit { display: block; margin-top: 11px; color: #89958c; font-size: 9px; }
        .gallery-credit a { color: #64786b; text-decoration: underline; text-underline-offset: 2px; }

        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .65s ease, transform .65s cubic-bezier(.2,.65,.25,1); }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }
        .priority-card, .value-card, .step { transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease; }
        .priority-card:hover, .value-card:hover, .step:hover { transform: translateY(-4px); border-color: #cbdcc8; box-shadow: 0 14px 30px rgba(23,53,36,.09); }

        .trust-strip { background: #fff; border-bottom: 1px solid var(--line); }
        .trust-grid { display: grid; grid-template-columns: repeat(3, 1fr); }
        .trust-item { min-height: 78px; display: flex; align-items: center; justify-content: center; gap: 12px; padding: 15px; border-right: 1px solid var(--line); }
        .trust-item:last-child { border-right: 0; }
        .trust-icon { width: 38px; height: 38px; display: grid; place-items: center; flex: 0 0 auto; border-radius: 11px; background: var(--green-soft); color: var(--green); font-size: 17px; }
        .trust-item strong { display: block; font: 750 12px Manrope, sans-serif; }
        .trust-item span { display: block; margin-top: 3px; color: var(--muted); font-size: 11px; }

        .section { padding: 84px 0; }
        .section-white { background: #fff; }
        .section-head { max-width: 720px; margin: 0 auto 42px; text-align: center; }
        .section-head .eyebrow { justify-content: center; }
        .section-head h2, .about-copy h2, .partner-copy h2 { margin: 13px 0 12px; font: 800 clamp(30px, 4vw, 44px)/1.15 Manrope, sans-serif; letter-spacing: -.045em; }
        .section-head p, .about-copy > p, .partner-copy > p { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.8; }
        .about-grid { display: grid; grid-template-columns: 1fr .88fr; align-items: center; gap: 58px; }
        .about-copy h2 { max-width: 590px; }
        .about-copy > p { margin-top: 15px; }
        .about-callout { padding: 27px; border: 1px solid #dce8d8; border-left: 4px solid var(--green); border-radius: 4px 17px 17px 4px; background: linear-gradient(135deg, #f0f6ed, #fbfcf9); }
        .about-callout h3 { margin: 0 0 17px; font: 750 17px Manrope, sans-serif; }
        .approach-list { display: grid; gap: 13px; margin: 0; padding: 0; list-style: none; }
        .approach-list li { display: flex; align-items: flex-start; gap: 11px; color: #4d6253; font-size: 13px; line-height: 1.6; }
        .approach-list i { margin-top: 2px; color: var(--green); font-size: 16px; }

        .priority-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .priority-card { min-height: 222px; padding: 25px; border: 1px solid var(--line); border-top: 3px solid var(--green); border-radius: 15px; background: #fff; box-shadow: 0 8px 24px rgba(30,62,43,.035); }
        .priority-card:nth-child(2) { border-top-color: #bd9142; }
        .priority-card:nth-child(3) { border-top-color: #668b6a; }
        .priority-icon { width: 46px; height: 46px; display: grid; place-items: center; border-radius: 13px; background: var(--green-soft); color: var(--green); font-size: 21px; }
        .priority-card:nth-child(2) .priority-icon { background: #fbf1da; color: #98702b; }
        .priority-card:nth-child(3) .priority-icon { background: #eaf1e8; color: #54785a; }
        .priority-card h3 { margin: 18px 0 7px; font: 750 17px Manrope, sans-serif; }
        .priority-card p { margin: 0; color: var(--muted); font-size: 13px; line-height: 1.75; }

        .values-section { background: #edf3e9; }
        .values-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 13px; }
        .value-card { padding: 20px; border: 1px solid #dfe8da; border-radius: 13px; background: rgba(255,255,255,.84); }
        .value-card i { color: var(--green); font-size: 19px; }
        .value-card h3 { margin: 10px 0 5px; font: 750 14px Manrope, sans-serif; }
        .value-card p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.65; }

        .partner-section { background: #fff; }
        .partner-grid { display: grid; grid-template-columns: .9fr 1.1fr; align-items: start; gap: 58px; }
        .partner-copy h2 { max-width: 520px; }
        .partner-copy > p { margin-top: 14px; }
        .partner-note { margin-top: 22px; padding: 17px 19px; border-radius: 11px; background: var(--green-soft); color: #41584a; font-size: 13px; line-height: 1.7; }
        .partner-note strong { color: var(--green-dark); }
        .steps { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .step { padding: 18px; border: 1px solid var(--line); border-radius: 13px; background: #fff; }
        .step-number { color: #a1b29e; font: 800 11px Manrope, sans-serif; letter-spacing: .08em; }
        .step h3 { margin: 8px 0 5px; font: 750 14px Manrope, sans-serif; }
        .step p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.6; }

        .join { padding: 57px 0; background: linear-gradient(110deg, #0b2e21, #176b4b); color: #fff; }
        .join-inner { display: flex; align-items: center; justify-content: space-between; gap: 28px; }
        .join .eyebrow { color: var(--lime); }
        .join h2 { margin: 9px 0 6px; font: 800 clamp(26px, 3.7vw, 38px)/1.2 Manrope, sans-serif; letter-spacing: -.04em; }
        .join p { margin: 0; color: #d4e3d7; font-size: 14px; line-height: 1.7; }
        .join-actions { display: flex; flex-wrap: wrap; gap: 10px; flex: 0 0 auto; }
        .join .button-light { background: var(--lime); color: var(--green-deep); }
        .join .button-outline { border-color: rgba(255,255,255,.48); background: transparent; color: #fff; }
        .join .button-outline:hover { background: rgba(255,255,255,.1); }
        footer { padding: 27px 0; background: #082319; color: #c8d8cb; }
        .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 20px; font-size: 11px; }
        .footer-brand { color: #fff; font: 800 14px Manrope, sans-serif; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 15px; }
        .footer-links a:hover { color: var(--lime); }

        @media (max-width: 940px) {
            .links { gap: 16px; font-size: 11px; }
            .hero-grid { grid-template-columns: 1fr .9fr; gap: 35px; }
            .hero-slider { min-height: 445px; }
            .about-grid, .partner-grid { gap: 34px; }
            .values-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 720px) {
            html { scroll-padding-top: 75px; }
            .container { width: min(100% - 34px, 1160px); }
            .topbar-inner { min-height: 33px; justify-content: center; }
            .topbar-inner span:last-child { display: none; }
            .nav { min-height: 69px; }
            .brand img { width: 42px; height: 42px; }
            .brand-name { font-size: 18px; }
            .menu-toggle { display: grid; place-items: center; }
            .links { display: none; position: absolute; top: calc(100% + 1px); left: -17px; right: -17px; align-items: stretch; gap: 2px; padding: 12px 17px 17px; border-bottom: 1px solid var(--line); background: #fff; box-shadow: 0 18px 30px rgba(14,48,31,.13); font-size: 13px; }
            .links.is-open { display: flex; flex-direction: column; }
            .links > a:not(.nav-cta) { padding: 12px 5px; border-bottom: 1px solid #eef1ec; }
            .nav-cta { margin-top: 9px; }
            .hero { padding: 60px 0 49px; }
            .hero-grid { grid-template-columns: 1fr; gap: 34px; }
            .hero h1 { margin: 17px 0 14px; font-size: clamp(38px, 10vw, 55px); letter-spacing: -.055em; }
            .hero-copy { font-size: 14px; }
            .hero-actions { display: grid; grid-template-columns: 1fr; gap: 9px; margin-top: 22px; }
            .hero-actions .button { width: 100%; }
            .hero-slider { width: 100%; min-height: 430px; border-radius: 19px; }
            .hero-slide-copy { right: 20px; bottom: 78px; left: 20px; }
            .hero-slide-copy h2 { font-size: 27px; }
            .hero-slider-controls { right: 14px; left: 14px; }
            .gallery-section { padding-top: 58px; }
            .gallery-grid { grid-template-columns: 1fr; gap: 13px; }
            .gallery-photo { height: 230px; }
            .trust-grid { grid-template-columns: 1fr; padding: 5px 0; }
            .trust-item { min-height: 62px; justify-content: flex-start; padding: 10px 4px; border-right: 0; border-bottom: 1px solid var(--line); }
            .trust-item:last-child { border-bottom: 0; }
            .section { padding: 64px 0; }
            .section-head { margin-bottom: 30px; }
            .section-head h2, .about-copy h2, .partner-copy h2 { font-size: clamp(29px, 8vw, 38px); }
            .section-head p, .about-copy > p, .partner-copy > p { font-size: 14px; }
            .about-grid, .partner-grid { grid-template-columns: 1fr; gap: 25px; }
            .priority-grid { grid-template-columns: 1fr; gap: 12px; }
            .priority-card { min-height: auto; padding: 21px; }
            .join { padding: 43px 0; }
            .join-inner { align-items: flex-start; flex-direction: column; }
            .join-actions { width: 100%; display: grid; grid-template-columns: 1fr; }
            .join-actions .button { width: 100%; }
            .footer-inner { align-items: flex-start; flex-direction: column; }
            .footer-links { gap: 11px 15px; }
        }
        @media (max-width: 420px) {
            .hero-slider { min-height: 405px; }
            .values-grid, .steps { grid-template-columns: 1fr; }
            .about-callout { padding: 21px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>
<div class="topbar">
    <div class="container topbar-inner">
        <span><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Nianghène, Sénégal</span>
        <span><i class="bi bi-people-fill" aria-hidden="true"></i>Jeunesse · Solidarité · Développement</span>
    </div>
</div>

<header class="site-header">
    <nav class="nav container" aria-label="Navigation principale">
        <a class="brand" href="#accueil" aria-label="AJUDN, accueil">
            <img src="{{ asset('images/ajudn-logo.png') }}" alt="">
            <span class="brand-name">AJUDN<small>Ensemble pour Nianghène</small></span>
        </a>
        <button id="menu-toggle" class="menu-toggle" type="button" aria-label="Ouvrir le menu" aria-controls="menu" aria-expanded="false"><i class="bi bi-list" aria-hidden="true"></i></button>
        <div class="links" id="menu">
            <a href="#accueil">Accueil</a>
            <a href="#association">À propos</a>
            <a href="#galerie">La vie locale</a>
            <a href="#actions">Nos priorités</a>
            <a href="#valeurs">Valeurs</a>
            <a href="#partenariats">Partenariats</a>
            <a class="nav-cta" href="{{ route('login') }}"><i class="bi bi-person-lock" aria-hidden="true"></i>Espace membre</a>
        </div>
    </nav>
</header>

<main>
    <section class="hero" id="accueil">
        <div class="container hero-grid">
            <div class="reveal">
                <span class="eyebrow"><span class="eyebrow-dot"></span>Association des Jeunes Unis pour le Développement de Nianghène</span>
                <h1>Ensemble, faisons <span>grandir Nianghène.</span></h1>
                <p class="hero-copy">AJUDN rassemble les énergies et les idées de la jeunesse pour contribuer au développement de notre communauté. Nous sommes ouverts aux échanges et aux collaborations construites dans un cadre clair.</p>
                <div class="hero-actions">
                    <a class="button button-light" href="#association">Découvrir AJUDN <i class="bi bi-arrow-down-right" aria-hidden="true"></i></a>
                    <a class="button button-outline" href="#partenariats">Parler partenariat <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
            <aside class="reveal" aria-label="Diaporama d’illustration de la vie communautaire">
                <div class="hero-slider" id="hero-slider" role="region" aria-roledescription="carrousel" aria-label="Images d’illustration autour de la jeunesse et de la coopération">
                    <article class="hero-slide is-active" data-hero-slide aria-roledescription="diapositive" aria-label="1 sur 3">
                        <img src="https://images.unsplash.com/photo-1747889268735-31192c2a6df4?auto=format&amp;fit=crop&amp;w=1400&amp;q=85" alt="Habitants réunis dans un village au Sénégal, photo d’illustration" fetchpriority="high">
                        <div class="hero-slide-copy">
                            <span class="hero-slide-label"><i class="bi bi-geo-alt-fill"></i> Sénégal · vie locale</span>
                            <h2>Des idées qui grandissent ensemble.</h2>
                            <p>Écouter les besoins, rapprocher les énergies et bâtir des initiatives utiles.</p>
                        </div>
                    </article>
                    <article class="hero-slide" data-hero-slide aria-roledescription="diapositive" aria-label="2 sur 3" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1632215863153-0dae7657d0a9?auto=format&amp;fit=crop&amp;w=1400&amp;q=85" alt="Jeunes réunis lors d’une activité éducative, photo d’illustration" loading="lazy">
                        <div class="hero-slide-copy">
                            <span class="hero-slide-label"><i class="bi bi-lightbulb-fill"></i> Jeunesse · engagement</span>
                            <h2>Donner aux jeunes la place d’agir.</h2>
                            <p>Encourager la participation, l’initiative et le partage des responsabilités.</p>
                        </div>
                    </article>
                    <article class="hero-slide" data-hero-slide aria-roledescription="diapositive" aria-label="3 sur 3" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1761666520005-3ffcf13e74c8?auto=format&amp;fit=crop&amp;w=1400&amp;q=85" alt="Rencontre communautaire en plein air, photo d’illustration" loading="lazy">
                        <div class="hero-slide-copy">
                            <span class="hero-slide-label"><i class="bi bi-link-45deg"></i> Dialogue · coopération</span>
                            <h2>Faire équipe pour aller plus loin.</h2>
                            <p>Construire des partenariats clairs, respectueux et tournés vers l’action.</p>
                        </div>
                    </article>
                    <div class="hero-slider-controls">
                        <div class="hero-slider-dots" role="group" aria-label="Choisir une diapositive">
                            <button class="hero-slider-dot" type="button" data-hero-go="0" aria-label="Afficher la diapositive 1" aria-current="true"></button>
                            <button class="hero-slider-dot" type="button" data-hero-go="1" aria-label="Afficher la diapositive 2" aria-current="false"></button>
                            <button class="hero-slider-dot" type="button" data-hero-go="2" aria-label="Afficher la diapositive 3" aria-current="false"></button>
                        </div>
                        <div class="hero-slider-tools">
                            <span class="hero-slide-number" id="hero-slide-number" aria-hidden="true">01 / 03</span>
                            <button class="hero-slider-tool" type="button" data-hero-prev aria-label="Diapositive précédente"><i class="bi bi-arrow-left"></i></button>
                            <button class="hero-slider-tool" type="button" id="hero-slider-toggle" aria-label="Mettre le diaporama en pause" aria-pressed="false"><i class="bi bi-pause-fill"></i></button>
                            <button class="hero-slider-tool" type="button" data-hero-next aria-label="Diapositive suivante"><i class="bi bi-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
                <p class="hero-photo-note">Photos d’illustration · Unsplash</p>
            </aside>
        </div>
    </section>

    <section class="trust-strip" aria-label="Repères de l’association">
        <div class="container trust-grid">
            <div class="trust-item reveal"><span class="trust-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span><div><strong>Présence locale</strong><span>Au service de Nianghène</span></div></div>
            <div class="trust-item reveal"><span class="trust-icon"><i class="bi bi-people" aria-hidden="true"></i></span><div><strong>Dynamique collective</strong><span>La jeunesse au cœur de l’action</span></div></div>
            <div class="trust-item reveal"><span class="trust-icon"><i class="bi bi-chat-square-heart" aria-hidden="true"></i></span><div><strong>Coopération ouverte</strong><span>Des échanges menés avec respect</span></div></div>
        </div>
    </section>

    <section class="section section-white gallery-section" id="galerie">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">La vie locale</span>
                <h2>Le développement commence par la rencontre.</h2>
                <p>Une communauté avance lorsque ses membres échangent, apprennent et portent des projets ensemble.</p>
            </div>
            <div class="gallery-grid">
                <article class="gallery-card reveal">
                    <div class="gallery-photo">
                        <img src="https://images.unsplash.com/photo-1747889268735-31192c2a6df4?auto=format&amp;fit=crop&amp;w=900&amp;q=82" alt="Groupe d’habitants dans un village sénégalais, photo d’illustration" loading="lazy">
                        <span class="gallery-tag">Ancrage local</span>
                    </div>
                    <div class="gallery-card-body">
                        <h3>Comprendre le terrain</h3>
                        <p>Les initiatives commencent par l’écoute des réalités et des priorités de la communauté.</p>
                        <span class="gallery-credit">Photo d’illustration · <a href="https://unsplash.com/photos/people-are-working-in-a-small-african-village-DJa0dqgMluM" target="_blank" rel="noopener">Wietse Jongsma / Unsplash</a></span>
                    </div>
                </article>
                <article class="gallery-card reveal">
                    <div class="gallery-photo">
                        <img src="https://images.unsplash.com/photo-1632215863153-0dae7657d0a9?auto=format&amp;fit=crop&amp;w=900&amp;q=82" alt="Jeunes réunis autour d’une activité éducative, photo d’illustration" loading="lazy">
                        <span class="gallery-tag">Jeunesse</span>
                    </div>
                    <div class="gallery-card-body">
                        <h3>Faire grandir les capacités</h3>
                        <p>La jeunesse peut prendre sa place et contribuer pleinement à l’avenir de Nianghène.</p>
                        <span class="gallery-credit">Photo d’illustration · <a href="https://unsplash.com/photos/a-group-of-young-men-standing-next-to-each-other-Z-KCM4gK8C8" target="_blank" rel="noopener">Emmanuel Ikwuegbu / Unsplash</a></span>
                    </div>
                </article>
                <article class="gallery-card reveal">
                    <div class="gallery-photo">
                        <img src="https://images.unsplash.com/photo-1761666520005-3ffcf13e74c8?auto=format&amp;fit=crop&amp;w=900&amp;q=82" alt="Rencontre de membres d’une communauté en plein air, photo d’illustration" loading="lazy">
                        <span class="gallery-tag">Coopération</span>
                    </div>
                    <div class="gallery-card-body">
                        <h3>Construire des liens durables</h3>
                        <p>Les partenariats se développent autour d’objectifs partagés et de responsabilités claires.</p>
                        <span class="gallery-credit">Photo d’illustration · <a href="https://unsplash.com/photos/a-diverse-group-of-people-sitting-together-fOeH7Nh2oy0" target="_blank" rel="noopener">Random Institute / Unsplash</a></span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section section-white" id="association">
        <div class="container about-grid">
            <div class="about-copy reveal">
                <span class="eyebrow">À propos de l’association</span>
                <h2>Un collectif de jeunes tourné vers le développement de Nianghène.</h2>
                <p>L’Association des Jeunes Unis pour le Développement de Nianghène (AJUDN) porte une ambition commune : encourager l’engagement, faire émerger des initiatives locales et contribuer au bien-être de la communauté.</p>
                <p>Nous souhaitons avancer avec les habitants, les associations et les organisations qui partagent cette volonté de construire des actions utiles et durables.</p>
            </div>
            <div class="about-callout reveal">
                <h3>Notre manière d’avancer</h3>
                <ul class="approach-list">
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Écouter les besoins et les idées exprimés dans la communauté.</span></li>
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Définir des objectifs concrets et des responsabilités claires.</span></li>
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Faire le point sur les actions avec les personnes qui y contribuent.</span></li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section" id="actions">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Nos priorités</span>
                <h2>Des initiatives utiles, portées ensemble.</h2>
                <p>AJUDN veut créer les conditions pour que les jeunes participent activement au développement local et puissent travailler avec des partenaires dans de bonnes conditions.</p>
            </div>
            <div class="priority-grid">
                <article class="priority-card reveal"><span class="priority-icon"><i class="bi bi-person-arms-up" aria-hidden="true"></i></span><h3>Engagement des jeunes</h3><p>Encourager la participation, la prise d’initiative et le partage des responsabilités au sein de la communauté.</p></article>
                <article class="priority-card reveal"><span class="priority-icon"><i class="bi bi-tree" aria-hidden="true"></i></span><h3>Développement local</h3><p>Faire émerger des projets attentifs aux réalités et aux priorités de Nianghène.</p></article>
                <article class="priority-card reveal"><span class="priority-icon"><i class="bi bi-diagram-3" aria-hidden="true"></i></span><h3>Coopération associative</h3><p>Créer des liens de travail respectueux avec les associations, institutions et organisations partenaires.</p></article>
            </div>
        </div>
    </section>

    <section class="section values-section" id="valeurs">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Nos valeurs</span>
                <h2>Les repères qui guident notre engagement.</h2>
                <p>Chaque collaboration et chaque initiative doivent s’appuyer sur la confiance, le respect et un objectif partagé.</p>
            </div>
            <div class="values-grid">
                <article class="value-card reveal"><i class="bi bi-heart-fill" aria-hidden="true"></i><h3>Solidarité</h3><p>Se soutenir et avancer ensemble.</p></article>
                <article class="value-card reveal"><i class="bi bi-shield-check" aria-hidden="true"></i><h3>Responsabilité</h3><p>Agir avec sérieux et transparence.</p></article>
                <article class="value-card reveal"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i><h3>Engagement</h3><p>Mettre son énergie au service du collectif.</p></article>
                <article class="value-card reveal"><i class="bi bi-stars" aria-hidden="true"></i><h3>Initiative</h3><p>Faire émerger des idées utiles à Nianghène.</p></article>
            </div>
        </div>
    </section>

    <section class="section partner-section" id="partenariats">
        <div class="container partner-grid">
            <div class="partner-copy reveal">
                <span class="eyebrow">Partenariats et coopération</span>
                <h2>Associations et organisations : construisons ensemble.</h2>
                <p>AJUDN est prête à échanger avec les associations, ONG, institutions et organisations qui souhaitent contribuer au développement de Nianghène.</p>
                <div class="partner-note"><strong>Vous portez une initiative ?</strong> Nous sommes disposés à étudier les propositions de collaboration dans un esprit de dialogue, de respect mutuel et de transparence.</div>
            </div>
            <div class="steps reveal" aria-label="Cadre de collaboration proposé">
                <article class="step"><span class="step-number">ÉTAPE 01</span><h3>Échanger</h3><p>Comprendre les besoins, les priorités et les attentes de chacun.</p></article>
                <article class="step"><span class="step-number">ÉTAPE 02</span><h3>Définir le cadre</h3><p>Préciser ensemble les objectifs, les rôles et les moyens.</p></article>
                <article class="step"><span class="step-number">ÉTAPE 03</span><h3>Agir ensemble</h3><p>Coordonner les contributions autour d’un projet partagé.</p></article>
                <article class="step"><span class="step-number">ÉTAPE 04</span><h3>Faire le suivi</h3><p>Partager les avancées et tirer les enseignements des actions.</p></article>
            </div>
        </div>
    </section>

    <section class="join" id="contact">
        <div class="container join-inner reveal">
            <div>
                <span class="eyebrow">Ensemble pour Nianghène</span>
                <h2>La suite s’écrit avec celles et ceux qui s’engagent.</h2>
                <p>Découvrez l’association ou rejoignez l’espace de gestion AJUDN.</p>
            </div>
            <div class="join-actions">
                <a class="button button-light" href="#partenariats">Voir notre cadre de partenariat <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                <a class="button button-outline" href="{{ route('login') }}"><i class="bi bi-person-lock" aria-hidden="true"></i>Espace membre</a>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container footer-inner">
        <span class="footer-brand">AJUDN · Ensemble pour Nianghène</span>
        <span>© {{ date('Y') }} AJUDN. Tous droits réservés.</span>
        <nav class="footer-links" aria-label="Navigation de pied de page">
            <a href="#association">L’association</a>
            <a href="#actions">Nos priorités</a>
            <a href="#valeurs">Valeurs</a>
            <a href="#partenariats">Partenariats</a>
        </nav>
    </div>
</footer>

<script>
    const menuToggle = document.getElementById('menu-toggle');
    const mainMenu = document.getElementById('menu');
    const setMenuOpen = (open) => {
        mainMenu.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
        menuToggle.innerHTML = `<i class="bi ${open ? 'bi-x-lg' : 'bi-list'}" aria-hidden="true"></i>`;
    };
    menuToggle.addEventListener('click', () => setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true'));
    mainMenu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenuOpen(false)));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
            menuToggle.focus();
        }
    });
</script>
<script>
    (() => {
        const carousel = document.getElementById('hero-slider');
        if (!carousel) return;

        const slides = [...carousel.querySelectorAll('[data-hero-slide]')];
        const dots = [...carousel.querySelectorAll('[data-hero-go]')];
        const number = document.getElementById('hero-slide-number');
        const toggle = document.getElementById('hero-slider-toggle');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let activeIndex = 0;
        let timer = null;
        let paused = reduceMotion;

        const show = (nextIndex) => {
            activeIndex = (nextIndex + slides.length) % slides.length;
            slides.forEach((slide, index) => {
                const active = index === activeIndex;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', String(!active));
            });
            dots.forEach((dot, index) => dot.setAttribute('aria-current', String(index === activeIndex)));
            if (number) number.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
        };

        const stop = () => {
            if (timer) window.clearInterval(timer);
            timer = null;
        };
        const start = () => {
            stop();
            const isInteracting = carousel.matches(':hover') || carousel.contains(document.activeElement);
            if (!paused && !reduceMotion && !isInteracting && document.visibilityState === 'visible') {
                timer = window.setInterval(() => show(activeIndex + 1), 6500);
            }
        };

        carousel.querySelector('[data-hero-prev]')?.addEventListener('click', () => { show(activeIndex - 1); start(); });
        carousel.querySelector('[data-hero-next]')?.addEventListener('click', () => { show(activeIndex + 1); start(); });
        dots.forEach((dot, index) => dot.addEventListener('click', () => { show(index); start(); }));
        toggle?.addEventListener('click', () => {
            paused = !paused;
            toggle.setAttribute('aria-pressed', String(paused));
            toggle.setAttribute('aria-label', paused ? 'Relancer le diaporama' : 'Mettre le diaporama en pause');
            toggle.innerHTML = `<i class="bi ${paused ? 'bi-play-fill' : 'bi-pause-fill'}"></i>`;
            start();
        });
        carousel.addEventListener('mouseenter', stop);
        carousel.addEventListener('mouseleave', start);
        carousel.addEventListener('focusin', stop);
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) start();
        });
        document.addEventListener('visibilitychange', start);
        show(0);
        start();
    })();

    (() => {
        const items = [...document.querySelectorAll('.reveal')];
        if (!items.length) return;

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            items.forEach((item) => item.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

        items.forEach((item) => observer.observe(item));
    })();
</script>
</body>
</html>
