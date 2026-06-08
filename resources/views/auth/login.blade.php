<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin — ChapService</title>
    @include('layouts.partials.chap-admin-head')
    <style>
        .chap-auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--cream);
        }

        .auth-split {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr;
            min-height: 100vh;
        }

        @media (min-width: 900px) {
            .auth-split {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
            }
        }

        .auth-brand {
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .auth-brand::before {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--orange-soft);
            pointer-events: none;
        }

        .auth-brand::after {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.4;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .auth-brand-inner {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 22rem;
        }

        .auth-brand-inner img {
            height: 56px;
            width: auto;
            border-radius: 14px;
            margin-bottom: 1.25rem;
        }

        .auth-brand-inner h2 {
            color: #fff;
            font-size: clamp(1.5rem, 3vw, 1.85rem);
            font-weight: 800;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .auth-brand-inner p {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.95rem;
            line-height: 1.55;
        }

        .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(1.5rem, 4vw, 3rem);
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: clamp(1.75rem, 4vw, 2.5rem);
            box-shadow: var(--shadow);
        }

        .login-card h1 {
            color: var(--ink);
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 0.35rem;
        }

        .login-card .subtitle {
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.15rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.35rem;
            color: var(--ink);
            font-weight: 600;
            font-size: 0.875rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem 0.9rem;
            border: 1px solid var(--cream-dark);
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: rgba(1, 15, 106, 0.35);
            box-shadow: 0 0 0 3px rgba(1, 15, 106, 0.08);
        }

        .error-message {
            background: rgba(220, 53, 69, 0.1);
            color: #b02a37;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.15rem;
            font-size: 0.875rem;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .login-button {
            width: 100%;
            padding: 0.85rem 1rem;
            background: var(--orange);
            color: #fff !important;
            border: none;
            border-radius: 999px;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 18px rgba(242, 69, 1, 0.35);
        }

        .login-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 22px rgba(242, 69, 1, 0.42);
        }

        @media (max-width: 899px) {
            .auth-brand { min-height: 200px; }
        }
    </style>
</head>
<body class="chap-auth-page">
    <div class="auth-split">
        <div class="auth-brand">
            <div class="auth-brand-inner">
                <img src="/logo.png" alt="ChapService">
                <h2>Espace administration</h2>
                <p>Gérez services, magasins, commandes et prestations au même style que l’app ChapService.</p>
            </div>
        </div>
        <div class="auth-panel">
            <div class="login-card">
                <h1>Connexion</h1>
                <p class="subtitle">Identifiants administrateur</p>

                @if ($errors->any())
                    <div class="error-message">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    </div>

                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                    </div>

                    <button type="submit" class="login-button">
                        Se connecter
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
