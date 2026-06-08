@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="page-title">Modifier le Service</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Modifier le Service</li>
                    </ol>
                </nav>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card modern-form-card">
        <div class="card-header">
            <h4 class="card-title">Informations du service</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.services.update', $service) }}" method="POST" id="serviceForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label modern-label">Image actuelle</label>
                        @if($service->image)
                            <div class="mb-2"><img src="{{ $service->image }}" alt="" style="max-height:120px;border-radius:10px;border:1px solid #e9ecef;"></div>
                        @else
                            <p class="text-muted small mb-2">Aucune image — l’app utilisera une illustration automatique.</p>
                        @endif
                        <label for="image_upload" class="form-label modern-label">Nouvelle image (fichier)</label>
                        <input type="file" class="form-control modern-input @error('image_upload') is-invalid @enderror" id="image_upload" name="image_upload" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                        @error('image_upload')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <label for="image_url" class="form-label modern-label mt-2">Ou URL</label>
                        <input type="url" class="form-control modern-input @error('image_url') is-invalid @enderror" id="image_url" name="image_url" value="{{ old('image_url', $service->image) }}" placeholder="https://…">
                        @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1" {{ old('remove_image') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remove_image">Supprimer l’image (revenir à l’illustration par défaut dans l’app)</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group modern-form-group">
                            <label for="nom" class="form-label modern-label">Nom du service <span class="text-danger">*</span></label>
                            <input type="text" class="form-control modern-input @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom', $service->nom) }}" required maxlength="100">
                            <div class="character-counter">
                                <span id="nomCounter">0</span>/100 caractères
                            </div>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group modern-form-group">
                            <label for="type_service_id" class="form-label modern-label">Type de service <span class="text-danger">*</span></label>
                            <select class="form-control modern-select @error('type_service_id') is-invalid @enderror" id="type_service_id" name="type_service_id" required>
                                <option value="">Sélectionner un type</option>
                                @foreach($typeServices as $typeService)
                                    <option value="{{ $typeService->id }}" {{ old('type_service_id', $service->type_service_id) == $typeService->id ? 'selected' : '' }}>
                                        {{ $typeService->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type_service_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group modern-form-group">
                            <label for="prix" class="form-label modern-label">Prix (FCFA) <span class="text-danger">*</span></label>
                            <div class="input-group modern-input-group">
                                <input type="number" step="0.01" class="form-control modern-input @error('prix') is-invalid @enderror" id="prix" name="prix" value="{{ old('prix', $service->prix) }}" required min="0">
                                <span class="input-group-text">FCFA</span>
                            </div>
                            @error('prix')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group modern-form-group">
                            <label for="description" class="form-label modern-label">Description</label>
                            <textarea class="form-control modern-textarea @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="500">{{ old('description', $service->detail) }}</textarea>
                            <div class="character-counter">
                                <span id="descriptionCounter">0</span>/500 caractères
                            </div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group modern-form-group">
                            <label class="form-label modern-label">Statut</label>
                            <div class="form-check form-switch modern-switch">
                                <input class="form-check-input" type="checkbox" id="statut" name="statut" value="1" {{ old('statut', $service->statut) === 'actif' ? 'checked' : '' }}>
                                <label class="form-check-label" for="statut">
                                    <span id="statutLabel" class="badge {{ old('statut', $service->statut) === 'actif' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ old('statut', $service->statut) === 'actif' ? 'Actif' : 'Inactif' }}
                                    </span>
                                </label>
                            </div>
                            @error('statut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-actions modern-form-actions">
                    <button type="submit" class="btn btn-primary modern-btn-primary">
                        <i class="fas fa-save"></i> Mettre à jour
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tips Card -->
    <div class="card modern-tips-card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-lightbulb text-warning"></i> Conseils
            </h5>
        </div>
        <div class="card-body">
            <ul class="tips-list">
                <li><strong>Nom du service :</strong> Choisissez un nom clair et descriptif</li>
                <li><strong>Type de service :</strong> Sélectionnez la catégorie appropriée</li>
                <li><strong>Prix :</strong> Entrez un prix en FCFA (minimum 0)</li>
                <li><strong>Description :</strong> Ajoutez une description détaillée du service</li>
                <li><strong>Statut :</strong> Activez/désactivez la disponibilité du service</li>
            </ul>
        </div>
    </div>
</div>

<style>
.page-header {
    background: var(--bleu);
    color: white;
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.page-header .breadcrumb {
    background: transparent;
    padding: 0;
    margin: 0;
}

.page-header .breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255,255,255,0.7);
}

.page-header .breadcrumb-item a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
}

.page-header .breadcrumb-item a:hover {
    color: white;
}

.page-header .breadcrumb-item.active {
    color: white;
    font-weight: 500;
}

.modern-form-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    margin-bottom: 2rem;
}

.modern-form-card .card-header {
    background: var(--cream);
    border-bottom: 1px solid #dee2e6;
    border-radius: 15px 15px 0 0 !important;
    padding: 1.5rem;
}

.modern-form-card .card-title {
    margin: 0;
    color: #495057;
    font-weight: 600;
}

.modern-form-group {
    margin-bottom: 1.5rem;
}

.modern-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
    display: block;
}

.modern-input, .modern-select, .modern-textarea {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.modern-input:focus, .modern-select:focus, .modern-textarea:focus {
    border-color: var(--orange);
    box-shadow: 0 0 0 0.2rem rgba(242, 69, 1, 0.25);
    outline: none;
}

.modern-input-group {
    border-radius: 10px;
    overflow: hidden;
}

.modern-input-group .input-group-text {
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-left: none;
    color: #6c757d;
    font-weight: 500;
}

.character-counter {
    font-size: 0.8rem;
    color: #6c757d;
    text-align: right;
    margin-top: 0.25rem;
}

.modern-switch {
    padding-left: 0;
}

.modern-switch .form-check-input {
    width: 3rem;
    height: 1.5rem;
    margin-left: 0;
    cursor: pointer;
}

.modern-switch .form-check-label {
    margin-left: 1rem;
    cursor: pointer;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
}

.modern-btn-primary {
    background: var(--bleu);
    border: none;
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.modern-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(242, 69, 1, 0.35);
}

.modern-tips-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.modern-tips-card .card-header {
    background: #fff3cd;
    border-radius: 15px 15px 0 0 !important;
    border-bottom: 1px solid #ffeaa7;
}

.tips-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.tips-list li {
    padding: 0.5rem 0;
    border-bottom: 1px solid #f8f9fa;
}

.tips-list li:last-child {
    border-bottom: none;
}

.tips-list li strong {
    color: #495057;
}

@media (max-width: 768px) {
    .page-header {
        padding: 1.5rem;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .modern-btn-primary, .btn-outline-secondary {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counters
    const nomInput = document.getElementById('nom');
    const nomCounter = document.getElementById('nomCounter');
    const descriptionInput = document.getElementById('description');
    const descriptionCounter = document.getElementById('descriptionCounter');
    
    function updateCounter(input, counter) {
        counter.textContent = input.value.length;
    }
    
    if (nomInput && nomCounter) {
        updateCounter(nomInput, nomCounter);
        nomInput.addEventListener('input', function() {
            updateCounter(this, nomCounter);
        });
    }
    
    if (descriptionInput && descriptionCounter) {
        updateCounter(descriptionInput, descriptionCounter);
        descriptionInput.addEventListener('input', function() {
            updateCounter(this, descriptionCounter);
        });
    }
    
    // Status switch
    const statutSwitch = document.getElementById('statut');
    const statutLabel = document.getElementById('statutLabel');
    
    if (statutSwitch && statutLabel) {
        statutSwitch.addEventListener('change', function() {
            if (this.checked) {
                statutLabel.textContent = 'Actif';
                statutLabel.className = 'badge bg-success';
            } else {
                statutLabel.textContent = 'Inactif';
                statutLabel.className = 'badge bg-secondary';
            }
        });
    }
    
    // Form submission
    const form = document.getElementById('serviceForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mise à jour...';
            submitBtn.disabled = true;
            
            // Simulate form submission
            setTimeout(() => {
                form.submit();
            }, 1000);
        });
    }
});
</script>
@endsection