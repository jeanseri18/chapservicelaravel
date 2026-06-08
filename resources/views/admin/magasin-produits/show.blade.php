@extends('layouts.admin')

@section('content')
<style>
    .page-header-detail { background: var(--ink); border-radius: 16px; padding: 30px; margin-bottom: 30px; color: white; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12); }
    .breadcrumb-custom { background: rgba(255, 255, 255, 0.1); padding: 10px 16px; border-radius: 8px; margin-bottom: 16px; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; }
    .breadcrumb-custom a { color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s ease; }
    .breadcrumb-custom a:hover { color: var(--orange); }
    .breadcrumb-custom i { font-size: 11px; }
    .page-header-detail h1 { font-size: 28px; font-weight: 700; margin-bottom: 8px; display: flex; align-items: center; gap: 12px; }
    .page-header-detail p { opacity: 0.9; margin: 0; font-size: 14px; }
    .header-icon { width: 50px; height: 50px; background: rgba(242, 69, 1, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: var(--orange); }
    .btn-back { background: rgba(255, 255, 255, 0.15); color: white; border: 1px solid rgba(255, 255, 255, 0.2); padding: 10px 20px; border-radius: 10px; font-weight: 500; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease; text-decoration: none; backdrop-filter: blur(10px); }
    .btn-back:hover { background: rgba(255, 255, 255, 0.25); color: white; transform: translateX(-4px); }
    .info-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); border: 1px solid #e9ecef; transition: all 0.3s ease; margin-bottom: 24px; }
    .info-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12); }
    .info-card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 2px solid #e9ecef; }
    .info-card-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .info-card-icon.primary { background: rgba(20, 18, 26, 0.08); color: var(--ink); }
    .info-card-icon.secondary { background: rgba(108, 117, 125, 0.12); color: #6c757d; }
    .info-card-icon.accent { background: var(--orange-soft); color: var(--orange); }
    .info-card-header h3 { margin: 0; font-size: 16px; font-weight: 600; color: var(--ink); }
    .info-item { margin-bottom: 16px; }
    .info-item:last-child { margin-bottom: 0; }
    .info-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #6c757d; margin-bottom: 6px; display: flex; align-items: center; gap: 6px; }
    .info-label i { font-size: 11px; }
    .info-value { font-size: 15px; color: var(--ink); font-weight: 500; }
    .info-value.large { font-size: 24px; font-weight: 700; }
    .status-badge-large { padding: 10px 20px; border-radius: 25px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }
    .status-badge-large.active { background: var(--success); color: white; }
    .status-badge-large.inactive { background: #6c757d; color: white; }
    .status-badge-large::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: currentColor; animation: pulse 2s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(0.9); } }
</style>
<div class="container-fluid">
    <div class="page-header-detail">
        <div class="breadcrumb-custom">
            <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> Accueil</a>
            <i class="fas fa-angle-right"></i>
            <a href="{{ route('admin.magasin-produits.index') }}">Produits magasin</a>
            <i class="fas fa-angle-right"></i>
            <span>Détails</span>
        </div>
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon"><i class="fas fa-box"></i></div>
                <div>
                    <h1>Produit #{{ $magasinProduit->id }}</h1>
                    <p>{{ $magasinProduit->nom }} • {{ $magasinProduit->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            <a href="{{ route('admin.magasin-produits.index') }}" class="btn-back">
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
                    <h3>Informations du produit</h3>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-hashtag"></i>
                        Identifiant
                    </div>
                    <div class="info-value">
                        <span class="id-badge-large">
                            <i class="fas fa-tag"></i>
                            #{{ $magasinProduit->id }}
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-signature"></i>
                        Nom du produit
                    </div>
                    <div class="info-value large">{{ $magasinProduit->nom }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-building"></i>
                        Magasin
                    </div>
                    <div class="info-value">{{ $magasinProduit->magasin->nom }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-tags"></i>
                        Type de magasin
                    </div>
                    <div class="info-value">{{ $magasinProduit->magasin->typeMagasin->nom }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-dollar-sign"></i>
                        Prix
                    </div>
                    <div class="info-value large">{{ chap_money($magasinProduit->prix) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-boxes"></i>
                        Quantité disponible
                    </div>
                    <div class="info-value">
                        @if($magasinProduit->quantite > 0)
                            <span class="status-badge-large active">
                                <i class="fas fa-check-circle"></i>
                                {{ $magasinProduit->quantite }} en stock
                            </span>
                        @else
                            <span class="status-badge-large inactive">
                                <i class="fas fa-times-circle"></i>
                                Rupture de stock
                            </span>
                        @endif
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-toggle-on"></i>
                        Statut actuel
                    </div>
                    <div class="info-value">
                        <span class="status-badge-large {{ $magasinProduit->statut ? 'active' : 'inactive' }}">
                            <i class="fas fa-{{ $magasinProduit->statut ? 'check-circle' : 'pause-circle' }}"></i>
                            {{ $magasinProduit->statut ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon accent">
                        <i class="fas fa-align-left"></i>
                    </div>
                    <h3>Description détaillée</h3>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-file-alt"></i>
                        Contenu
                    </div>
                    <div class="description-box {{ $magasinProduit->detail ? '' : 'empty' }}">
                        {{ $magasinProduit->detail ?? 'Aucune description disponible pour ce produit.' }}
                    </div>
                </div>
                <div class="stats-mini">
                    <div class="stat-mini-item">
                        <div class="stat-mini-value">
                            {{ $magasinProduit->detail ? str_word_count($magasinProduit->detail) : 0 }}
                        </div>
                        <div class="stat-mini-label">Mots</div>
                    </div>
                    <div class="stat-mini-item">
                        <div class="stat-mini-value">
                            {{ $magasinProduit->detail ? strlen($magasinProduit->detail) : 0 }}
                        </div>
                        <div class="stat-mini-label">Caractères</div>
                    </div>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon secondary">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Historique & Dates</h3>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon created">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Date de création</h4>
                        <p>{{ $magasinProduit->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon updated">
                        <i class="fas fa-sync"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Dernière modification</h4>
                        <p>{{ $magasinProduit->updated_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
                <div class="info-item" style="margin-top: 16px;">
                    <div class="info-label">
                        <i class="fas fa-calendar-check"></i>
                        Ancienneté
                    </div>
                    <div class="info-value">{{ $magasinProduit->created_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon accent">
                        <i class="fas fa-image"></i>
                    </div>
                    <h3>Image du produit</h3>
                </div>
                @if($magasinProduit->image)
                    <img src="{{ $magasinProduit->image }}" alt="{{ $magasinProduit->nom }}" class="img-fluid mb-3" style="border-radius: 12px; max-height: 200px;">
                @else
                    <div class="description-box empty">
                        Aucune image disponible pour ce produit
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5>Actions</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.magasin-produits.destroy', $magasinProduit) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
        </div>
    </div>
</div>
@endsection