<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ChapService - Application Mobile de Gestion</title>
    <meta name="description" content="ChapService - L'application mobile qui révolutionne la gestion des commandes et prestations pour les professionnels.">
    <meta name="keywords" content="application mobile, gestion des commandes, gestion des prestations, ChapService app">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/logo.png">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    
    
    <style>
        :root {
            --primary-color: #2F1E6F;
            --primary-dark: #1a1054;
            --secondary-color: #4a3a9f;
            --accent-color: #F75508;
            --accent-light: #ff8533;
            --text-dark: #2d3748;
            --text-light: #718096;
            --bg-light: #f7fafc;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
            --shadow-hover: 0 20px 40px rgba(0,0,0,0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--primary-color) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-link {
            font-weight: 500;
            color: var(--text-dark) !important;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            transition: all 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
            left: 0;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: var(--shadow);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
            color: white;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="1" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-outline-light {
            border: 2px solid rgba(255, 255, 255, 0.5);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-outline-light:hover {
            background: white;
            color: var(--primary-color);
            border-color: white;
        }

        .hero-image {
            position: relative;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Services Section */
        .services {
            padding: 100px 0;
            background: var(--bg-light);
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.2rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .service-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .service-card p {
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }

        .service-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: white;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 3rem;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-right: 1.5rem;
            flex-shrink: 0;
        }

        .feature-content h3 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .feature-content p {
            color: var(--text-light);
            margin: 0;
        }

        /* Gallery Section */
        .gallery {
            padding: 100px 0;
            background: var(--bg-light);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .gallery-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 250px;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8));
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay h4 {
            color: white;
            font-size: 1.3rem;
            font-weight: 700;
            text-align: center;
        }

        /* Testimonials Section */
        .testimonials {
            padding: 100px 0;
            background: white;
        }

        .testimonial-card {
            background: var(--bg-light);
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 100%;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .testimonial-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            font-weight: 700;
        }

        .testimonial-text {
            font-style: italic;
            color: var(--text-light);
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }

        .testimonial-name {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .testimonial-role {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Contact Section */
        .contact {
            padding: 100px 0;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
        }
        
        /* Alert Styles */
        .alert {
            border-radius: 15px;
            border: none;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }
        
        .alert .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .contact .section-title h2,
        .contact .section-title p {
            color: white;
        }

        .contact-form {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            padding: 1rem;
            color: white;
            font-size: 1rem;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: none;
            color: white;
        }

        .contact-info {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .contact-content h4 {
            margin: 0 0 0.5rem 0;
            font-weight: 600;
        }

        .contact-content p {
            margin: 0;
            opacity: 0.9;
        }

        /* Footer */
        .footer {
            background: var(--text-dark);
            color: white;
            padding: 3rem 0 2rem;
        }

        .footer h5 {
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }

        .footer a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: white;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .section-title h2 {
                font-size: 2.2rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-primary-custom,
            .btn-outline-light {
                width: 100%;
                max-width: 300px;
                text-align: center;
            }
        }

        /* Zigzag Features Section */
        .features .row {
            margin-bottom: 4rem;
        }
        
        .features .row:last-child {
            margin-bottom: 0;
        }
        
        .feature-content h3 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }
        
        .feature-content p {
            font-size: 1.1rem;
            color: var(--text-light);
            line-height: 1.8;
            margin-bottom: 2rem;
        }
        
        .feature-content ul li {
            font-size: 1rem;
            color: var(--text-dark);
            margin-bottom: 0.8rem;
        }
        
        .features img {
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .features img:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        /* Responsive for zigzag layout */
        @media (max-width: 991px) {
            .features .row {
                text-align: center;
                margin-bottom: 3rem;
            }
            
            .feature-content {
                padding: 2rem 1rem !important;
            }
            
            .features img {
                margin-bottom: 2rem;
                max-width: 80%;
            }
            
            .features .order-lg-1 {
                order: 2 !important;
            }
            
            .features .order-lg-2 {
                order: 1 !important;
            }
        }

        /* Scroll animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">
                  <img src="/logo.png" alt="ChapService" style="height: 60px; margin-right: 10px;">
              </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#home">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#benefits">Avantages</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#app-features">Fonctionnalités</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#testimonials">Témoignages</a>
                        </li>

                      
                    </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6 hero-content" data-aos="fade-right">
                    <h1>Gérez vos commandes et prestations <br><span style="color: var(--accent-color);">en toute simplicité</span></h1>
                    <p>L'application mobile ChapService vous permet de gérer efficacement vos commandes et demandes de prestations. Suivez vos commandes, validez vos prestations, et gérez vos paiements en un clic.</p>
                    <div class="hero-buttons">
                        <a href="#app-features" class="btn btn-primary-custom">Découvrir l'application</a>
                    </div>
                </div>
                <div class="col-lg-6 hero-image" data-aos="fade-left">
                    <div class="text-center">
                        <img src="/Accueil (1).png" alt="Application ChapService" style="max-width: 100%; height: auto; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                    </div>
                </div>
            </div>
        </div>
    </section>

   
    <!-- Inscription Process Section -->
    <section id="benefits" class="services">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Comment S'inscrire</h2>
                <p>3 étapes simples pour accéder à l'application ChapService</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto mb-4">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <h3>1. Entrez Vos Informations</h3>
                        <p>Remplissez le formulaire d'inscription avec vos informations personnelles et professionnelles. C'est rapide et sécurisé.</p>
                        <ul class="list-unstyled mt-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Nom et prénom</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Email professionnel</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Numéro de téléphone</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Type d'activité</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto mb-4">
                            <i class="fas fa-sms"></i>
                        </div>
                        <h3>2. Recevez Votre Code OTP</h3>
                        <p>Un code de vérification vous sera envoyé par SMS pour sécuriser votre inscription et confirmer votre identité.</p>
                        <ul class="list-unstyled mt-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Vérification par SMS</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Sécurité renforcée</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Code à usage unique</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Validation instantanée</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto mb-4">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3>3. Connectez-vous à l'App</h3>
                        <p>Une fois votre compte vérifié, téléchargez l'application et connectez-vous avec vos identifiants pour commencer à l'utiliser.</p>
                        <ul class="list-unstyled mt-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Téléchargement gratuit</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Connexion sécurisée</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Accès complet</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Support 24/7</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-12 text-center" data-aos="fade-up">
                    <div class="p-4 bg-light rounded-3">
                        <h4 class="mb-3">Prêt à vous inscrire ?</h4>
                        <p class="mb-4">Rejoignez des milliers d'utilisateurs qui utilisent déjà ChapService pour gérer leurs commandes et prestations.</p>
                        <a href="{{ route('login') }}" class="btn btn-primary-custom btn-lg">
                            <i class="fas fa-rocket me-2"></i>Commencer l'inscription
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- App Features Section -->
    <section id="app-features" class="features">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Fonctionnalités de l'Application</h2>
                <p>Découvrez toutes les fonctionnalités qui transforment votre gestion quotidienne</p>
            </div>
            
            <!-- Row 1: Image left, text right -->
            <div class="row align-items-center mb-5" data-aos="fade-up">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="/Accueil (1).png" alt="Tableau de bord" class="img-fluid rounded-3 shadow-lg">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="feature-content ps-lg-5">
                        <h3 class="mb-3">Tableau de Bord Intuitif</h3>
                        <p class="mb-4">Accédez à une vue d'ensemble complète de vos commandes et prestations en un seul coup d'œil. Notre tableau de bord moderne et responsive vous permet de visualiser rapidement toutes vos activités.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Vue d'ensemble en temps réel</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Statistiques claires et précises</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Accès rapide aux fonctionnalités</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Row 2: Text left, image right -->
            <div class="row align-items-center mb-5" data-aos="fade-up">
                <div class="col-lg-6 order-lg-1 order-2" data-aos="fade-right">
                    <div class="feature-content pe-lg-5">
                        <h3 class="mb-3">Gestion des Commandes Simplifiée</h3>
                        <p class="mb-4">Créez, modifiez et suivez vos commandes en temps réel. Notre système de gestion des commandes vous permet de gagner un temps précieux dans votre quotidien.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Création rapide des commandes</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Suivi en temps réel</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Historique complet</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-2 order-1" data-aos="fade-left">
                    <img src="/Panier.png" alt="Gestion des commandes" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
            
            <!-- Row 3: Image left, text right -->
            <div class="row align-items-center mb-5" data-aos="fade-up">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="/Supermarché.png" alt="Suivi des prestations" class="img-fluid rounded-3 shadow-lg">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="feature-content ps-lg-5">
                        <h3 class="mb-3">Suivi des Prestations</h3>
                        <p class="mb-4">Restez informé en temps réel du statut de vos prestations. Recevez des notifications instantanées à chaque étape du processus.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Notifications instantanées</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Suivi détaillé des étapes</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Validation simplifiée</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Row 4: Text left, image right -->
            <div class="row align-items-center mb-5" data-aos="fade-up">
                <div class="col-lg-6 order-lg-1 order-2" data-aos="fade-right">
                    <div class="feature-content pe-lg-5">
                        <h3 class="mb-3">Notifications Intelligentes</h3>
                        <p class="mb-4">Ne manquez plus aucune information importante. Notre système de notifications vous alerte uniquement sur les événements essentiels à votre activité.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Alertes personnalisables</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Notifications push</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Centre de notifications</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-2 order-1" data-aos="fade-left">
                    <img src="/Magasins.png" alt="Notifications" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
            
            <!-- Row 5: Image left, text right -->
            <div class="row align-items-center" data-aos="fade-up">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="/Location de véhicules.png" alt="Paiements" class="img-fluid rounded-3 shadow-lg">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="feature-content ps-lg-5">
                        <h3 class="mb-3">Paiements Sécurisés</h3>
                        <p class="mb-4">Effectuez vos paiements en toute sécurité directement depuis l'application. Notre système de paiement intégré garantit la protection de vos transactions.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Paiement sécurisé</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Multiple modes de paiement</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Historique des transactions</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- App Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Ce Que Disent Nos Utilisateurs</h2>
                <p>Les retours de nos utilisateurs de l'application mobile</p>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">JD</div>
                        <div class="testimonial-text">
                            "L'application ChapService m'a fait gagner un temps précieux ! Je peux gérer toutes mes commandes et prestations depuis mon téléphone. Interface très intuitive !"
                        </div>
                        <div class="testimonial-name">Jean Dupont</div>
                        <div class="testimonial-role">Utilisateur - Gestion des commandes</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">MB</div>
                        <div class="testimonial-text">
                            "Les notifications en temps réel sont géniales ! Je suis informée immédiatement du statut de mes prestations. L'application a transformé ma façon de travailler."
                        </div>
                        <div class="testimonial-name">Marie Bernard</div>
                        <div class="testimonial-role">Utilisatrice - Suivi des prestations</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">PL</div>
                        <div class="testimonial-text">
                            "La gestion des paiements depuis l'application est un vrai plus. Rapide, sécurisé et pratique. Je recommande vivement cette application !"
                        </div>
                        <div class="testimonial-name">Pierre Lefèvre</div>
                        <div class="testimonial-role">Utilisateur - Paiements mobiles</div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-mobile-alt"></i> ChapService App</h5>
                    <p>L'application mobile qui révolutionne la gestion des commandes et prestations pour les professionnels.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-apple"></i></a>
                        <a href="#"><i class="fab fa-google-play"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5>Fonctionnalités</h5>
                    <ul class="list-unstyled">
                        <li><a href="#features">Gestion des commandes</a></li>
                        <li><a href="#features">Demandes de prestation</a></li>
                        <li><a href="#features">Paiements sécurisés</a></li>
                        <li><a href="#features">Notifications temps réel</a></li>
                        <li><a href="#features">Tableau de bord</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Ressources</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Support technique</a></li>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">API</a></li>
                        <li><a href="#">Tarifs</a></li>

                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-headset"></i> Assistance technique 24/7</li>
                        <li><i class="fas fa-envelope"></i> support@chapservice.fr</li>
                        <li><i class="fas fa-shield-alt"></i> Sécurité et confidentialité</li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.2); margin: 2rem 0;">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2024 ChapService App. Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>Conçu avec <i class="fas fa-heart" style="color: var(--accent-color);"></i> par ChapService</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
            }
        });



        // Add fade-in animation to elements
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>
