@extends('layouts.admin')

@section('content')
<style>
    .page-header-detail {
        background: var(--ink);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        color: white;
        box-shadow: var(--shadow);
    }
    .breadcrumb-custom {
        background: rgba(255, 255, 255, 0.1);
        padding: 10px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
    }
    .breadcrumb-custom a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .breadcrumb-custom a:hover { color: var(--orange); }
    .breadcrumb-custom i { font-size: 11px; }
    .page-header-detail h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .page-header-detail p { opacity: 0.9; margin: 0; font-size: 14px; }
    .header-icon {
        width: 50px; height: 50px; background: rgba(242, 69, 1, 0.2);
        border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-size: 24px; color: var(--orange);
    }
    .btn-back {
        background: rgba(255, 255, 255, 0.15);
        color: white; border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 10px 20px; border-radius: 10px; font-weight: 500; font-size: 14px;
        display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease; text-decoration: none; backdrop-filter: blur(10px);
    }
    .btn-back:hover { background: rgba(255, 255, 255, 0.25); color: white; transform: translateX(-4px); }
    .info-card {
        background: white; border-radius: 16px; padding: 24px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); border: 1px solid #e9ecef;
        transition: all 0.3s ease; margin-bottom: 24px;
    }
    .info-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12); }
    .info-card-header {
        display: flex; align-items: center; gap: 12px; margin-bottom: 20px;
        padding-bottom: 16px; border-bottom: 2px solid #e9ecef;
    }
    .info-card-icon {
        width: 42px; height: 42px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; font-size: 18px;
    }
    .info-card-icon.primary {
        background: rgba(20, 18, 26, 0.08);
        color: var(--ink);
    }
    .info-card-icon.secondary {
        background: rgba(108, 117, 125, 0.12);
        color: #6c757d;
    }
    .info-card-icon.accent {
        background: var(--orange-soft);
        color: var(--orange);
    }
    .info-card-header h3 { margin: 0; font-size: 16px; font-weight: 600; color: var(--ink); }
    .info-item { margin-bottom: 16px; }
    .info-item:last-child { margin-bottom: 0; }
    .info-label {
        font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
        color: #6c757d; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;
    }
    .info-label i { font-size: 11px; }
    .info-value { font-size: 15px; color: var(--ink); font-weight: 500; }
    .info-value.large { font-size: 24px; font-weight: 700; }
    .status-badge-large {
        padding: 10px 20px; border-radius: 25px; font-size: 14px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .status-badge-large.en_attente {
        background: #e69500; color: #212529;
    }
    .status-badge-large.validée {
        background: var(--success); color: white;
    }
    .status-badge-large.refusée {
        background: #c82333; color: white;
    }
    .status-badge-large::before {
        content: ''; width: 8px; height: 8px; border-radius: 50%;
        background: currentColor; animation: pulse 2s infinite;
    }
    .status-badge-large.en_attente::before {
        background: #212529;
    }
    .status-badge-large.validée::before,
    .status-badge-large.refusée::before {
        background: rgba(255, 255, 255, 0.95);
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.9); }
    }
    .prestation-side-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .prestation-side-card .card-header {
        background: linear-gradient(135deg, rgba(20, 18, 26, 0.06) 0%, rgba(242, 69, 1, 0.08) 100%);
        border-bottom: 1px solid #e9ecef;
        padding: 16px 20px;
    }
    .prestation-side-card .card-header h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--ink);
    }
    .prestation-side-card .card-body { padding: 20px; }
</style>
<div class="container-fluid">
    <div class="page-header-detail">
        <div class="breadcrumb-custom">
            <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> Accueil</a>
            <i class="fas fa-angle-right"></i>
            <a href="{{ route('admin.prestations.index') }}">Prestations</a>
            <i class="fas fa-angle-right"></i>
            <span>Détails</span>
        </div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon"><i class="fas fa-concierge-bell"></i></div>
                <div>
                    <h1>Prestation #{{ $prestation->id }}</h1>
                    <p>
                        {{ $prestation->nom_client }}
                        @if($prestation->user)
                            • Compte : {{ $prestation->user->nom }}
                        @endif
                        • {{ $prestation->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.prestations.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon primary">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h3>Informations de la prestation</h3>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-hashtag"></i>
                        Identifiant
                    </div>
                    <div class="info-value">
                        <span class="badge bg-dark rounded-pill px-3 py-2">#{{ $prestation->id }}</span>
                    </div>
                </div>
                @if($prestation->user)
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fas fa-user-circle"></i>
                            Compte client (app)
                        </div>
                        <div class="info-value">{{ $prestation->user->nom }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fas fa-envelope"></i>
                            Email
                        </div>
                        <div class="info-value">{{ $prestation->user->email }}</div>
                    </div>
                    @if(filled($prestation->user->numero))
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-phone"></i>
                                Numéro (profil)
                            </div>
                            <div class="info-value">{{ $prestation->user->numero }}</div>
                        </div>
                    @endif
                @endif
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-user"></i>
                        Nom indiqué sur la commande
                    </div>
                    <div class="info-value large">{{ $prestation->nom_client }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-phone"></i>
                        Numéro de contact (commande)
                    </div>
                    <div class="info-value">{{ $prestation->numero_client }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-concierge-bell"></i>
                        Service
                    </div>
                    <div class="info-value">{{ $prestation->service?->nom ?? '—' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-gift"></i>
                        Offre
                    </div>
                    <div class="info-value">{{ $prestation->serviceOffre?->nom ?? 'Aucune offre' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-euro-sign"></i>
                        Prix
                    </div>
                    <div class="info-value large">{{ chap_money($prestation->prix) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-calculator"></i>
                        Quantité
                    </div>
                    <div class="info-value">{{ $prestation->quantite }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-map-marker-alt"></i>
                        Adresse de livraison
                    </div>
                    <div class="info-value">{{ $prestation->adresse_livraison }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-toggle-on"></i>
                        Statut
                    </div>
                    <div class="info-value">
                        <span class="status-badge-large {{ $prestation->statut }}">
                            @switch($prestation->statut)
                                @case('en_attente')
                                    <i class="fas fa-clock"></i> En attente
                                    @break
                                @case('validée')
                                    <i class="fas fa-check-circle"></i> Validée
                                    @break
                                @case('refusée')
                                    <i class="fas fa-times-circle"></i> Refusée
                                    @break
                                @default
                                    <i class="fas fa-question-circle"></i> {{ $prestation->statut }}
                            @endswitch
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-calendar"></i>
                        Date de création
                    </div>
                    <div class="info-value">{{ $prestation->created_at->format('d/m/Y à H:i') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-clock"></i>
                        Ancienneté
                    </div>
                    <div class="info-value">{{ $prestation->created_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="prestation-side-card">
                <div class="card-header">
                    <h5><i class="fas fa-tasks me-2 text-primary"></i> Traitement</h5>
                </div>
                <div class="card-body">
                    @if($prestation->statut === 'en_attente')
                        <p class="text-muted small mb-3">Valider ou refuser cette demande de prestation.</p>
                        <form action="{{ route('admin.prestations.valider', $prestation) }}" method="post" class="mb-3">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 py-2" onclick="return confirm('Valider cette prestation ?');">
                                <i class="fas fa-check me-1"></i> Valider
                            </button>
                        </form>
                        <form action="{{ route('admin.prestations.refuser', $prestation) }}" method="post">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100 py-2" onclick="return confirm('Refuser cette prestation ?');">
                                <i class="fas fa-times me-1"></i> Refuser
                            </button>
                        </form>
                    @else
                        <div class="info-item mb-0">
                            <div class="info-label">
                                <i class="fas fa-info-circle"></i>
                                Statut actuel
                            </div>
                            <div class="info-value">
                                <span class="status-badge-large {{ $prestation->statut }}">
                                    @switch($prestation->statut)
                                        @case('validée')
                                            <i class="fas fa-check-circle"></i> Validée
                                            @break
                                        @case('refusée')
                                            <i class="fas fa-times-circle"></i> Refusée
                                            @break
                                        @default
                                            <i class="fas fa-question-circle"></i> {{ $prestation->statut }}
                                    @endswitch
                                </span>
                            </div>
                        </div>
                        <p class="text-muted text-center small mb-0 mt-3">Cette prestation a déjà été traitée.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
