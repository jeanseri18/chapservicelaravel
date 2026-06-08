@extends('layouts.admin')

@section('page-title', 'Détails du service')

@section('content')
<div class="container-fluid">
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

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="h3 mb-0">Détails du service</h1>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Modifier
            </a>
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4" style="border-radius: 14px;">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Informations du service</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted" style="width: 40%;"><strong>ID</strong></td>
                            <td>{{ $service->id }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><strong>Image</strong></td>
                            <td>
                                @if($service->image)
                                    <img src="{{ $service->image }}" alt="" style="max-height:80px;border-radius:8px;border:1px solid #eee;">
                                @else
                                    <span class="text-muted">— (illustration par défaut dans l’app)</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted"><strong>Nom</strong></td>
                            <td>{{ $service->nom }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><strong>Type de service</strong></td>
                            <td>{{ $service->typeService->nom ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><strong>Prix</strong></td>
                            <td>{{ chap_money($service->prix) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><strong>Statut</strong></td>
                            <td>
                                @if($service->statut)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-secondary">Inactif</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3">Description</h5>
                    <p class="mb-4">{{ $service->detail ?? 'Aucune description' }}</p>

                    <h5 class="mb-3">Dates</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted"><strong>Créé le</strong></td>
                            <td>{{ $service->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><strong>Mis à jour le</strong></td>
                            <td>{{ $service->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Offres de service --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-radius: 14px 14px 0 0;">
            <div>
                <h5 class="mb-0"><i class="fas fa-tags text-warning me-2"></i>Offres de service</h5>
                <small class="text-muted">Offres proposées pour « {{ $service->nom }} »</small>
            </div>
            <button type="button" class="btn btn-warning fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddOffre">
                <i class="fas fa-plus me-1"></i> Ajouter une offre
            </button>
        </div>
        <div class="card-body">
            @if($service->serviceOffres->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                    <p class="mb-1 fw-semibold">Aucune offre pour ce service</p>
                    <p class="small mb-0">Cliquez sur « Ajouter une offre » pour en créer une.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="width:72px;">Image</th>
                                <th scope="col">Nom</th>
                                <th scope="col">Prix</th>
                                <th scope="col">Remise</th>
                                <th scope="col">Statut</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($service->serviceOffres as $offre)
                                <tr>
                                    <td class="text-muted small">{{ $offre->id }}</td>
                                    <td>
                                        @if($offre->image)
                                            <img src="{{ $offre->image }}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:8px;">
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $offre->nom }}</td>
                                    <td>{{ chap_money($offre->prix) }}</td>
                                    <td>
                                        @if($offre->remise !== null && $offre->remise > 0)
                                            <span class="badge text-bg-info">{{ number_format((float) $offre->remise, 0, ',', ' ') }} %</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($offre->statut)
                                            <span class="badge rounded-pill text-bg-success">Active</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.service-offres.show', $offre) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.service-offres.edit', $offre) }}" class="btn btn-sm btn-outline-secondary">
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
    </div>

    {{-- Modal : nouvelle offre --}}
    <div class="modal fade" id="modalAddOffre" tabindex="-1" aria-labelledby="modalAddOffreLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 12px 40px rgba(0,0,0,0.15);">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title fs-5 fw-bold" id="modalAddOffreLabel">
                        <i class="fas fa-tag text-warning me-2"></i>Nouvelle offre de service
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <form method="post" action="{{ route('admin.services.offres.store', $service) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="form_context" value="add_offre">

                    <div class="modal-body pt-2">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="offre_image_upload" class="form-label fw-semibold">Image de l’offre (optionnel)</label>
                                <input type="file" class="form-control @error('image_upload') is-invalid @enderror" id="offre_image_upload" name="image_upload" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                @error('image_upload')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Sinon l’app reprendra l’image du service ou une illustration.</small>
                            </div>
                            <div class="col-12">
                                <label for="offre_image_url" class="form-label fw-semibold">Ou URL d’image</label>
                                <input type="url" class="form-control @error('image_url') is-invalid @enderror" id="offre_image_url" name="image_url" value="{{ old('image_url') }}" placeholder="https://…">
                                @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="offre_nom" class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror" id="offre_nom" name="nom"
                                       value="{{ old('nom') }}" required maxlength="255" placeholder="Ex. Forfait 10 pièces">
                                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="offre_prix" class="form-label fw-semibold">Prix (FCFA) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('prix') is-invalid @enderror" id="offre_prix" name="prix"
                                       value="{{ old('prix') }}" required min="0" step="1" placeholder="0">
                                @error('prix')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="offre_remise" class="form-label fw-semibold">Remise (%)</label>
                                <input type="number" class="form-control @error('remise') is-invalid @enderror" id="offre_remise" name="remise"
                                       value="{{ old('remise') }}" min="0" max="100" step="0.01" placeholder="Optionnel">
                                @error('remise')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="offre_detail" class="form-label fw-semibold">Description / détail</label>
                                <textarea class="form-control @error('detail') is-invalid @enderror" id="offre_detail" name="detail" rows="3"
                                          placeholder="Détails de l'offre (optionnel)">{{ old('detail') }}</textarea>
                                @error('detail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="statut" id="offre_statut" value="1"
                                           @checked(old('form_context') === 'add_offre' ? old('statut') : true)>
                                    <label class="form-check-label" for="offre_statut">Offre active</label>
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

    <div class="card shadow-sm border-0" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
            <h5 class="mb-0">Actions</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash-alt me-1"></i> Supprimer le service
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($errors->any() && old('form_context') === 'add_offre')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var el = document.getElementById('modalAddOffre');
    if (el && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(el).show();
    }
});
</script>
@endif
@endpush
