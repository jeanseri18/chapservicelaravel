@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-header-title">Modifier le Type de Magasin</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb modern-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.type-magasins.index') }}">Types de Magasins</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Modifier</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card modern-card">
                <div class="card-header modern-card-header">
                    <h5 class="card-title modern-card-title">
                        <i class="fas fa-edit"></i> Formulaire de modification
                    </h5>
                </div>
                <div class="card-body modern-card-body">
                    <form action="{{ route('admin.type-magasins.update', $typeMagasin) }}" method="POST" id="editForm">
                        @csrf
                        @method('PUT')

                        <div class="form-group modern-form-group">
                            <label for="nom" class="form-label modern-label">Nom du type <span class="text-danger">*</span></label>
                            <input type="text" class="form-control modern-input @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom', $typeMagasin->nom) }}" required maxlength="100">
                            <div class="character-counter">
                                <span id="nomCounter">0</span>/100 caractères
                            </div>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group modern-form-group">
                            <label for="description" class="form-label modern-label">Description</label>
                            <textarea class="form-control modern-textarea @error('description') is-invalid @enderror" id="description" name="description" rows="3" maxlength="500">{{ old('description', $typeMagasin->description) }}</textarea>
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
                                <input class="form-check-input" type="checkbox" id="statut" name="statut" value="1" {{ old('statut', $typeMagasin->statut) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="statut">
                                    <span id="statutLabel" class="badge {{ old('statut', $typeMagasin->statut) == 1 ? 'bg-success' : 'bg-secondary' }}">
                                        {{ old('statut', $typeMagasin->statut) == 1 ? 'Actif' : 'Inactif' }}
                                    </span>
                                </label>
                            </div>
                            @error('statut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="modern-actions">
                            <button type="submit" class="btn btn-primary modern-btn-primary">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                            <a href="{{ route('admin.type-magasins.index') }}" class="btn btn-secondary modern-btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tips Card -->
        <div class="col-lg-4">
            <div class="card modern-card tips-card">
                <div class="card-header modern-card-header">
                    <h5 class="card-title modern-card-title">
                        <i class="fas fa-lightbulb"></i> Conseils
                    </h5>
                </div>
                <div class="card-body">
                    <div class="tips-content">
                        <div class="tip-item">
                            <i class="fas fa-tag"></i>
                            <strong>Nom du type :</strong> Choisissez un nom clair et descriptif pour le type de magasin.
                        </div>
                        <div class="tip-item">
                            <i class="fas fa-info-circle"></i>
                            <strong>Description :</strong> Décrivez les caractéristiques de ce type de magasin.
                        </div>
                        <div class="tip-item">
                            <i class="fas fa-toggle-on"></i>
                            <strong>Statut :</strong> Activez/désactivez le type selon vos besoins.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
            </form>
        </div>
    </div>
</div>

<style>
/* Modern Form Styles */
.modern-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    background: #fff;
    transition: all 0.3s ease;
}

.modern-card:hover {
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.modern-card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 12px 12px 0 0 !important;
    padding: 1.5rem;
}

.modern-card-title {
    color: #fff;
    font-weight: 600;
    font-size: 1.25rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modern-card-body {
    padding: 2rem;
}

/* Form Elements */
.form-group.modern-form-group {
    margin-bottom: 1.5rem;
}

.form-label.modern-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.form-control.modern-input,
.form-control.modern-select,
.form-control.modern-textarea {
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #f9fafb;
}

.form-control.modern-input:focus,
.form-control.modern-select:focus,
.form-control.modern-textarea:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: #fff;
    outline: none;
}

.form-control.modern-textarea {
    resize: vertical;
    min-height: 100px;
}

/* Character Counters */
.character-counter {
    font-size: 0.75rem;
    color: #6b7280;
    text-align: right;
    margin-top: 0.25rem;
}

/* Toggle Switch */
.form-check.modern-switch {
    padding-left: 0;
}

.form-check.modern-switch .form-check-input {
    width: 60px;
    height: 30px;
    margin-left: 0;
    cursor: pointer;
}

.form-check.modern-switch .form-check-label {
    margin-left: 1rem;
    cursor: pointer;
}

/* Action Buttons */
.modern-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e5e7eb;
}

.btn.modern-btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn.modern-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.btn.modern-btn-secondary {
    background: #f3f4f6;
    border: 2px solid #d1d5db;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    color: #374151;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn.modern-btn-secondary:hover {
    background: #e5e7eb;
    border-color: #9ca3af;
    color: #111827;
}

/* Tips Card */
.tips-card {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}

.tips-card .modern-card-header {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
}

.tips-card .modern-card-title {
    color: white;
}

.tips-content {
    padding: 0;
}

.tip-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    margin-bottom: 1rem;
    padding: 0.75rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    backdrop-filter: blur(10px);
}

.tip-item:last-child {
    margin-bottom: 0;
}

.tip-item i {
    color: #fbbf24;
    margin-top: 0.125rem;
    flex-shrink: 0;
}

.tip-item strong {
    color: #fff;
}

/* Responsive Design */
@media (max-width: 768px) {
    .modern-actions {
        flex-direction: column;
    }
    
    .btn.modern-btn-primary,
    .btn.modern-btn-secondary {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counters
    const nomInput = document.getElementById('nom');
    const descriptionTextarea = document.getElementById('description');
    const nomCounter = document.getElementById('nomCounter');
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

    if (descriptionTextarea && descriptionCounter) {
        updateCounter(descriptionTextarea, descriptionCounter);
        descriptionTextarea.addEventListener('input', function() {
            updateCounter(this, descriptionCounter);
        });
    }

    // Status switch
    const statutSwitch = document.getElementById('statut');
    const statutLabel = document.getElementById('statutLabel');

    if (statutSwitch && statutLabel) {
        function updateStatusLabel() {
            if (statutSwitch.checked) {
                statutLabel.textContent = 'Actif';
                statutLabel.className = 'badge bg-success';
            } else {
                statutLabel.textContent = 'Inactif';
                statutLabel.className = 'badge bg-secondary';
            }
        }

        updateStatusLabel();
        statutSwitch.addEventListener('change', updateStatusLabel);
    }

    // Form submission feedback
    const form = document.getElementById('editForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mise à jour...';
            submitBtn.disabled = true;
            
            // Re-enable button after 3 seconds in case of validation errors
            setTimeout(function() {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
    }
});
</script>
@endsection