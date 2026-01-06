@extends('layouts.admin')

@section('content')
<style>
        .page-header-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .page-title-modern {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .page-title-modern i {
            font-size: 2rem;
            opacity: 0.9;
        }

        .breadcrumb-modern {
            background: transparent;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-modern .breadcrumb-item a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb-modern .breadcrumb-item a:hover {
            color: white;
        }

        .breadcrumb-modern .breadcrumb-item.active {
            color: white;
            font-weight: 600;
        }

        .breadcrumb-modern .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255,255,255,0.6);
        }

        .btn-modern-warning {
            background: linear-gradient(135deg, #ff9a56 0%, #ff6b35 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 154, 86, 0.3);
        }

        .btn-modern-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 154, 86, 0.4);
            color: white;
        }

        .btn-modern-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }

        .btn-modern-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
            color: white;
        }

        .btn-modern-danger {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
            width: 100%;
        }

        .btn-modern-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
            color: white;
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            overflow: hidden;
            border: 1px solid #e9ecef;
        }

        .info-card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 1.5rem;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .info-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .info-card-icon.primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .info-card-icon.accent {
            background: linear-gradient(135deg, #ff9a56 0%, #ff6b35 100%);
        }

        .info-card-icon.secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        }

        .info-card-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            color: #495057;
        }

        .info-item {
            padding: 1.5rem;
            border-bottom: 1px solid #f1f3f4;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: #495057;
            font-weight: 500;
        }

        .info-value.large {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .id-badge-large {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }

        .status-badge-large {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .status-badge-large.active {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .status-badge-large.inactive {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }

        .status-badge-large.accent {
            background: linear-gradient(135deg, #ff9a56 0%, #ff6b35 100%);
            color: white;
        }

        .status-badge-large.secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
        }

        .description-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            font-size: 1rem;
            line-height: 1.6;
            color: #495057;
            min-height: 80px;
        }

        .description-box.empty {
            color: #6c757d;
            font-style: italic;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stats-mini {
            display: flex;
            gap: 1rem;
            padding: 1rem 1.5rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .stat-mini-item {
            text-align: center;
            flex: 1;
        }

        .stat-mini-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }

        .stat-mini-label {
            font-size: 0.8rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .timeline-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f3f4;
        }

        .timeline-item:last-child {
            border-bottom: none;
        }

        .timeline-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: white;
            flex-shrink: 0;
        }

        .timeline-icon.created {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }

        .timeline-icon.updated {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        }

        .timeline-content h4 {
            margin: 0 0 0.25rem 0;
            font-size: 1rem;
            font-weight: 600;
            color: #495057;
        }

        .timeline-content p {
            margin: 0;
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
<div class="container-fluid">
    <div class="page-header-modern">
        <div class="page-header-left">
            <h1 class="page-title-modern">
                <i class="fas fa-gift text-primary"></i>
                Détails de l'Offre de Service
            </h1>
            <nav class="breadcrumb-modern">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <span>/</span>
                <a href="{{ route('admin.service-offres.index') }}">Offres de service</a>
                <span>/</span>
                <span class="active">{{ $serviceOffre->nom }}</span>
            </nav>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.service-offres.edit', $serviceOffre) }}" class="btn-modern-warning">
                <i class="fas fa-edit"></i>
                Modifier
            </a>
            <a href="{{ route('admin.service-offres.index') }}" class="btn-modern-secondary">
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
                        <i class="fas fa-gift"></i>
                    </div>
                    <h3>Informations de l'offre</h3>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-hashtag"></i>
                        Identifiant
                    </div>
                    <div class="info-value">
                        <span class="id-badge-large">
                            <i class="fas fa-tag"></i>
                            #{{ $serviceOffre->id }}
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-signature"></i>
                        Nom de l'offre
                    </div>
                    <div class="info-value large">{{ $serviceOffre->nom }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-cogs"></i>
                        Service
                    </div>
                    <div class="info-value">{{ $serviceOffre->service->nom }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-dollar-sign"></i>
                        Prix de base
                    </div>
                    <div class="info-value large">{{ number_format($serviceOffre->prix, 2) }} FCFA</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-percentage"></i>
                        Remise appliquée
                    </div>
                    <div class="info-value">
                        @if($serviceOffre->remise)
                            <span class="status-badge-large accent">
                                <i class="fas fa-tag"></i>
                                {{ $serviceOffre->remise }}%
                            </span>
                        @else
                            <span class="status-badge-large secondary">
                                <i class="fas fa-times"></i>
                                Aucune remise
                            </span>
                        @endif
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-euro-sign"></i>
                        Prix final
                    </div>
                    <div class="info-value large">
                        @php
                            $prixFinal = $serviceOffre->prix - ($serviceOffre->prix * $serviceOffre->remise / 100);
                        @endphp
                        {{ number_format($prixFinal, 2) }} FCFA
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-toggle-on"></i>
                        Statut actuel
                    </div>
                    <div class="info-value">
                        <span class="status-badge-large {{ $serviceOffre->statut ? 'active' : 'inactive' }}">
                            <i class="fas fa-{{ $serviceOffre->statut ? 'check-circle' : 'pause-circle' }}"></i>
                            {{ $serviceOffre->statut ? 'Actif' : 'Inactif' }}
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
                    <div class="description-box {{ $serviceOffre->description ? '' : 'empty' }}">
                        {{ $serviceOffre->description ?? 'Aucune description disponible pour cette offre.' }}
                    </div>
                </div>
                <div class="stats-mini">
                    <div class="stat-mini-item">
                        <div class="stat-mini-value">
                            {{ $serviceOffre->description ? str_word_count($serviceOffre->description) : 0 }}
                        </div>
                        <div class="stat-mini-label">Mots</div>
                    </div>
                    <div class="stat-mini-item">
                        <div class="stat-mini-value">
                            {{ $serviceOffre->description ? strlen($serviceOffre->description) : 0 }}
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
                        <p>{{ $serviceOffre->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon updated">
                        <i class="fas fa-sync"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Dernière modification</h4>
                        <p>{{ $serviceOffre->updated_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
                <div class="info-item" style="margin-top: 16px;">
                    <div class="info-label">
                        <i class="fas fa-calendar-check"></i>
                        Ancienneté
                    </div>
                    <div class="info-value">{{ $serviceOffre->created_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon accent">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3>Actions</h3>
                </div>
                <form action="{{ route('admin.service-offres.destroy', $serviceOffre) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette offre ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-modern-danger btn-block">
                        <i class="fas fa-trash"></i>
                        Supprimer l'offre
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection