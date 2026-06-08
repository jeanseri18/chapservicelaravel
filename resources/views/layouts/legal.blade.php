<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Service Chap</title>
    <meta name="description" content="@yield('meta_description')">
    <link rel="icon" type="image/png" href="/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bleu: #2F1E6F;
            --orange: #F24501;
            --cream: #f2f0ea;
            --ink: #14121a;
            --muted: #5a5663;
            --chap-pad-x: clamp(1.5rem, 6vw, 4rem);
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'DM Sans', system-ui, sans-serif;
            color: var(--ink);
            background: var(--cream);
            line-height: 1.65;
        }
        .legal-nav {
            background: var(--bleu);
            padding: 1rem 0;
        }
        .legal-nav .chap-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
            max-width: 1140px;
        }
        .legal-nav a.brand {
            color: #fff;
            text-decoration: none;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.15rem;
        }
        .legal-nav .nav-links a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            margin-left: 1.25rem;
            font-size: 0.9rem;
        }
        .legal-nav .nav-links a:hover { color: var(--orange); }
        .chap-wrap {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding-left: var(--chap-pad-x);
            padding-right: var(--chap-pad-x);
            box-sizing: border-box;
        }
        .legal-main {
            padding: 2.5rem 0 4rem;
        }
        .legal-main h1 {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.75rem, 4vw, 2.25rem);
            margin: 0 0 0.5rem;
            color: var(--bleu);
        }
        .legal-updated {
            color: var(--muted);
            font-size: 0.9rem;
            font-style: italic;
            margin-bottom: 2rem;
        }
        .legal-section {
            margin-bottom: 1.75rem;
        }
        .legal-section h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
            color: var(--bleu);
            margin: 0 0 0.5rem;
        }
        .legal-section p {
            margin: 0;
            white-space: pre-line;
        }
        .legal-foot {
            border-top: 1px solid rgba(47, 30, 111, 0.12);
            padding-top: 1.5rem;
            margin-top: 2rem;
            font-size: 0.9rem;
            color: var(--muted);
        }
        .legal-foot a { color: var(--orange); }
    </style>
</head>
<body>
    <header class="legal-nav">
        <div class="chap-wrap">
            <a href="{{ url('/') }}" class="brand"><i class="fas fa-arrow-left me-2"></i>Service Chap</a>
            <div class="nav-links">
                <a href="{{ route('legal.privacy') }}">Confidentialité</a>
                <a href="{{ route('legal.terms') }}">CGU</a>
            </div>
        </div>
    </header>

    <main class="legal-main">
        <div class="chap-wrap">
            @yield('content')
            <div class="legal-foot">
                <p>
                    <a href="{{ url('/') }}">Retour à l'accueil</a>
                    ·
                    <a href="{{ route('legal.privacy') }}">Politique de confidentialité</a>
                    ·
                    <a href="{{ route('legal.terms') }}">Conditions d'utilisation</a>
                </p>
                <p>&copy; {{ date('Y') }} Service Chap. Tous droits réservés.</p>
            </div>
        </div>
    </main>
</body>
</html>
