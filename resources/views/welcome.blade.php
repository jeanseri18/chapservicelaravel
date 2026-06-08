<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service Chap — Application mobile</title>
    <meta name="description" content="Service Chap — L'application mobile qui rapproche fournisseurs et consommateurs. Commandes, prestations, magasins.">
    <link rel="icon" type="image/png" href="/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            /* Bleu marque #2F1E6F — aligné admin + vitrine */
            --bleu: #2F1E6F;
            --bleu-light: #4335a3;
            --brand-marine: #2F1E6F;
            --hero-panel-bg: linear-gradient(145deg, #3a2b82 0%, #2F1E6F 55%, #231858 100%);
            --orange: #F24501;
            --orange-soft: rgba(242, 69, 1, 0.12);
            --cream: #f2f0ea;
            --cream-dark: #e6e2d8;
            --ink: #14121a;
            --muted: #5a5663;
            --white: #fff;
            --nav-h: 76px;
            /* Marges latérales identiques (remplace le .container Bootstrap) */
            --chap-pad-x: clamp(1.5rem, 6vw, 4rem);
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'DM Sans', system-ui, sans-serif;
            font-optical-sizing: auto;
            color: var(--ink);
            background: var(--cream);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Conteneur page : largeur max + padding gauche/droit strictement égaux */
        .chap-wrap {
            width: 100%;
            max-width: 1140px;
            margin-left: auto;
            margin-right: auto;
            padding-left: var(--chap-pad-x);
            padding-right: var(--chap-pad-x);
            box-sizing: border-box;
        }
        @media (min-width: 1400px) {
            .chap-wrap { max-width: 1320px; }
        }

        ::selection {
            background: var(--orange-soft);
            color: var(--ink);
        }

        h1, h2, h3, h4, h5, .font-display {
            font-family: 'Outfit', system-ui, sans-serif;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* ——— Nav ——— */
        .nav-chap {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            height: var(--nav-h);
            display: flex;
            align-items: center;
            background: rgba(242, 240, 234, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(32, 37, 46, 0.08);
        }
        .nav-chap .chap-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }
        .nav-chap .navbar-brand img { height: 44px; width: auto; }
        .nav-chap .nav-link {
            color: var(--ink) !important;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.45rem 0.9rem !important;
            border-radius: 999px;
            transition: background 0.2s, color 0.2s;
        }
        .nav-chap .nav-link:hover {
            background: rgba(242, 69, 1, 0.08);
            color: var(--ink) !important;
        }
        .navbar-toggler {
            border: 1px solid rgba(32, 37, 46, 0.15);
            padding: 0.4rem 0.55rem;
        }

        /* ——— Hero ——— */
        .hero {
            padding-top: var(--nav-h);
            min-height: min(92vh, 900px);
            display: flex;
            flex-direction: column;
        }
        .hero-grid {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr;
        }
        @media (min-width: 992px) {
            .hero-grid { grid-template-columns: 1.05fr 0.95fr; min-height: calc(100vh - var(--nav-h)); max-height: 880px; }
        }
        .hero-copy {
            padding-top: clamp(2.5rem, 6vw, 5rem);
            padding-bottom: clamp(2.5rem, 6vw, 5rem);
            padding-left: var(--chap-pad-x);
            padding-right: var(--chap-pad-x);
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .hero-copy::before {
            content: "";
            position: absolute;
            top: -20%;
            right: -30%;
            width: 70%;
            height: 80%;
            background: radial-gradient(ellipse, rgba(242, 69, 1, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--orange);
            margin-bottom: 1.25rem;
        }
        .hero-tag i { font-size: 0.65rem; opacity: 0.9; }
        .hero h1 {
            font-size: clamp(2rem, 4.8vw, 3.35rem);
            font-weight: 800;
            line-height: 1.08;
            color: var(--ink);
            margin-bottom: 1.25rem;
            max-width: 16ch;
        }
        .hero h1 em {
            font-style: normal;
            color: var(--orange);
            position: relative;
        }
        .hero h1 em::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0.08em;
            width: 100%;
            height: 0.28em;
            background: var(--orange-soft);
            z-index: -1;
            border-radius: 2px;
        }
        .hero-lead {
            font-size: 1.05rem;
            color: var(--muted);
            max-width: 36rem;
            margin-bottom: 1.75rem;
        }
        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            align-self: flex-start;
            background: var(--orange);
            color: #fff !important;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 0.95rem 1.65rem;
            border-radius: 999px;
            text-decoration: none;
            border: none;
            box-shadow: 0 4px 24px rgba(242, 69, 1, 0.35);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-cta:hover {
            transform: translateY(-2px);
            color: #fff !important;
            box-shadow: 0 8px 32px rgba(242, 69, 1, 0.45);
        }
        .btn-cta-outline {
            background: transparent;
            color: var(--orange) !important;
            border: 2px solid rgba(242, 69, 1, 0.45);
            box-shadow: none;
            margin-left: 0.5rem;
        }
        .btn-cta-outline:hover {
            border-color: var(--orange);
            background: rgba(242, 69, 1, 0.06);
            box-shadow: none;
            transform: translateY(-2px);
        }
        @media (max-width: 575px) {
            .hero-actions { display: flex; flex-direction: column; gap: 0.75rem; align-items: stretch; }
            .btn-cta-outline { margin-left: 0; }
        }

        .hero-panel {
            background: var(--hero-panel-bg);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(2rem, 5vw, 4rem);
            min-height: 320px;
        }
        .hero-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(242, 69, 1, 0.15) 0%, transparent 45%),
                radial-gradient(circle at 80% 70%, rgba(255, 255, 255, 0.06) 0%, transparent 40%);
            pointer-events: none;
        }
        .hero-panel::after {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.35;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }
        .hero-mock {
            position: relative;
            z-index: 1;
            max-width: min(100%, 360px);
            border-radius: 28px;
            padding: 12px;
            background: linear-gradient(145deg, rgba(255,255,255,0.12), rgba(255,255,255,0.02));
            border: 1px solid rgba(255,255,255,0.18);
            box-shadow:
                0 24px 60px rgba(0, 0, 0, 0.35),
                inset 0 1px 0 rgba(255,255,255,0.15);
            transform: rotate(-3deg);
        }
        .hero-mock img {
            width: 100%;
            border-radius: 20px;
            display: block;
            max-height: 504px;
            object-fit: contain;
        }
        .hero-float-label {
            position: absolute;
            bottom: 12%;
            left: 8%;
            z-index: 2;
            background: var(--orange);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.5rem 0.9rem;
            border-radius: 999px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.25);
        }
        @media (max-width: 991px) {
            .hero-mock { transform: rotate(0deg); max-width: 312px; }
            .hero-float-label { left: 50%; transform: translateX(-50%); bottom: 8%; }
        }

        /* ——— Section titles ——— */
        .sec-label {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--orange);
            margin-bottom: 0.6rem;
        }
        .sec-title {
            font-size: clamp(1.75rem, 3.5vw, 2.35rem);
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 0.5rem;
        }
        .sec-sub {
            color: var(--muted);
            font-size: 1.05rem;
            max-width: 36rem;
        }

        /* ——— Inscription ——— */
        .block-signup {
            padding: clamp(4rem, 10vw, 6.5rem) 0;
            background: var(--white);
            position: relative;
        }
        .block-signup::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--cream-dark), transparent);
        }
        .timeline {
            display: grid;
            gap: 1.25rem;
            margin-top: 3rem;
        }
        @media (min-width: 768px) {
            .timeline {
                grid-template-columns: repeat(3, 1fr);
                gap: 0;
                position: relative;
            }
            .timeline::before {
                content: "";
                position: absolute;
                top: 2.25rem;
                left: 12%;
                right: 12%;
                height: 2px;
                background: linear-gradient(90deg, var(--orange), rgba(242, 69, 1, 0.2), var(--orange));
                z-index: 0;
            }
        }
        .step-card {
            position: relative;
            z-index: 1;
            background: var(--cream);
            border-radius: 20px;
            padding: 1.75rem 1.5rem;
            height: 100%;
            border: 1px solid rgba(32, 37, 46, 0.08);
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .step-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
        }
        .step-num {
            width: 3.25rem;
            height: 3.25rem;
            border-radius: 14px;
            background: var(--orange);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.1rem;
            box-shadow: 0 8px 20px rgba(242, 69, 1, 0.35);
        }
        .step-card h3 {
            font-size: 1.1rem;
            margin-bottom: 0.65rem;
            color: var(--ink);
        }
        .step-card > p { color: var(--muted); font-size: 0.92rem; margin-bottom: 1rem; }
        .step-card ul { font-size: 0.86rem; color: var(--muted); margin: 0; }
        .step-card ul li { margin-bottom: 0.45rem; padding-left: 0.15rem; }
        .step-card ul i { color: var(--orange); width: 1.1rem; }

        .cta-strip {
            margin-top: 3rem;
            padding: clamp(2rem, 5vw, 3rem);
            border-radius: 24px;
            background: linear-gradient(135deg, #3a2b85 0%, #2F1E6F 100%);
            color: rgba(255,255,255,0.92);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .cta-strip::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -20%;
            width: 50%;
            height: 200%;
            background: radial-gradient(circle, rgba(242, 69, 1, 0.35) 0%, transparent 55%);
            pointer-events: none;
        }
        .cta-strip h4 {
            font-size: clamp(1.35rem, 2.5vw, 1.75rem);
            color: #fff;
            margin-bottom: 0.5rem;
            position: relative;
        }
        .cta-strip p {
            opacity: 0.88;
            max-width: 32rem;
            margin: 0 auto 1.5rem;
            position: relative;
        }
        .cta-strip .store-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.85rem;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        .cta-strip .btn-store {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: clamp(0.78rem, 2.5vw, 0.95rem);
            padding: 0.75rem 1.1rem;
            border-radius: 999px;
            text-decoration: none;
            transition: transform 0.2s, background 0.2s, box-shadow 0.2s;
            border: 2px solid transparent;
        }
        .cta-strip .btn-store--play {
            background: #fff;
            color: var(--ink) !important;
            box-shadow: 0 8px 28px rgba(0,0,0,0.2);
        }
        .cta-strip .btn-store--play:hover {
            color: var(--ink) !important;
            background: var(--cream);
            transform: translateY(-2px);
        }
        .cta-strip .btn-store--apple {
            background: rgba(255,255,255,0.12);
            color: #fff !important;
            border-color: rgba(255,255,255,0.35);
        }
        .cta-strip .btn-store--apple:hover {
            background: rgba(255,255,255,0.22);
            color: #fff !important;
            transform: translateY(-2px);
        }

        /* ——— Fonctionnalités : grille équilibrée, espacements fixes ——— */
        .block-features {
            --feat-pad-y: 4rem;
            padding-block: var(--feat-pad-y);
            padding-inline: 0;
            background: var(--cream);
        }
        @media (min-width: 768px) {
            .block-features { --feat-pad-y: 5rem; }
        }
        @media (min-width: 1200px) {
            .block-features { --feat-pad-y: 6rem; }
        }
        .block-features .feat-section-head {
            margin: 0 0 2.5rem 0;
            padding: 0;
        }
        @media (min-width: 992px) {
            .block-features .feat-section-head { margin-bottom: 3rem; }
        }
        .block-features .sec-label {
            font-size: 0.864rem;
            margin: 0 0 0.5rem 0;
        }
        .block-features .sec-title {
            font-size: clamp(2.1rem, 4.2vw, 2.82rem);
            margin: 0 0 0.5rem 0;
        }
        .block-features .sec-sub {
            font-size: 1.26rem;
            max-width: 43rem;
            line-height: 1.55;
            margin: 0 auto;
        }
        .feat-block {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.75rem;
            align-items: start;
            margin: 0 0 3rem 0;
            padding: 0;
            position: relative;
        }
        .feat-block:last-child { margin-bottom: 0; }
        @media (min-width: 992px) {
            /* Image ~40 %, texte ~60 % — le texte domine visuellement */
            .feat-block {
                grid-template-columns: minmax(0, 0.4fr) minmax(0, 0.6fr);
                column-gap: 2.5rem;
                row-gap: 0;
                margin-bottom: 4rem;
            }
            .feat-block.feat-reverse {
                grid-template-columns: minmax(0, 0.6fr) minmax(0, 0.4fr);
            }
            .feat-block.feat-reverse .feat-visual { order: 2; }
            .feat-block.feat-reverse .feat-copy { order: 1; }
        }
        .feat-copy {
            position: relative;
            padding: 0;
            min-width: 0;
        }
        .feat-index {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: clamp(2.75rem, 7vw, 4.25rem);
            line-height: 0.9;
            color: rgba(32, 37, 46, 0.09);
            margin: 0 0 0.35rem 0;
            padding: 0;
        }
        .feat-copy h3 {
            font-size: clamp(1.5rem, 2.6vw, 1.85rem);
            color: var(--ink);
            margin: 0 0 0.65rem 0;
        }
        .feat-copy p {
            color: var(--muted);
            margin: 0 0 1rem 0;
            font-size: 1.05rem;
            line-height: 1.62;
        }
        .feat-copy ul {
            margin: 0;
            padding: 0;
        }
        .feat-copy ul li {
            margin: 0 0 0.45rem 0;
            padding: 0;
            font-size: 1.05rem;
            line-height: 1.45;
        }
        .feat-copy ul li:last-child { margin-bottom: 0; }
        .feat-copy ul i { color: var(--orange); width: 1.25rem; flex-shrink: 0; }
        .feat-visual {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            width: 100%;
            margin: 0;
            padding: 0;
        }
        .feat-frame {
            box-sizing: border-box;
            width: 100%;
            max-width: min(406px, 100%);
            border-radius: 26px;
            padding: 16px;
            margin: 0;
            background: var(--white);
            border: 1px solid rgba(32, 37, 46, 0.08);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.06);
        }
        .feat-frame img {
            width: 100%;
            height: auto;
            border-radius: 18px;
            max-height: 374px;
            object-fit: contain;
            display: block;
        }

        /* ——— Testimonials ——— */
        .block-testimonials {
            padding: clamp(4rem, 10vw, 6rem) 0;
            background: linear-gradient(160deg, #35306a 0%, #2F1E6F 55%, #1a1240 100%);
            color: #fff;
            position: relative;
        }
        .block-testimonials .sec-label { color: rgba(255,255,255,0.7); }
        .block-testimonials .sec-title { color: #fff; }
        .block-testimonials .sec-sub { color: rgba(255,255,255,0.75); }

        .quote-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 18px;
            padding: 1.75rem;
            height: 100%;
            backdrop-filter: blur(8px);
            transition: background 0.2s, border-color 0.2s;
        }
        .quote-card:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(242, 69, 1, 0.45);
        }
        .quote-card .quote-ic {
            color: var(--orange);
            font-size: 1.35rem;
            margin-bottom: 0.75rem;
            opacity: 0.95;
        }
        .quote-card .text {
            font-style: normal;
            color: rgba(255,255,255,0.88);
            font-size: 0.95rem;
            line-height: 1.65;
            margin-bottom: 1.25rem;
        }
        .quote-avatar {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--orange);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.75rem;
        }
        .quote-card .name { font-weight: 700; color: #fff; }
        .quote-card .role { font-size: 0.82rem; color: rgba(255,255,255,0.55); font-weight: 500; margin-top: 0.2rem; }

        /* ——— Footer ——— */
        .site-footer {
            background: #0a0a10;
            color: rgba(255,255,255,0.72);
            padding: 3.5rem 0 1.5rem;
            font-size: 0.9rem;
        }
        .site-footer .brand-line {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
            color: #fff;
            margin-bottom: 0.75rem;
        }
        .site-footer h5 {
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.45);
            margin-bottom: 1rem;
        }
        .site-footer a {
            color: rgba(255,255,255,0.72);
            text-decoration: none;
            transition: color 0.15s;
        }
        .site-footer a:hover { color: var(--orange); }
        .site-footer ul li { margin-bottom: 0.5rem; }
        .social-foot a {
            display: inline-flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(255,255,255,0.06);
            color: #fff !important;
            margin-right: 0.5rem;
            transition: background 0.2s, transform 0.2s;
        }
        .social-foot a:hover {
            background: var(--orange);
            transform: translateY(-2px);
        }
        .foot-bottom {
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.08);
            font-size: 0.82rem;
            color: rgba(255,255,255,0.4);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg nav-chap">
        <div class="chap-wrap">
            <a class="navbar-brand py-0" href="#home">
                <img src="/logo.png" alt="Service Chap">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 py-3 py-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#home">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#benefits">Avantages</a></li>
                    <li class="nav-item"><a class="nav-link" href="#app-features">Fonctionnalités</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Témoignages</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header id="home" class="hero">
        <div class="hero-grid">
            <div class="hero-copy" data-aos="fade-up">
                <span class="hero-tag"><i class="fas fa-bolt"></i> Application mobile</span>
                <h1 class="font-display">Gérez vos commandes et prestations <em>en toute simplicité</em></h1>
                <p class="hero-lead">
                    L'application mobile ChapService vous permet de gérer efficacement vos commandes et demandes de prestations. Suivez vos commandes et l’avancement de vos prestations ; le règlement s’effectue directement avec le commerçant ou le prestataire, hors application.
                </p>
                <div class="hero-actions">
                    <a href="#app-features" class="btn-cta">
                        <span>Découvrir l'application</span>
                        <i class="fas fa-arrow-right" style="font-size:0.85em;"></i>
                    </a>
                    <a href="#benefits" class="btn-cta btn-cta-outline d-none d-sm-inline-flex">Comment s'inscrire</a>
                </div>
            </div>
            <div class="hero-panel" data-aos="fade-left" data-aos-delay="100">
                <span class="hero-float-label d-none d-md-inline">Interface fluide</span>
                <div class="hero-mock">
                    <img src="/Accueil (1).png" alt="Application ChapService">
                </div>
            </div>
        </div>
    </header>

    <section id="benefits" class="block-signup">
        <div class="chap-wrap">
            <div class="row justify-content-center text-center text-md-start">
                <div class="col-lg-10 mx-auto text-center" data-aos="fade-up">
                    <p class="sec-label mb-2">Parcours utilisateur</p>
                    <h2 class="sec-title">Comment s'inscrire</h2>
                    <p class="sec-sub mx-auto">3 étapes simples pour accéder à l'application ChapService</p>
                </div>
            </div>
            <div class="timeline">
                <div data-aos="fade-up" data-aos-delay="60">
                    <div class="step-card">
                        <div class="step-num">1</div>
                        <h3>Entrez vos informations</h3>
                        <p>Remplissez le formulaire d'inscription avec vos informations personnelles et professionnelles. C'est rapide et sécurisé.</p>
                        <ul class="list-unstyled mb-0">
                            <li><i class="fas fa-check me-2"></i>Nom et prénom</li>
                            <li><i class="fas fa-check me-2"></i>Email professionnel</li>
                            <li><i class="fas fa-check me-2"></i>Numéro de téléphone</li>
                            <li><i class="fas fa-check me-2"></i>Type d'activité</li>
                        </ul>
                    </div>
                </div>
                <div data-aos="fade-up" data-aos-delay="120">
                    <div class="step-card">
                        <div class="step-num">2</div>
                        <h3>Recevez votre code OTP</h3>
                        <p>Un code de vérification vous sera envoyé par SMS pour sécuriser votre inscription et confirmer votre identité.</p>
                        <ul class="list-unstyled mb-0">
                            <li><i class="fas fa-check me-2"></i>Vérification par SMS</li>
                            <li><i class="fas fa-check me-2"></i>Sécurité renforcée</li>
                            <li><i class="fas fa-check me-2"></i>Code à usage unique</li>
                            <li><i class="fas fa-check me-2"></i>Validation instantanée</li>
                        </ul>
                    </div>
                </div>
                <div data-aos="fade-up" data-aos-delay="180">
                    <div class="step-card">
                        <div class="step-num">3</div>
                        <h3>Connectez-vous à l'app</h3>
                        <p>Une fois votre compte vérifié, téléchargez l'application et connectez-vous avec vos identifiants pour commencer à l'utiliser.</p>
                        <ul class="list-unstyled mb-0">
                            <li><i class="fas fa-check me-2"></i>Téléchargement gratuit</li>
                            <li><i class="fas fa-check me-2"></i>Connexion sécurisée</li>
                            <li><i class="fas fa-check me-2"></i>Accès complet</li>
                            <li><i class="fas fa-check me-2"></i>Support 24/7</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="cta-strip" data-aos="zoom-in" data-aos-delay="80">
                <h4>Téléchargez l'application</h4>
                <p>Disponible sur Google Play et sur l'App Store.</p>
                <div class="store-row">
                    <a href="https://play.google.com/store/apps" class="btn-store btn-store--play" target="_blank" rel="noopener noreferrer" title="Télécharger sur Google Play">
                        <i class="fab fa-google-play" aria-hidden="true"></i>
                        <span>Télécharger sur Google&nbsp;Play</span>
                    </a>
                    <a href="https://apps.apple.com/" class="btn-store btn-store--apple" target="_blank" rel="noopener noreferrer" title="Télécharger sur l'App Store">
                        <i class="fab fa-apple" aria-hidden="true"></i>
                        <span>Télécharger sur l'App&nbsp;Store</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="app-features" class="block-features">
        <div class="chap-wrap">
            <div class="text-center feat-section-head" data-aos="fade-up">
                <p class="sec-label">Au quotidien</p>
                <h2 class="sec-title">Fonctionnalités de l'application</h2>
                <p class="sec-sub mx-auto">Découvrez toutes les fonctionnalités qui transforment votre gestion quotidienne</p>
            </div>

            <div class="feat-block" data-aos="fade-up">
                <div class="feat-visual">
                    <div class="feat-frame"><img src="/Accueil (1).png" alt="Tableau de bord"></div>
                </div>
                <div class="feat-copy">
                    <div class="feat-index">01</div>
                    <h3>Tableau de bord intuitif</h3>
                    <p>Accédez à une vue d'ensemble complète de vos commandes et prestations en un seul coup d'œil. Notre tableau de bord moderne et responsive vous permet de visualiser rapidement toutes vos activités.</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check me-2"></i>Vue d'ensemble en temps réel</li>
                        <li><i class="fas fa-check me-2"></i>Statistiques claires et précises</li>
                        <li><i class="fas fa-check me-2"></i>Accès rapide aux fonctionnalités</li>
                    </ul>
                </div>
            </div>

            <div class="feat-block feat-reverse" data-aos="fade-up">
                <div class="feat-visual">
                    <div class="feat-frame"><img src="/Panier.png" alt="Gestion des commandes"></div>
                </div>
                <div class="feat-copy">
                    <div class="feat-index">02</div>
                    <h3>Gestion des commandes simplifiée</h3>
                    <p>Créez, modifiez et suivez vos commandes en temps réel. Notre système de gestion des commandes vous permet de gagner un temps précieux dans votre quotidien.</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check me-2"></i>Création rapide des commandes</li>
                        <li><i class="fas fa-check me-2"></i>Suivi en temps réel</li>
                        <li><i class="fas fa-check me-2"></i>Historique complet</li>
                    </ul>
                </div>
            </div>

            <div class="feat-block" data-aos="fade-up">
                <div class="feat-visual">
                    <div class="feat-frame"><img src="/Supermarché.png" alt="Suivi des prestations"></div>
                </div>
                <div class="feat-copy">
                    <div class="feat-index">03</div>
                    <h3>Suivi des prestations</h3>
                    <p>Restez informé en temps réel du statut de vos prestations. Recevez des notifications instantanées à chaque étape du processus.</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check me-2"></i>Notifications instantanées</li>
                        <li><i class="fas fa-check me-2"></i>Suivi détaillé des étapes</li>
                        <li><i class="fas fa-check me-2"></i>Validation simplifiée</li>
                    </ul>
                </div>
            </div>

            <div class="feat-block feat-reverse" data-aos="fade-up">
                <div class="feat-visual">
                    <div class="feat-frame"><img src="/Magasins.png" alt="Notifications"></div>
                </div>
                <div class="feat-copy">
                    <div class="feat-index">04</div>
                    <h3>Notifications intelligentes</h3>
                    <p>Ne manquez plus aucune information importante. Notre système de notifications vous alerte uniquement sur les événements essentiels à votre activité.</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check me-2"></i>Alertes personnalisables</li>
                        <li><i class="fas fa-check me-2"></i>Notifications push</li>
                        <li><i class="fas fa-check me-2"></i>Centre de notifications</li>
                    </ul>
                </div>
            </div>

            <div class="feat-block" data-aos="fade-up">
                <div class="feat-visual">
                    <div class="feat-frame"><img src="/Location de véhicules.png" alt="Règlement"></div>
                </div>
                <div class="feat-copy">
                    <div class="feat-index">05</div>
                    <h3>Règlement hors application</h3>
                    <p>Les paiements ne transitent pas par ChapService : vous convenez du mode de règlement (espèces, mobile money, etc.) directement avec le magasin ou le prestataire, en toute transparence.</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check me-2"></i>Pas de carte bancaire dans l’app</li>
                        <li><i class="fas fa-check me-2"></i>Contact et modalités avec le professionnel</li>
                        <li><i class="fas fa-check me-2"></i>Suivi des commandes et prestations dans l’app</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="testimonials" class="block-testimonials">
        <div class="chap-wrap">
            <div class="text-center mb-5" data-aos="fade-up">
                <p class="sec-label">Confiance</p>
                <h2 class="sec-title">Ce que disent nos utilisateurs</h2>
                <p class="sec-sub mx-auto">Les retours de nos utilisateurs de l'application mobile</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="40">
                    <div class="quote-card h-100">
                        <div class="quote-ic"><i class="fas fa-quote-left"></i></div>
                        <p class="text mb-0">« L'application ChapService m'a fait gagner un temps précieux ! Je peux gérer toutes mes commandes et prestations depuis mon téléphone. Interface très intuitive ! »</p>
                        <div class="quote-avatar mt-3">JD</div>
                        <div class="name">Jean Dupont</div>
                        <div class="role">Utilisateur — Gestion des commandes</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="quote-card h-100">
                        <div class="quote-ic"><i class="fas fa-quote-left"></i></div>
                        <p class="text mb-0">« Les notifications en temps réel sont géniales ! Je suis informée immédiatement du statut de mes prestations. L'application a transformé ma façon de travailler. »</p>
                        <div class="quote-avatar mt-3">MB</div>
                        <div class="name">Marie Bernard</div>
                        <div class="role">Utilisatrice — Suivi des prestations</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="160">
                    <div class="quote-card h-100">
                        <div class="quote-ic"><i class="fas fa-quote-left"></i></div>
                        <p class="text mb-0">« J’apprécie de passer mes commandes et suivre mes prestations au même endroit. Le contact avec les pros est simple. Je recommande ! »</p>
                        <div class="quote-avatar mt-3">PL</div>
                        <div class="name">Pierre Lefèvre</div>
                        <div class="role">Utilisateur — Commandes &amp; prestations</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <div class="chap-wrap">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <div class="brand-line"><i class="fas fa-mobile-alt me-2" style="color: var(--orange);"></i> ChapService App</div>
                    <p class="mb-4 pe-lg-3">L'application mobile qui révolutionne la gestion des commandes et prestations pour les professionnels.</p>
                    <div class="social-foot">
                        <a href="#" aria-label="App Store"><i class="fab fa-apple"></i></a>
                        <a href="#" aria-label="Google Play"><i class="fab fa-google-play"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Légal</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('legal.privacy') }}">Politique de confidentialité</a></li>
                        <li><a href="{{ route('legal.terms') }}">Conditions d'utilisation</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Fonctionnalités</h5>
                    <ul class="list-unstyled">
                        <li><a href="#app-features">Gestion des commandes</a></li>
                        <li><a href="#app-features">Demandes de prestation</a></li>
                        <li><a href="#app-features">Règlement avec les pros</a></li>
                        <li><a href="#app-features">Notifications temps réel</a></li>
                        <li><a href="#app-features">Tableau de bord</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-headset me-2 opacity-75"></i> Assistance technique 24/7</li>
                        <li><i class="fas fa-envelope me-2 opacity-75"></i> Contact@servicechap.om</li>
                        <li><i class="fas fa-shield-alt me-2 opacity-75"></i> <a href="{{ route('legal.privacy') }}">Sécurité et confidentialité</a></li>
                    </ul>
                </div>
            </div>
            <div class="foot-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} Service Chap. Tous droits réservés.</span>
                <span>
                    <a href="{{ route('legal.privacy') }}">Confidentialité</a>
                    ·
                    <a href="{{ route('legal.terms') }}">CGU</a>
                </span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 750, easing: 'ease-out-cubic', once: true, offset: 50 });
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                var id = this.getAttribute('href');
                if (id.length > 1) {
                    var t = document.querySelector(id);
                    if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
                }
            });
        });
    </script>
</body>
</html>
