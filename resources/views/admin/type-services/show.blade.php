@extends('layouts.admin')

@section('page-title', 'Détails du Type de Service')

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

    .breadcrumb-custom a:hover {
        color: #F75508;
    }

    .breadcrumb-custom i {
        font-size: 11px;
    }

    .page-header-detail h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-header-detail p {
        opacity: 0.9;
        margin: 0;
        font-size: 14px;
    }

    .header-icon {
        width: 50px;
        height: 50px;
        background: rgba(247, 85, 8, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #F75508;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.15);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 500;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
        backdrop-filter: blur(10px);
    }

    .btn-back:hover {
        background: rgba(255, 255, 255, 0.25);
        color: white;
        transform: translateX(-4px);
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 24px;
    }

    .info-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .info-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 2px solid #e9ecef;
    }

    .info-card-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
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

    .info-card-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #2F1E6F;
    }

    .info-item {
        margin-bottom: 16px;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .info-label i {
        font-size: 11px;
    }

    .info-value {
        font-size: 15px;
        color: #2F1E6F;
        font-weight: 500;
    }

    .info-value.large {
        font-size: 24px;
        font-weight: 700;
    }

    .id-badge-large {
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        color: #495057;
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 18px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .status-badge-large {
        padding: 10px 20px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .status-badge-large.active {
        background: linear-gradient(135deg, #28a745 0%, #20873a 100%);
        color: white;
    }

    .status-badge-large.inactive {
        background: linear-gradient(135deg, #6c757d 0%, #545b62 100%);
        color: white;
    }

    .status-badge-large::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.9); }
    }

    .description-box {
        background: #f8f9fa;
        border-left: 4px solid #F75508;
        padding: 16px 20px;
        border-radius: 8px;
        font-size: 14px;
        color: #495057;
        line-height: 1.7;
        min-height: 60px;
    }

    .description-box.empty {
        color: #6c757d;
        font-style: italic;
        border-left-color: #dee2e6;
    }

    .timeline-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .timeline-icon.created {
        background: rgba(40, 167, 69, 0.1);
        color: #28a745;
    }

    .timeline-icon.updated {
        background: rgba(247, 85, 8, 0.1);
        color: #F75508;
    }

    .timeline-content h4 {
        margin: 0;
        font-size: 13px;
        font-weight: 600;
        color: #2F1E6F;
    }

    .timeline-content p {
        margin: 2px 0 0;
        font-size: 12px;
        color: #6c757d;
    }

    .stats-mini {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 16px;
    }

    .stat-mini-item {
        background: #f8f9fa;
        padding: 12px;
        border-radius: 8px;
        text-align: center;
    }

    .stat-mini-value {
        font-size: 20px;
        font-weight: 700;
        color: #2F1E6F;
        margin-bottom: 4px;
    }

    .stat-mini-label {
        font-size: 11px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .action-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
    }

    .action-card-header {
        margin-bottom: 20px;
    }

    .action-card-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: #2F1E6F;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .action-card-header p {
        font-size: 13px;
        color: #6c757d;
        margin: 0;
    }

    .action-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-action-primary {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        color: #212529;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-action-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
        color: #212529;
    }

    .btn-action-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-action-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
    }

    .alert-info-custom {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border: 2px solid #2196f3;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-info-custom i {
        font-size: 20px;
        color: #1976d2;
    }

    .alert-info-custom p {
        margin: 0;
        font-size: 13px;
        color: #1565c0;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .page-header-detail {
            padding: 20px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-action-primary,
        .btn-action-danger {
            width: 100%;
            justify-content: center;
        }
    }
</style>


<div class="alert-info-custom">
    <i class="fas fa-info-circle"></i>
    <p>Ces informations sont en lecture seule. Utilisez le bouton "Modifier" ci-dessous pour apporter des changements.</p>
</div>

<div class="detail-grid">
    <!-- Card: Informations Principales -->
    <div class="info-card">
        <div class="info-card-header">
            <div class="info-card-icon primary">
                <i class="fas fa-info-circle"></i>
            </div>
            <h3>Informations principales</h3>
        </div>

        <div class="info-item">
            <div class="info-label">
                <i class="fas fa-hashtag"></i>
                Identifiant
            </div>
            <div class="info-value">
                <span class="id-badge-large">
                    <i class="fas fa-tag"></i>
                    #{{ $typeService->id }}
                </span>
            </div>
        </div>

        <div class="info-item">
            <div class="info-label">
                <i class="fas fa-signature"></i>
                Nom du type
            </div>
            <div class="info-value large">
                {{ $typeService->nom }}
            </div>
        </div>

        <div class="info-item">
            <div class="info-label">
                <i class="fas fa-toggle-on"></i>
                Statut actuel
            </div>
            <div class="info-value">
                <span class="status-badge-large {{ $typeService->statut ? 'active' : 'inactive' }}">
                    <i class="fas fa-{{ $typeService->statut ? 'check-circle' : 'pause-circle' }}"></i>
                    {{ $typeService->statut ? 'Actif' : 'Inactif' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Card: Description -->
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
            <div class="description-box {{ $typeService->description ? '' : 'empty' }}">
                {{ $typeService->description ?? 'Aucune description disponible pour ce type de service.' }}
            </div>
        </div>

        <div class="stats-mini">
            <div class="stat-mini-item">
                <div class="stat-mini-value">
                    {{ $typeService->description ? str_word_count($typeService->description) : 0 }}
                </div>
                <div class="stat-mini-label">Mots</div>
            </div>
            <div class="stat-mini-item">
                <div class="stat-mini-value">
                    {{ $typeService->description ? strlen($typeService->description) : 0 }}
                </div>
                <div class="stat-mini-label">Caractères</div>
            </div>
        </div>
    </div>

    <!-- Card: Timeline -->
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
                <p>{{ $typeService->created_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-icon updated">
                <i class="fas fa-sync"></i>
            </div>
            <div class="timeline-content">
                <h4>Dernière modification</h4>
                <p>{{ $typeService->updated_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>

        <div class="info-item" style="margin-top: 16px;">
            <div class="info-label">
                <i class="fas fa-calendar-check"></i>
                Ancienneté
            </div>
            <div class="info-value">
                {{ $typeService->created_at->diffForHumans() }}
            </div>
        </div>
    </div>
</div>

<!-- Actions Card -->
<div class="action-card">
    <div class="action-card-header">
        <h3>
            <i class="fas fa-cogs"></i>
            Actions disponibles
        </h3>
        <p>Gérez ce type de service avec les actions ci-dessous</p>
    </div>

    <div class="action-buttons">
        <a href="{{ route('admin.type-services.edit', $typeService) }}" class="btn-action-primary">
            <i class="fas fa-edit"></i>
            Modifier ce type
        </a>
        
        <form action="{{ route('admin.type-services.destroy', $typeService) }}" 
              method="POST" 
              class="d-inline"
              onsubmit="return confirm('⚠️ Attention !\n\nÊtes-vous sûr de vouloir supprimer définitivement ce type de service ?\n\nCette action est irréversible.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-action-danger">
                <i class="fas fa-trash-alt"></i>
                Supprimer définitivement
            </button>
        </form>
    </div>
</div>

@endsection