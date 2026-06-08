<link rel="icon" type="image/png" href="/logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Aligné sur resources/views/welcome.blade.php — pas de dégradés, couleurs unifiées */
    :root {
        --bleu: #2F1E6F;
        --bleu-light: #4335a3;
        --brand-marine: #2F1E6F;
        --orange: #F24501;
        --orange-soft: rgba(242, 69, 1, 0.12);
        --cream: #f2f0ea;
        --cream-dark: #e6e2d8;
        --ink: #14121a;
        --muted: #5a5663;
        --white: #ffffff;
        --sidebar-bg: #241854;
        --line: rgba(32, 36, 44, 0.12);
        --shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
        --radius: 14px;
        --radius-lg: 20px;
        --success: #2e7d4a;
        --surface-card: #ffffff;
    }

    .chap-admin-ui,
    .chap-auth-page {
        font-family: 'DM Sans', system-ui, sans-serif;
        color: var(--ink);
        -webkit-font-smoothing: antialiased;
    }

    .chap-admin-ui h1, .chap-admin-ui h2, .chap-admin-ui h3, .chap-admin-ui h4, .chap-admin-ui h5,
    .chap-auth-page h1, .chap-auth-page h2 {
        font-family: 'Outfit', system-ui, sans-serif;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    ::selection {
        background: var(--orange-soft);
        color: var(--ink);
    }

    /* Formulaires admin : deux champs par ligne (réduit la hauteur), pleine largeur si .chap-field-full */
    .chap-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem 1.25rem;
        align-items: start;
    }
    .chap-form-grid > .mb-3,
    .chap-form-grid > .mb-4 {
        margin-bottom: 0 !important;
    }
    .chap-form-grid .chap-field-full {
        grid-column: 1 / -1;
    }
    @media (max-width: 575.98px) {
        .chap-form-grid {
            grid-template-columns: 1fr;
        }
    }
    .chap-form-grid .form-group-modern {
        margin-bottom: 0 !important;
    }
</style>
