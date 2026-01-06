@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="page-header-modern">
        <div class="page-header-left">
            <h1 class="page-title-modern">
                <i class="fas fa-credit-card text-primary"></i>
                Détails du Paiement
            </h1>
            <nav class="breadcrumb-modern">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <span>/</span>
                <a href="{{ route('admin.paiements.index') }}">Paiements</a>
                <span>/</span>
                <span class="active">#{{ $paiement->id }}</span>
            </nav>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.paiements.index') }}" class="btn-modern-secondary">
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
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h3>Informations du paiement</h3>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-hashtag"></i>
                        Identifiant du paiement
                    </div>
                    <div class="info-value">
                        <span class="id-badge-large">
                            <i class="fas fa-tag"></i>
                            #{{ $paiement->id }}
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-user"></i>
                        Utilisateur
                    </div>
                    <div class="info-value large">{{ $paiement->user->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-envelope"></i>
                        Email
                    </div>
                    <div class="info-value">{{ $paiement->user->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-phone"></i>
                        Téléphone
                    </div>
                    <div class="info-value">{{ $paiement->user->telephone }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-list"></i>
                        Type de paiement
                    </div>
                    <div class="info-value">{{ ucfirst($paiement->type_paiement) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-dollar-sign"></i>
                        Montant du paiement
                    </div>
                    <div class="info-value large">{{ number_format($paiement->montant, 2) }} FCFA</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-credit-card"></i>
                        Méthode de paiement
                    </div>
                    <div class="info-value">
                        <span class="status-badge-large accent">
                            <i class="fas fa-{{ $paiement->methode_paiement == 'espece' ? 'money-bill-wave' : ($paiement->methode_paiement == 'carte' ? 'credit-card' : 'mobile-alt') }}"></i>
                            {{ ucfirst($paiement->methode_paiement) }}
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-hashtag"></i>
                        Référence
                    </div>
                    <div class="info-value">{{ $paiement->reference ?? 'Aucune référence' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-toggle-on"></i>
                        Statut actuel
                    </div>
                    <div class="info-value">
                        <span class="status-badge-large {{ $paiement->statut == 'validé' ? 'active' : ($paiement->statut == 'en_attente' ? 'pending' : ($paiement->statut == 'refusé' ? 'inactive' : 'info')) }}">
                            <i class="fas fa-{{ $paiement->statut == 'validé' ? 'check-circle' : ($paiement->statut == 'en_attente' ? 'clock' : ($paiement->statut == 'refusé' ? 'times-circle' : 'undo')) }}"></i>
                            {{ $paiement->statut == 'validé' ? 'Validé' : ($paiement->statut == 'en_attente' ? 'En attente' : ($paiement->statut == 'refusé' ? 'Refusé' : 'Remboursé')) }}
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-calendar"></i>
                        Date du paiement
                    </div>
                    <div class="info-value">{{ $paiement->created_at->format('d/m/Y à H:i') }}</div>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon secondary">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Historique du paiement</h3>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon created">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Date de création</h4>
                        <p>{{ $paiement->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon updated">
                        <i class="fas fa-sync"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Dernière modification</h4>
                        <p>{{ $paiement->updated_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
                <div class="info-item" style="margin-top: 16px;">
                    <div class="info-label">
                        <i class="fas fa-calendar-check"></i>
                        Ancienneté
                    </div>
                    <div class="info-value">{{ $paiement->created_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon accent">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h3>Gestion du statut</h3>
                </div>
                <form action="{{ route('admin.paiements.updateStatus', $paiement) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fas fa-exchange-alt"></i>
                            Nouveau statut
                        </div>
                        <div class="info-value">
                            <select class="form-control-modern" id="statut" name="statut" required>
                                <option value="en_attente" {{ $paiement->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="validé" {{ $paiement->statut == 'validé' ? 'selected' : '' }}>Validé</option>
                                <option value="refusé" {{ $paiement->statut == 'refusé' ? 'selected' : '' }}>Refusé</option>
                                <option value="remboursé" {{ $paiement->statut == 'remboursé' ? 'selected' : '' }}>Remboursé</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fas fa-info-circle"></i>
                            Statut actuel
                        </div>
                        <div class="info-value">
                            <span class="status-badge-large {{ $paiement->statut == 'validé' ? 'active' : ($paiement->statut == 'en_attente' ? 'pending' : ($paiement->statut == 'refusé' ? 'inactive' : 'info')) }}">
                                <i class="fas fa-{{ $paiement->statut == 'validé' ? 'check-circle' : ($paiement->statut == 'en_attente' ? 'clock' : ($paiement->statut == 'refusé' ? 'times-circle' : 'undo')) }}"></i>
                                {{ $paiement->statut == 'validé' ? 'Validé' : ($paiement->statut == 'en_attente' ? 'En attente' : ($paiement->statut == 'refusé' ? 'Refusé' : 'Remboursé')) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="form-actions-modern">
                        <button type="submit" class="btn-modern-primary">
                            <i class="fas fa-save"></i>
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection