@extends('layouts.admin')

@section('page-title', 'Détails du magasin')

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
        <div>
            <h1 class="h3 mb-0">Magasin : {{ $magasin->nom }}</h1>
            <small class="text-muted">Type : {{ $magasin->typeMagasin?->nom ?? '—' }} · Produits : {{ $magasin->produits_count ?? 0 }}</small>
        </div>
        <div class="d-flex flex-column align-items-start gap-2">
            <a href="{{ route('admin.magasins.edit', ['magasin' => $magasin, 'from' => 'show']) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Modifier
            </a>
            <a href="{{ route('admin.magasins.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom" style="border-radius: 14px 14px 0 0;">
                    <h5 class="mb-0">Détails</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        @if($magasin->logo)
                            <img src="{{ $magasin->logo }}" alt="" style="width:64px;height:64px;border-radius:14px;object-fit:cover;border:1px solid #eee;">
                        @else
                            <div style="width:64px;height:64px;border-radius:14px;background:#f2f2f2;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-store text-muted"></i>
                            </div>
                        @endif
                        <div>
                            <div class="fw-semibold">{{ $magasin->nom }}</div>
                            <div class="text-muted small">#{{ $magasin->id }}</div>
                        </div>
                    </div>

                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="width: 38%;"><strong>Type</strong></td>
                            <td>{{ $magasin->typeMagasin?->nom ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><strong>Statut</strong></td>
                            <td>
                                @if(in_array($magasin->statut, ['actif','active'], true))
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-secondary">Inactif</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted"><strong>Créé le</strong></td>
                            <td>{{ optional($magasin->created_at)->format('d/m/Y H:i') ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><strong>Mis à jour</strong></td>
                            <td>{{ optional($magasin->updated_at)->format('d/m/Y H:i') ?? '—' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom d-flex flex-column align-items-stretch gap-2" style="border-radius: 14px 14px 0 0;">
                    <div>
                        <h5 class="mb-0">Produits du magasin</h5>
                        <small class="text-muted">Gérez les articles disponibles dans ce magasin</small>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddProduit">
                            <i class="fas fa-plus me-1"></i> Ajouter un produit
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if(($produits ?? collect())->isEmpty())
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                            <p class="mb-1 fw-semibold">Aucun produit</p>
                            <p class="small mb-0">Ajoutez un produit via le bouton ci-dessus.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th style="width:72px;">Image</th>
                                        <th>Nom</th>
                                        <th>Prix</th>
                                        <th>Stock</th>
                                        <th>Statut</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($produits as $p)
                                        <tr>
                                            <td class="text-muted small">{{ $p->id }}</td>
                                            <td>
                                                @if($p->image)
                                                    <img src="{{ $p->image }}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:8px;">
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>
                                            <td class="fw-semibold">{{ $p->nom }}</td>
                                            <td>{{ chap_money($p->prix) }}</td>
                                            <td>{{ $p->quantite }}</td>
                                            <td>
                                                @if(in_array($p->statut, ['actif','active'], true))
                                                    <span class="badge rounded-pill text-bg-success">Actif</span>
                                                @else
                                                    <span class="badge rounded-pill text-bg-secondary">Inactif</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex flex-column align-items-end gap-1">
                                                    <a href="{{ route('admin.magasin-produits.show', $p) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.magasin-produits.edit', $p) }}" class="btn btn-sm btn-outline-secondary" title="Modifier">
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
        </div>
    </div>

    {{-- Modal : ajouter produit --}}
    <div class="modal fade" id="modalAddProduit" tabindex="-1" aria-labelledby="modalAddProduitLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title fs-5 fw-bold" id="modalAddProduitLabel">
                        <i class="fas fa-box text-primary me-2"></i>Nouveau produit
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <form method="post" action="{{ route('admin.magasin-produits.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="magasin_id" value="{{ $magasin->id }}">
                    <input type="hidden" name="return_magasin_id" value="{{ $magasin->id }}">
                    <div class="modal-body pt-2">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nom" required maxlength="255" placeholder="Ex. Riz 5kg">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea class="form-control" name="description" rows="3" placeholder="Détails (optionnel)"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Prix (FCFA) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="prix" required min="0" step="1" placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Quantité (stock) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="quantite" required min="0" step="1" placeholder="0">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Image (fichier)</label>
                                <input type="file" class="form-control" name="image_upload" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                <small class="text-muted">Sinon vous pouvez fournir une URL.</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Ou URL d'image</label>
                                <input type="url" class="form-control" name="image" placeholder="https://…">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="statut" id="prod_statut" value="1" checked>
                                    <label class="form-check-label" for="prod_statut">Produit actif</label>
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

    <div class="card shadow-sm border-0 mt-4" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
            <h5 class="mb-0">Actions</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.magasins.destroy', $magasin) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce magasin ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash-alt me-1"></i> Supprimer le magasin
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

