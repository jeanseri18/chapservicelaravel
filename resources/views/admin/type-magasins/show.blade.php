@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <div class="d-flex flex-column gap-3 mb-4">
        <h1 class="mb-0">Détails du Type de Magasin</h1>
        <div class="d-flex flex-column align-items-start gap-2">
            <a href="{{ route('admin.type-magasins.edit', $typeMagasin) }}" class="btn btn-warning">Modifier</a>
            <a href="{{ route('admin.type-magasins.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <h5>Informations</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>ID:</strong></td>
                            <td>{{ $typeMagasin->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nom:</strong></td>
                            <td>{{ $typeMagasin->nom }}</td>
                        </tr>
                        <tr>
                            <td><strong>Statut:</strong></td>
                            <td>
                                @if($typeMagasin->statut)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-danger">Inactif</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-12">
                    <h5>Description</h5>
                    <p>{{ $typeMagasin->description ?? 'Aucune description' }}</p>
                    
                    <h5>Dates</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Créé le:</strong></td>
                            <td>{{ $typeMagasin->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Mis à jour le:</strong></td>
                            <td>{{ $typeMagasin->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4 shadow-sm border-0" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom d-flex flex-column align-items-stretch gap-2"
             style="border-radius: 14px 14px 0 0;">
            <div>
                <h5 class="mb-0">Magasins de ce type</h5>
                <small class="text-muted">Liste des magasins rattachés à « {{ $typeMagasin->nom }} »</small>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddMagasin">
                    <i class="fas fa-plus me-1"></i> Ajouter un magasin
                </button>
            </div>
        </div>
        <div class="card-body">
            @php($magasins = $typeMagasin->magasins ?? collect())
            @if($magasins->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                    <p class="mb-1 fw-semibold">Aucun magasin</p>
                    <p class="small mb-0">Ajoutez un magasin via le bouton ci-dessus.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th style="width:72px;">Logo</th>
                                <th>Nom</th>
                                <th>Produits</th>
                                <th>Statut</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($magasins as $m)
                                <tr>
                                    <td class="text-muted small">{{ $m->id }}</td>
                                    <td>
                                        @if($m->logo)
                                            <img src="{{ $m->logo }}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:10px;">
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $m->nom }}</td>
                                    <td>{{ $m->produits_count ?? 0 }}</td>
                                    <td>
                                        @if(in_array($m->statut, ['actif','active'], true))
                                            <span class="badge bg-success">Actif</span>
                                        @else
                                            <span class="badge bg-secondary">Inactif</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex flex-column align-items-end gap-1">
                                            <a href="{{ route('admin.magasins.show', $m) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.magasins.edit', $m) }}" class="btn btn-sm btn-outline-secondary" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal : ajouter magasin --}}
    <div class="modal fade" id="modalAddMagasin" tabindex="-1" aria-labelledby="modalAddMagasinLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title fs-5 fw-bold" id="modalAddMagasinLabel">
                        <i class="fas fa-store text-primary me-2"></i>Nouveau magasin
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <form method="post" action="{{ route('admin.magasins.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type_magasin_id" value="{{ $typeMagasin->id }}">
                    <input type="hidden" name="return_type_magasin_id" value="{{ $typeMagasin->id }}">
                    <div class="modal-body pt-2">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nom" required maxlength="255" placeholder="Ex. Supermarché Central">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Logo (fichier)</label>
                                <input type="file" class="form-control" name="logo_upload" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                <small class="text-muted">Ou fournir une URL (optionnel).</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Ou URL du logo</label>
                                <input type="url" class="form-control" name="logo" placeholder="https://…">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="statut" id="mag_statut" value="1" checked>
                                    <label class="form-check-label" for="mag_statut">Magasin actif</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="fas fa-save me-1"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5>Actions</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.type-magasins.destroy', $typeMagasin) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce type de magasin ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
        </div>
    </div>
</div>
@endsection