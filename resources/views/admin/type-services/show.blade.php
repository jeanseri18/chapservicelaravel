@extends('layouts.admin')

@section('page-title', 'Détails du Type de Service')

@section('content')
<style>
    .page-header-detail {
        background: var(--ink);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        color: white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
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
        color: var(--orange);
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
        background: rgba(242, 69, 1, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--orange);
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

    .info-card-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--ink);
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
        color: var(--ink);
        font-weight: 500;
    }

    .info-value.large {
        font-size: 24px;
        font-weight: 700;
    }

    .id-badge-large {
        background: var(--cream-dark);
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
        background: var(--success);
        color: white;
    }

    .status-badge-large.inactive {
        background: #6c757d;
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
        border-left: 4px solid var(--orange);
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
        background: rgba(242, 69, 1, 0.1);
        color: var(--orange);
    }

    .timeline-content h4 {
        margin: 0;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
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
        color: var(--ink);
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
        color: var(--ink);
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
        background: #e69500;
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
        background: #c82333;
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
        background: #e8eef5;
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


@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
        <strong><i class="fas fa-exclamation-triangle me-2"></i>Erreur de validation</strong>
        <ul class="mb-0 mt-2 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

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

<!-- Services rattachés à ce type -->
<div class="action-card mb-4">
    <div class="action-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h3 class="mb-1">
                <i class="fas fa-concierge-bell"></i>
                Services
            </h3>
            <p class="mb-0">Liste des services classés sous « {{ $typeService->nom }} »</p>
        </div>
        <button type="button" class="btn-action-primary border-0" data-bs-toggle="modal" data-bs-target="#modalAddService">
            <i class="fas fa-plus"></i>
            Ajouter un service
        </button>
    </div>

    @if($typeService->services->isEmpty())
        <div class="text-center text-muted py-5 px-3">
            <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
            <p class="mb-2 fw-semibold">Aucun service pour ce type</p>
            <p class="small mb-0">Utilisez le bouton « Ajouter un service » pour en créer un.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nom</th>
                        <th scope="col">Prix</th>
                        <th scope="col">Accroche</th>
                        <th scope="col">Statut</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($typeService->services as $service)
                        <tr>
                            <td class="text-muted small">{{ $service->id }}</td>
                            <td class="fw-semibold">{{ $service->nom }}</td>
                            <td>
                                {{ number_format((float) $service->prix, 0, ',', ' ') }} FCFA
                                @if($service->est_apartir_de)
                                    <span class="badge bg-secondary ms-1">à partir de</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $service->accroche ? \Illuminate\Support\Str::limit($service->accroche, 40) : '—' }}</td>
                            <td>
                                @if($service->statut)
                                    <span class="badge rounded-pill text-bg-success">Actif</span>
                                @else
                                    <span class="badge rounded-pill text-bg-secondary">Inactif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.services.show', $service) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Modal : ajouter un service -->
<div class="modal fade" id="modalAddService" tabindex="-1" aria-labelledby="modalAddServiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 12px 40px rgba(0,0,0,0.15);">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" id="modalAddServiceLabel">
                    <i class="fas fa-plus-circle text-warning me-2"></i>Nouveau service
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="post" action="{{ route('admin.type-services.services.store', $typeService) }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="form_context" value="add_service">

                <div class="modal-body pt-2">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="svc_image_upload" class="form-label fw-semibold">Image du service</label>
                            <input type="file" name="image_upload" id="svc_image_upload" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                   class="form-control @error('image_upload') is-invalid @enderror">
                            @error('image_upload')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">JPG, PNG, GIF ou WebP — max. 5&nbsp;Mo</div>
                        </div>
                        <div class="col-12">
                            <label for="svc_image_url" class="form-label fw-semibold">Ou URL de l’image</label>
                            <input type="text" name="image_url" id="svc_image_url" value="{{ old('image_url') }}" maxlength="2048" placeholder="https://…"
                                   class="form-control @error('image_url') is-invalid @enderror">
                            @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="svc_nom" class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nom') is-invalid @enderror" id="svc_nom" name="nom"
                                   value="{{ old('nom') }}" required maxlength="255" placeholder="Ex. Lavage express">
                            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="svc_prix" class="form-label fw-semibold">Prix (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('prix') is-invalid @enderror" id="svc_prix" name="prix"
                                   value="{{ old('prix') }}" required min="0" step="1" placeholder="0">
                            @error('prix')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="est_apartir_de" id="svc_apartir" value="1"
                                       @checked(old('est_apartir_de'))>
                                <label class="form-check-label" for="svc_apartir">Prix « à partir de »</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="svc_accroche" class="form-label fw-semibold">Accroche</label>
                            <input type="text" class="form-control @error('accroche') is-invalid @enderror" id="svc_accroche" name="accroche"
                                   value="{{ old('accroche') }}" maxlength="500" placeholder="Phrase courte affichée sur la fiche">
                            @error('accroche')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="svc_detail" class="form-label fw-semibold">Description / détail</label>
                            <textarea class="form-control @error('detail') is-invalid @enderror" id="svc_detail" name="detail" rows="3"
                                      placeholder="Détails du service (optionnel)">{{ old('detail') }}</textarea>
                            @error('detail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="statut" id="svc_statut" value="1"
                                       @checked(old('form_context') === 'add_service' ? old('statut') : true)>
                                <label class="form-check-label" for="svc_statut">Service actif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning fw-semibold px-4">
                        <i class="fas fa-save me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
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

@push('scripts')
@if($errors->any() && old('form_context') === 'add_service')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var el = document.getElementById('modalAddService');
    if (el && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(el).show();
    }
});
</script>
@endif
@endpush