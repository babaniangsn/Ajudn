<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Découvrez AJUDN, l’Association des Jeunes Unis pour le Développement de Nianghène. Ensemble, faisons grandir les initiatives locales.">
    <title>AJUDN | Ensemble pour Nianghène</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{--green:#176b4b;--green-dark:#104d38;--lime:#c5e3a5;--ink:#18352a;--muted:#64746c;--cream:#f7f8f2;--white:#fff;--line:#e5eae2}
        *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--cream);color:var(--ink);font-family:'DM Sans',sans-serif}a{color:inherit;text-decoration:none}.container{width:min(1160px,calc(100% - 48px));margin:auto}
        .nav-wrap{position:sticky;top:0;z-index:10;background:rgba(255,255,255,.94);backdrop-filter:blur(12px);border-bottom:1px solid rgba(229,234,226,.8)}.nav{height:78px;display:flex;align-items:center;justify-content:space-between;gap:24px}.brand{display:flex;align-items:center;gap:12px;font-family:Manrope,sans-serif;font-weight:800;font-size:19px;letter-spacing:-.5px}.brand-mark{display:grid;place-items:center;width:42px;height:42px;border-radius:14px;background:var(--green);color:white;font-size:21px}.brand small{display:block;font:500 11px 'DM Sans',sans-serif;letter-spacing:.2px;color:var(--muted);margin-top:1px}.links{display:flex;align-items:center;gap:32px;font-size:14px;font-weight:600;color:#485b51}.links a:hover{color:var(--green)}.nav-cta,.button{display:inline-flex;align-items:center;justify-content:center;gap:9px;border-radius:999px;background:var(--green);color:#fff;padding:12px 20px;font-weight:700;font-size:14px;transition:.2s}.nav-cta:hover,.button:hover{background:var(--green-dark);transform:translateY(-1px)}.menu-toggle{display:none;border:0;background:none;color:var(--ink);font-size:24px}
        .hero{position:relative;overflow:hidden;padding:94px 0 96px;background:radial-gradient(ellipse at 88% 15%,rgba(197,227,165,.26),transparent 32%),linear-gradient(130deg,#f7f8f2 35%,#edf4e8)}.hero:after{content:'';position:absolute;width:440px;height:440px;border:1px solid rgba(23,107,75,.09);border-radius:50%;right:-115px;bottom:-270px;box-shadow:0 0 0 48px rgba(23,107,75,.025),0 0 0 96px rgba(23,107,75,.02)}.hero-grid{position:relative;z-index:1;display:grid;grid-template-columns:1.05fr .95fr;align-items:center;gap:72px}.eyebrow{display:inline-flex;align-items:center;gap:8px;color:var(--green);font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px}.eyebrow i{font-size:15px}.hero h1{font:800 clamp(42px,5.6vw,70px)/1.06 Manrope,sans-serif;letter-spacing:-3.4px;margin:20px 0 22px;max-width:660px}.hero h1 span{color:var(--green)}.hero p{font-size:17px;line-height:1.8;color:#5b6d62;max-width:550px;margin:0 0 30px}.hero-actions{display:flex;align-items:center;gap:22px;flex-wrap:wrap}.text-link{font-weight:700;color:var(--green);font-size:14px}.text-link i{margin-left:6px}.hero-visual{min-height:390px;position:relative;display:grid;place-items:center}.visual-card{width:min(100%,440px);height:340px;border-radius:32px;background:linear-gradient(145deg,#dcebcf,#a9d1ac);position:relative;overflow:hidden;box-shadow:0 28px 75px rgba(28,91,62,.14)}.visual-card:before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 54% 110%,#176b4b 0 24%,transparent 24.5%),radial-gradient(ellipse at 16% 112%,#277b54 0 29%,transparent 29.5%),radial-gradient(ellipse at 90% 110%,#3c8b5d 0 28%,transparent 28.5%)}.sun{position:absolute;width:100px;height:100px;border-radius:50%;background:#f8f3c6;top:44px;right:60px;box-shadow:0 0 0 22px rgba(255,255,255,.12)}.hill{position:absolute;bottom:95px;width:210px;height:130px;border-radius:100% 100% 0 0;background:#70ad72;left:85px;transform:rotate(-8deg)}.hill.two{left:auto;right:56px;bottom:80px;width:250px;height:155px;background:#579966;transform:rotate(9deg)}.visual-label{position:absolute;left:25px;bottom:23px;padding:14px 17px;background:rgba(255,255,255,.93);border-radius:16px;box-shadow:0 8px 24px rgba(19,65,44,.1);font-size:13px;font-weight:700}.visual-label i{color:var(--green);font-size:17px;margin-right:8px}.float-note{position:absolute;right:-5px;top:36px;background:#fff;border-radius:16px;padding:14px 17px;box-shadow:0 12px 32px rgba(19,65,44,.1);font-size:12px;color:var(--muted)}.float-note strong{display:block;color:var(--ink);font-size:14px;margin-top:3px}
        .intro{padding:88px 0 92px;background:#fff}.section-head{text-align:center;max-width:700px;margin:0 auto 45px}.section-head .eyebrow{justify-content:center}.section-head h2{font:800 clamp(30px,4vw,44px)/1.17 Manrope,sans-serif;letter-spacing:-1.7px;margin:14px 0}.section-head p{color:var(--muted);line-height:1.75;font-size:16px;margin:0}.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.info-card{padding:28px 27px 30px;border:1px solid var(--line);border-radius:20px;background:#fff;transition:.2s}.info-card:hover{transform:translateY(-4px);box-shadow:0 18px 42px rgba(32,71,49,.08)}.icon-box{display:grid;place-items:center;width:50px;height:50px;border-radius:15px;background:#edf5e8;color:var(--green);font-size:22px}.info-card h3{font:700 19px Manrope,sans-serif;margin:20px 0 9px}.info-card p{color:var(--muted);font-size:14px;line-height:1.75;margin:0}
        .engagement{padding:84px 0;background:#eff4ea}.eng-grid{display:grid;grid-template-columns:.86fr 1.14fr;gap:72px;align-items:center}.eng-copy h2{font:800 clamp(31px,4vw,45px)/1.15 Manrope,sans-serif;letter-spacing:-1.8px;margin:15px 0}.eng-copy p{color:var(--muted);line-height:1.8}.values{display:grid;grid-template-columns:1fr 1fr;gap:14px}.value{background:#fff;border:1px solid #e4ebdf;padding:22px;border-radius:17px}.value i{color:var(--green);font-size:20px}.value h3{font:700 16px Manrope,sans-serif;margin:12px 0 5px}.value p{font-size:13px;line-height:1.65;color:var(--muted);margin:0}
        .partnerships{padding:84px 0;background:#fff}.partnership-note{max-width:850px;margin:34px auto 0;padding:22px 26px;border-left:4px solid var(--green);border-radius:0 14px 14px 0;background:#eff4ea;color:#41564a;line-height:1.75}.partnership-note strong{color:var(--green-dark)}
        .join{padding:74px 0;background:var(--green-dark);color:#fff}.join-inner{display:flex;align-items:center;justify-content:space-between;gap:35px}.join h2{font:800 clamp(28px,4vw,40px)/1.2 Manrope,sans-serif;letter-spacing:-1.4px;margin:0 0 10px}.join p{color:#d0e2d4;margin:0;line-height:1.7}.button-light{background:#fff;color:var(--green-dark)}.button-light:hover{background:#eaf2e7;color:var(--green-dark)}
        footer{background:#0b3c2a;color:#c5d5ca;padding:27px 0}.footer-inner{display:flex;justify-content:space-between;align-items:center;gap:20px;font-size:13px}.footer-brand{color:#fff;font-family:Manrope,sans-serif;font-weight:800}.footer-links{display:flex;gap:20px}.footer-links a:hover{color:#fff}
                .info-card:nth-child(3n+1){background:#eef6e9;
                
                border-color:#dce9d2;border-top:4px solid #5a9b70}.info-card:nth-child(3n+1) .icon-box{background:cebd4;color:#176b4b}
        .info-card:nth-child(3n+2){background:#fff6e4;border-color:#efe3c4;border-top:4px solid #d2a14b}.info-card:nth-child(3n+2) .icon-box{background:#fae8bc;color:#926515}
        .info-card:nth-child(3n+3){background:#fff0ec;border-color:#f0d9d3;border-top:4px solid #d87868}.info-card:nth-child(3n+3) .icon-box{background:#f9dad3;color:#b74c3e}
        .info-card:hover{box-shadow:0 18px 42px rgba(32,71,49,.12)}
        .value:nth-child(4n+1){background:#f8fcf4;border-color:#dce9d2}.value:nth-child(4n+2){background:#fff8e9;border-color:#efe3c4}.value:nth-child(4n+3){background:#fff3ef;border-color:#f0d9d3}.value:nth-child(4n+4){background:#edf5e8;border-color:#d9e8d5}
@media(max-width:800px){.hero-grid{grid-template-columns:1fr;gap:30px}.hero{padding:70px 0}.hero-visual{min-height:350px}.visual-card{height:300px}.eng-grid{grid-template-columns:1fr;gap:32px}.links{gap:17px}.links a:not(.nav-cta){font-size:13px}.cards{gap:13px}.info-card{padding:23px 19px}}
        @media(max-width:620px){.container{width:min(100% - 36px,1160px)}.nav{height:70px}.menu-toggle{display:block}.links{display:none;position:absolute;top:70px;left:0;right:0;background:white;padding:18px 22px 22px;box-shadow:0 15px 22px rgba(0,0,0,.08);flex-direction:column;align-items:stretch;gap:18px}.links.open{display:flex}.links a{font-size:15px!important}.nav-cta{text-align:center}.hero{padding:57px 0 60px}.hero h1{letter-spacing:-2.2px}.hero p{font-size:15px}.hero-visual{min-height:300px}.visual-card{height:255px;border-radius:24px}.float-note{right:0;top:5px}.intro,.engagement,.partnerships{padding:65px 0}.cards{grid-template-columns:1fr}.info-card{padding:24px}.section-head{margin-bottom:30px}.values{gap:10px}.value{padding:17px}.join-inner{align-items:flex-start;flex-direction:column}.footer-inner{align-items:flex-start;flex-direction:column}.footer-links{flex-wrap:wrap}}
    </style>
</head>
<body>
<header class="nav-wrap">
    <nav class="nav container" aria-label="Navigation principale">
        <a class="brand" href="#accueil" aria-label="AJUDN, accueil">
            <span class="brand-mark"><i class="bi bi-people-fill"></i></span>
            <span>AJUDN<small>Ensemble pour Nianghène</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" onclick="const m=document.getElementById('menu');m.classList.toggle('open');this.setAttribute('aria-expanded',m.classList.contains('open'))"><i class="bi bi-list"></i></button>
        <div class="links" id="menu">
            <a href="#accueil">Accueil</a>
            <a href="#association">L’association</a>
            <a href="#engagement">Nos valeurs</a>
            <a href="#partenariats">Partenariats</a>
            <a href="#contact">Nous rejoindre</a>
            <a class="nav-cta" href="{{ route('login') }}"><i class="bi bi-person-lock"></i> Espace membre</a>
        </div>
    </nav>
</header>
<main>
    <section class="hero" id="accueil">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow"><i class="bi bi-sun"></i> Une jeunesse engagée, un avenir commun</span>
                <h1>Ensemble, faisons <span>grandir Nianghène.</span></h1>
                <p>L’Association des Jeunes Unis pour le Développement de Nianghène rassemble les énergies et les idées pour faire avancer notre communauté.</p>
                <div class="hero-actions">
                    <a class="button" href="#association">Découvrir AJUDN <i class="bi bi-arrow-right"></i></a>
                    <a class="text-link" href="#engagement">Nos engagements <i class="bi bi-arrow-down-right"></i></a>
                </div>
            </div>
            <div class="hero-visual" aria-label="Illustration du paysage de Nianghène">
                <div class="visual-card"><span class="sun"></span><span class="hill"></span><span class="hill two"></span><span class="visual-label"><i class="bi bi-geo-alt-fill"></i> Nianghène, notre communauté</span></div>
                <div class="float-note">Unis par une même ambition<strong>Agir pour le développement</strong></div>
            </div>
        </div>
    </section>
    <section class="intro" id="association">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Qui sommes-nous ?</span>
                <h2>Une association tournée vers l’avenir</h2>
                <p>AJUDN, c’est la volonté de jeunes unis autour d’un objectif partagé : contribuer au développement de Nianghène avec solidarité, engagement et esprit d’initiative.</p>
            </div>
            <div class="cards">
                <article class="info-card"><span class="icon-box"><i class="bi bi-people"></i></span><h3>Unis et solidaires</h3><p>Nous croyons à la force du collectif et à l’entraide entre les membres et les habitants.</p></article>
                <article class="info-card"><span class="icon-box"><i class="bi bi-lightbulb"></i></span><h3>Actifs et responsables</h3><p>Nous encourageons les idées, la participation des jeunes et les initiatives utiles à la communauté.</p></article>
                <article class="info-card"><span class="icon-box"><i class="bi bi-tree"></i></span><h3>Engagés pour Nianghène</h3><p>Nous voulons accompagner un développement local attentif aux besoins et aux ressources de notre territoire.</p></article>
            </div>
        </div>
    </section>
    <section class="engagement" id="engagement">
        <div class="container eng-grid">
            <div class="eng-copy"><span class="eyebrow">Ce qui nous rassemble</span><h2>Des valeurs qui donnent du sens à l’action.</h2><p>Chaque initiative prend racine dans le respect des personnes, le partage des responsabilités et l’envie de construire un avenir meilleur pour Nianghène.</p></div>
            <div class="values">
                <article class="value"><i class="bi bi-heart-fill"></i><h3>Solidarité</h3><p>Se soutenir et avancer ensemble.</p></article>
                <article class="value"><i class="bi bi-shield-check"></i><h3>Responsabilité</h3><p>Agir avec sérieux et transparence.</p></article>
                <article class="value"><i class="bi bi-people-fill"></i><h3>Engagement</h3><p>Mettre son énergie au service du collectif.</p></article>
                <article class="value"><i class="bi bi-stars"></i><h3>Initiative</h3><p>Faire émerger des idées et des projets utiles.</p></article>
            </div>
        </div>
    </section>
    <section class="partnerships" id="partenariats">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow"><i class="bi bi-people"></i> Partenariats et coopération</span>
                <h2>Associations et organisations : construisons ensemble.</h2>
                <p>AJUDN est prête à échanger et à collaborer avec les associations, ONG, institutions et organisations qui souhaitent contribuer au développement de Nianghène.</p>
            </div>
            <div class="cards">
                <article class="info-card"><span class="icon-box"><i class="bi bi-chat-heart"></i></span><h3>Un dialogue ouvert</h3><p>Prendre le temps de comprendre les besoins, les priorités et les attentes de chaque partenaire.</p></article>
                <article class="info-card"><span class="icon-box"><i class="bi bi-clipboard-check"></i></span><h3>Un cadre clair</h3><p>Définir ensemble les objectifs, les rôles, le calendrier et les modalités de collaboration.</p></article>
                <article class="info-card"><span class="icon-box"><i class="bi bi-arrow-repeat"></i></span><h3>Un suivi partagé</h3><p>Maintenir une communication régulière et faire le point ensemble sur les actions et leurs résultats.</p></article>
            </div>
            <p class="partnership-note"><strong>Vous représentez une association ou une organisation ?</strong> AJUDN est disponible pour étudier votre proposition et construire un partenariat dans de bonnes conditions, fondé sur le respect mutuel, la transparence et des objectifs partagés au bénéfice de Nianghène.</p>
        </div>
    </section>
    <section class="join" id="contact">
        <div class="container join-inner"><div><h2>La suite s’écrit ensemble.</h2><p>Vous souhaitez découvrir AJUDN et prendre part à la dynamique de Nianghène ?</p></div><a class="button button-light" href="{{ route('login') }}">Accéder à l’espace membre <i class="bi bi-arrow-right"></i></a></div>
    </section>
</main>
<footer><div class="container footer-inner"><span class="footer-brand">AJUDN · Ensemble pour Nianghène</span><span>© {{ date('Y') }} AJUDN. Tous droits réservés.</span><div class="footer-links"><a href="#association">L’association</a><a href="#engagement">Nos valeurs</a><a href="#partenariats">Partenariats</a><a href="{{ route('login') }}">Espace membre</a></div></div></footer>
</body>
</html>
