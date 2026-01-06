@extends('layouts.admin')

@section('content')
<style>
    .page-header-detail {
        background: linear-gradient(135deg, #2F1E6F 0%, #1a0f3d 100%);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        color: white;
        box-shadow: 0 10px 30px rgba(47, 30, 111, 0.2);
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
    .breadcrumb-custom a:hover { color: #F75508; }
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
        width: 50px; height: 50px; background: rgba(247, 85, 8, 0.2);
        border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-size: 24px; color: #F75508;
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
        background: linear-gradient(135deg, rgba(47, 30, 111, 0.1) 0%, rgba(47, 30, 111, 0.05) 100%);
        color: #2F1E6F;
    }
    .info-card-icon.secondary {
        background: linear-gradient(135deg, rgba(108, 117, 125, 0.1) 0%, rgba(108, 117, 125, 0.05) 100%);
        color: #6c757d;
    }
    .info-card-icon.accent {
        background: linear-gradient(135deg, rgba(247, 85, 8, 0.1) 0%, rgba(247, 85, 8, 0.05) 100%);
        color: #F75508;
    }
    .info-card-header h3 { margin: 0; font-size: 16px; font-weight: 600; color: #2F1E6F; }
    .info-item { margin-bottom: 16px; }
    .info-item:last-child { margin-bottom: 0; }
    .info-label {
        font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
        color: #6c757d; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;
    }
    .info-label i { font-size: 11px; }
    .info-value { font-size: 15px; color: #2F1E6F; font-weight: 500; }
    .info-value.large { font-size: 24px; font-weight: 700; }
    .status-badge-large {
        padding: 10px 20px; border-radius: 25px; font-size: 14px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .status-badge-large.en_attente {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); color: #212529;
    }
    .status-badge-large.en_cours {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); color: white;
    }
    .status-badge-large.livrée {
        background: linear-gradient(135deg, #28a745 0%, #20873a 100%); color: white;
    }
    .status-badge-large.annulée {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white;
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
            <a href="{{ route('admin.commande-magasins.index') }}">Commandes magasins</a>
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
            <a href="{{ route('admin.commande-magasins.index') }}" class="btn-back">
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
                        <i class="fas fa-box"></i>
                        Produit
                    </div>
                    <div class="info-value">{{ $commandeMagasin->magasinProduit->nom }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-calculator"></i>
                        Quantité
                    </div>
                    <div class="info-value">{{ $commandeMagasin->quantite }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-tag"></i>
                        Prix unitaire
                    </div>
                    <div class="info-value">{{ number_format($commandeMagasin->magasinProduit->prix, 2) }} FCFA</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-dollar-sign"></i>
                        Prix total
                    </div>
                    <div class="info-value large">{{ number_format($commandeMagasin->prix_total, 2) }} FCFA</div>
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
                        <tr>
                            <td><strong>Client:</strong></td>
                            <td>{{ $commandeMagasin->user->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $commandeMagasin->user->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Téléphone:</strong></td>
                            <td>{{ $commandeMagasin->user->telephone }}</td>
                        </tr>
                        <tr>
                            <td><strong>Produit:</strong></td>
                            <td>{{ $commandeMagasin->magasinProduit->nom }}</td>
                        </tr>
                        <tr>
                            <td><strong>Quantité:</strong></td>
                            <td>{{ $commandeMagasin->quantite }}</td>
                        </tr>
                        <tr>
                            <td><strong>Prix unitaire:</strong></td>
                            <td>{{ number_format($commandeMagasin->magasinProduit->prix, 2) }} FCFA</td>
                        </tr>
                        <tr>
                            <td><strong>Prix total:</strong></td>
                            <td><strong>{{ number_format($commandeMagasin->prix_total, 2) }} FCFA</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Adresse de livraison:</strong></td>
                            <td>{{ $commandeMagasin->adresse_livraison }}</td>
                        </tr>
                        <tr>
                            <td><strong>Statut actuel:</strong></td>
                            <td>
                                @switch($commandeMagasin->statut)
                                    @case('en_attente')
                                        <span class="badge bg-warning">En attente</span>
                                        @break
                                    @case('en_cours')
                                        <span class="badge bg-info">En cours</span>
                                        @break
                                    @case('livrée')
                                        <span class="badge bg-success">Livrée</span>
                                        @break
                                    @case('annulée')
                                        <span class="badge bg-danger">Annulée</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ $commandeMagasin->statut }}</span>
                                @endswitch
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Date de commande:</strong></td>
                            <td>{{ $commandeMagasin->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($commandeMagasin->commandeLignes->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Détails supplémentaires</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Prix</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commandeMagasin->commandeLignes as $ligne)
                                    <tr>
                                        <td>{{ $ligne->magasinProduit->nom }}</td>
                                        <td>{{ $ligne->quantite }}</td>
                                        <td>{{ number_format($ligne->prix, 2) }} FCFA</td>
                                        <td>{{ number_format($ligne->total, 2) }} FCFA</td>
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
                    <form action="{{ route('admin.commande-magasins.updateStatus', $commandeMagasin) }}" method="POST">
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