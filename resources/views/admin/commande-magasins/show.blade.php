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
    .status-badge-large.en_cours {
        background: #17a2b8; color: white;
    }
    .status-badge-large.livrée {
        background: var(--success); color: white;
    }
    .status-badge-large.annulée {
        background: #c82333; color: white;
    }
    .status-badge-large::before {
        content: ''; width: 8px; height: 8px; border-radius: 50%;
        background: currentColor; animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.9); }
    }
</style>
<div class="container-fluid">
    <div class="page-header-detail">
        <div class="breadcrumb-custom">
            <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> Accueil</a>
            <i class="fas fa-angle-right"></i>
            <a href="{{ route('admin.commandes-magasin.index') }}">Commandes magasins</a>
            <i class="fas fa-angle-right"></i>
            <span>Détails</span>
        </div>
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon"><i class="fas fa-shopping-cart"></i></div>
                <div>
                    <h1>Commande #{{ $commandeMagasin->id }}</h1>
                    <p>Client: {{ $commandeMagasin->user->name }} • {{ $commandeMagasin->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            <a href="{{ route('admin.commandes-magasin.index') }}" class="btn-back">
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
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h3>Informations de la commande</h3>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-user"></i>
                        Client
                    </div>
                    <div class="info-value">{{ $commandeMagasin->user->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-envelope"></i>
                        Email
                    </div>
                    <div class="info-value">{{ $commandeMagasin->user->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-phone"></i>
                        Téléphone
                    </div>
                    <div class="info-value">{{ $commandeMagasin->user->telephone }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-store"></i>
                        Magasin(s)
                    </div>
                    <div class="info-value">{{ $commandeMagasin->resumeMagasins() }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-cubes"></i>
                        Quantité totale d’articles
                    </div>
                    <div class="info-value">{{ $commandeMagasin->total_produits }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-dollar-sign"></i>
                        Montant total
                    </div>
                    <div class="info-value large">{{ chap_money($commandeMagasin->prix_total) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-map-marker-alt"></i>
                        Adresse de livraison
                    </div>
                    <div class="info-value">{{ $commandeMagasin->adresse_livraison }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-info-circle"></i>
                        Statut actuel
                    </div>
                    <div class="info-value">
                        <span class="status-badge-large {{ $commandeMagasin->statut }}">
                            @switch($commandeMagasin->statut)
                                @case('en_attente')
                                    <i class="fas fa-clock"></i>En attente
                                    @break
                                @case('en_cours')
                                    <i class="fas fa-sync"></i>En cours
                                    @break
                                @case('livrée')
                                    <i class="fas fa-check-circle"></i>Livrée
                                    @break
                                @case('annulée')
                                    <i class="fas fa-times-circle"></i>Annulée
                                    @break
                                @default
                                    <i class="fas fa-question-circle"></i>{{ $commandeMagasin->statut }}
                            @endswitch
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-calendar"></i>
                        Date de commande
                    </div>
                    <div class="info-value">{{ $commandeMagasin->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-clock"></i>
                        Ancienneté
                    </div>
                    <div class="info-value">{{ $commandeMagasin->created_at->diffForHumans() }}</div>
                </div>
            </div>

            @if($commandeMagasin->commandeLignes->count() > 0)
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon accent">
                            <i class="fas fa-list"></i>
                        </div>
                        <h3>Lignes de commande</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Magasin</th>
                                    <th>Produit</th>
                                    <th>Qté</th>
                                    <th>Prix unitaire</th>
                                    <th>Sous-total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commandeMagasin->commandeLignes as $ligne)
                                    <tr>
                                        <td>{{ $ligne->produit?->magasin?->nom ?? '—' }}</td>
                                        <td>{{ $ligne->produit?->nom ?? '—' }}</td>
                                        <td>{{ $ligne->quantite }}</td>
                                        <td>{{ chap_money($ligne->prix_unitaire) }}</td>
                                        <td>{{ chap_money($ligne->quantite * $ligne->prix_unitaire) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Changer le statut</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.commandes-magasin.updateStatus', $commandeMagasin) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="statut" class="form-label">Nouveau statut</label>
                            <select class="form-control" id="statut" name="statut" required>
                                <option value="en_attente" {{ $commandeMagasin->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="en_cours" {{ $commandeMagasin->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="livrée" {{ $commandeMagasin->statut == 'livrée' ? 'selected' : '' }}>Livrée</option>
                                <option value="annulée" {{ $commandeMagasin->statut == 'annulée' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection