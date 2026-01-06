@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="page-header-modern">
        <div class="page-header-left">
            <h1 class="page-title-modern">
                <i class="fas fa-concierge-bell text-primary"></i>
                Détails de la Prestation
            </h1>
            <nav class="breadcrumb-modern">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <span>/</span>
                <a href="{{ route('admin.prestations.index') }}">Prestations</a>
                <span>/</span>
                <span class="active">#{{ $prestation->id }}</span>
            </nav>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.prestations.index') }}" class="btn-modern-secondary">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon primary">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    <h3>Informations de la prestation</h3>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-hashtag"></i>
                        Identifiant
                    </div>
                    <div class="info-value">
                        <span class="id-badge-large">
                            <i class="fas fa-tag"></i>
                            #{{ $prestation->id }}
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-user"></i>
                        Client
                    </div>
                    <div class="info-value large">{{ $prestation->nom_client }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-phone"></i>
                        Numéro de contact
                    </div>
                    <div class="info-value">{{ $prestation->numero_client }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-cogs"></i>
                        Service
                    </div>
                    <div class="info-value">{{ $prestation->service->nom }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-gift"></i>
                        Offre
                    </div>
                    <div class="info-value">{{ $prestation->serviceOffre->nom ?? 'Aucune offre' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-euro-sign"></i>
                        Prix
                    </div>
                    <div class="info-value large">{{ number_format($prestation->prix, 2, ',', ' ') }} €</div>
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
                        Statut actuel
                    </div>
                    <div class="info-value">
                        <span class="status-badge-large {{ $prestation->statut === 'en_attente' ? 'pending' : ($prestation->statut === 'validée' ? 'active' : ($prestation->statut === 'refusée' ? 'inactive' : 'secondary')) }}">
                            <i class="fas fa-{{ $prestation->statut === 'en_attente' ? 'clock' : ($prestation->statut === 'validée' ? 'check-circle' : ($prestation->statut === 'refusée' ? 'times-circle' : 'question-circle')) }}"></i>
                            {{ ucfirst($prestation->statut) }}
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
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon accent">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Actions</h3>
                </div>
                @if($prestation->statut === 'en_attente')
                    <form action="{{ route('admin.prestations.valider', $prestation) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-modern-success btn-block" onclick="return confirm('Valider cette prestation ?')">
                            <i class="fas fa-check"></i> Valider
                        </button>
                    </form>
                    <form action="{{ route('admin.prestations.refuser', $prestation) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-modern-danger btn-block" onclick="return confirm('Refuser cette prestation ?')">
                            <i class="fas fa-times"></i> Refuser
                        </button>
                    </form>
                @else
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fas fa-info-circle"></i>
                            Statut actuel
                        </div>
                        <div class="info-value">
                            <span class="status-badge-large {{ $prestation->statut === 'en_attente' ? 'pending' : ($prestation->statut === 'validée' ? 'active' : ($prestation->statut === 'refusée' ? 'inactive' : 'secondary')) }}">
                                <i class="fas fa-{{ $prestation->statut === 'en_attente' ? 'clock' : ($prestation->statut === 'validée' ? 'check-circle' : ($prestation->statut === 'refusée' ? 'times-circle' : 'question-circle')) }}"></i>
                                {{ ucfirst($prestation->statut) }}
                            </span>
                        </div>
                    </div>
                    <p class="text-muted text-center">Aucune action disponible pour cette prestation.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection