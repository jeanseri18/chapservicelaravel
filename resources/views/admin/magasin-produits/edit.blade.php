@extends('layouts.admin')

@section('page-title', 'Modifier un Produit Magasin')

@section('content')
<style>
    .page-header-form {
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

    .page-header-form h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-header-form p {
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

    .form-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        border: none;
        overflow: hidden;
    }

    .form-card-header {
        background: var(--cream);
        padding: 24px 30px;
        border-bottom: 2px solid #e9ecef;
    }

    .form-card-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: var(--ink);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-card-header p {
        margin: 8px 0 0;
        font-size: 13px;
        color: #6c757d;
    }

    .form-card-body {
        padding: 30px;
    }

    .form-section {
        margin-bottom: 32px;
        padding-bottom: 32px;
        border-bottom: 1px solid #e9ecef;
    }

    .form-section:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .form-section-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-section-title i {
        color: var(--orange);
    }

    .form-group-modern {
        margin-bottom: 24px;
    }

    .form-label-modern {
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 8px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .required-star {
        color: #dc3545;
        font-size: 16px;
    }

    .form-hint {
        font-size: 12px;
        color: #6c757d;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-hint i {
        font-size: 11px;
    }

    .form-control-modern {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .form-control-modern:focus {
        outline: none;
        border-color: var(--orange);
        box-shadow: 0 0 0 4px rgba(242, 69, 1, 0.1);
        background: white;
    }

    .form-control-modern.is-invalid {
        border-color: #dc3545;
        background: #fff5f5;
    }

    .form-control-modern.is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
    }

    .invalid-feedback {
        display: block;
        margin-top: 8px;
        font-size: 13px;
        color: #dc3545;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .invalid-feedback::before {
        content: '\f06a';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
    }

    .char-counter {
        font-size: 12px;
        color: #6c757d;
        text-align: right;
        margin-top: 6px;
    }

    /* Toggle Switch */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 56px;
        height: 30px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: #ccc;
        transition: 0.4s;
        border-radius: 30px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 22px;
        width: 22px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .toggle-switch input:checked + .toggle-slider {
        background: var(--success);
    }

    .toggle-switch input:checked + .toggle-slider:before {
        transform: translateX(26px);
    }

    .status-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8f9fa;
        padding: 16px 20px;
        border-radius: 10px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .status-option:hover {
        background: white;
        border-color: var(--orange);
    }

    .status-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .status-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: rgba(242, 69, 1, 0.1);
        color: var(--orange);
    }

    .status-text h4 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: var(--ink);
    }

    .status-text p {
        margin: 4px 0 0;
        font-size: 12px;
        color: #6c757d;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 12px;
        padding-top: 24px;
        border-top: 2px solid #e9ecef;
        margin-top: 32px;
    }

    .btn-submit {
        background: var(--orange);
        color: white;
        border: none;
        padding: 14px 32px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 15px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(242, 69, 1, 0.3);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(242, 69, 1, 0.4);
    }

    .btn-submit i {
        font-size: 16px;
    }

    .btn-cancel {
        background: white;
        color: #6c757d;
        border: 2px solid #e9ecef;
        padding: 14px 32px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 15px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: #f8f9fa;
        border-color: #6c757d;
        color: #495057;
    }

    /* Tips Card */
    .tips-card {
        background: #fff9e6;
        border: 2px solid #ffc107;
        border-radius: 12px;
        padding: 20px;
        margin-top: 24px;
    }

    .tips-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .tips-icon {
        width: 32px;
        height: 32px;
        background: #ffc107;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
    }

    .tips-header h4 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: #856404;
    }

    .tips-content {
        font-size: 13px;
        color: #856404;
        line-height: 1.6;
    }

    .tips-content ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .tips-content li {
        margin-bottom: 6px;
    }

    @media (max-width: 768px) {
        .page-header-form {
            padding: 20px;
        }

        .form-card-body {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-submit,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="page-header-form">
    <div class="breadcrumb-custom">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fas fa-home"></i> Accueil
        </a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.magasin-produits.index') }}">Produits Magasins</a>
        <i class="fas fa-chevron-right"></i>
        <span>Modifier</span>
    </div>
    
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="header-icon">
                <i class="fas fa-store"></i>
            </div>
            <div>
                <h1>Modifier un Produit Magasin</h1>
                <p>Modifiez les informations du produit</p>
            </div>
        </div>
    </div>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h3>
            <i class="fas fa-edit"></i>
            Informations du produit
        </h3>
        <p>Modifiez les informations ci-dessous pour mettre à jour le produit magasin</p>
    </div>
    
    <div class="form-card-body">
        <form action="{{ route('admin.magasin-produits.update', $magasinProduit) }}" method="POST" id="editForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-section">
                <h4 class="form-section-title">
                    <i class="fas fa-info-circle"></i>
                    Informations générales
                </h4>

                <div class="chap-form-grid mb-4">
                    <div class="form-group-modern">
                        <label for="nom" class="form-label-modern">
                            Nom du produit
                            <span class="required-star">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-control form-control-modern @error('nom') is-invalid @enderror" 
                            id="nom" 
                            name="nom" 
                            value="{{ old('nom', $magasinProduit->nom) }}" 
                            placeholder="Ex: Téléphone portable, Ordinateur..."
                            maxlength="100"
                            required
                        >
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint">
                            <i class="fas fa-lightbulb"></i>
                            Choisissez un nom clair et descriptif pour votre produit
                        </div>
                        <div class="char-counter">
                            <span id="nomCounter">0</span> / 100 caractères
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label for="magasin_id" class="form-label-modern">
                            Magasin
                            <span class="required-star">*</span>
                        </label>
                        <select 
                            class="form-control form-control-modern @error('magasin_id') is-invalid @enderror" 
                            id="magasin_id" 
                            name="magasin_id" 
                            required
                        >
                            <option value="">Sélectionner un magasin</option>
                            @foreach($magasins as $magasin)
                                <option value="{{ $magasin->id }}" {{ old('magasin_id', $magasinProduit->magasin_id) == $magasin->id ? 'selected' : '' }}>
                                    {{ $magasin->nom }} ({{ $magasin->typeMagasin->nom }})
                                </option>
                            @endforeach
                        </select>
                        @error('magasin_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint">
                            <i class="fas fa-lightbulb"></i>
                            Produit rattaché à un magasin précis.
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label for="prix" class="form-label-modern">
                            Prix (FCFA)
                            <span class="required-star">*</span>
                        </label>
                        <input 
                            type="number" 
                            step="0.01" 
                            class="form-control form-control-modern @error('prix') is-invalid @enderror" 
                            id="prix" 
                            name="prix" 
                            value="{{ old('prix', $magasinProduit->prix) }}" 
                            placeholder="0.00"
                            min="0"
                            required
                        >
                        @error('prix')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint">
                            <i class="fas fa-lightbulb"></i>
                            Entrez le prix en Francs CFA
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label for="quantite" class="form-label-modern">
                            Quantité
                            <span class="required-star">*</span>
                        </label>
                        <input 
                            type="number" 
                            min="0" 
                            class="form-control form-control-modern @error('quantite') is-invalid @enderror" 
                            id="quantite" 
                            name="quantite" 
                            value="{{ old('quantite', $magasinProduit->quantite) }}" 
                            placeholder="0"
                            required
                        >
                        @error('quantite')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint">
                            <i class="fas fa-lightbulb"></i>
                            Quantité disponible en stock
                        </div>
                    </div>

                    @if($magasinProduit->image)
                    <div class="form-group-modern chap-field-full">
                        <label class="form-label-modern">Image actuelle</label>
                        <div style="margin-bottom: 8px;">
                            <img src="{{ $magasinProduit->image }}" alt="" style="max-height: 120px; max-width: 100%; border-radius: 8px; border: 1px solid #e3e3e3;">
                        </div>
                    </div>
                    @endif

                    <div class="form-group-modern">
                        <label for="image_upload" class="form-label-modern">
                            Remplacer par un fichier
                        </label>
                        <input 
                            type="file" 
                            class="form-control form-control-modern @error('image_upload') is-invalid @enderror" 
                            id="image_upload" 
                            name="image_upload" 
                            accept="image/jpeg,image/png,image/gif,image/webp"
                        >
                        @error('image_upload')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint">
                            <i class="fas fa-lightbulb"></i>
                            JPG, PNG, GIF ou WebP — max. 5&nbsp;Mo. Laissez vide pour conserver l’image actuelle.
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label for="image" class="form-label-modern">
                            Ou URL de l'image (optionnel)
                        </label>
                        <input 
                            type="url" 
                            class="form-control form-control-modern @error('image') is-invalid @enderror" 
                            id="image" 
                            name="image" 
                            value="{{ old('image', $magasinProduit->image) }}"
                            placeholder="https://example.com/image.jpg"
                        >
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint">
                            <i class="fas fa-lightbulb"></i>
                            Priorité au fichier ci-dessus si les deux sont renseignés.
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4 class="form-section-title">
                    <i class="fas fa-align-left"></i>
                    Description
                </h4>

                <div class="form-group-modern">
                    <label for="description" class="form-label-modern">
                        Description du produit
                    </label>
                    <textarea 
                        class="form-control form-control-modern @error('description') is-invalid @enderror" 
                        id="description" 
                        name="description" 
                        rows="4"
                        placeholder="Décrivez votre produit en détail..."
                        maxlength="500"
                    >{{ old('description', $magasinProduit->detail) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">
                        <i class="fas fa-lightbulb"></i>
                        Une bonne description aide les clients à comprendre le produit
                    </div>
                    <div class="char-counter">
                        <span id="descCounter">0</span> / 500 caractères
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4 class="form-section-title">
                    <i class="fas fa-toggle-on"></i>
                    Statut et visibilité
                </h4>

                <div class="status-option">
                    <div class="status-info">
                        <div class="status-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="status-text">
                            <h4>Activer ce produit</h4>
                            <p>Le produit sera immédiatement visible et disponible à la vente</p>
                        </div>
                    </div>
                    <label class="toggle-switch">
                        <input 
                            type="checkbox" 
                            id="statut" 
                            name="statut" 
                            value="1" 
                            {{ old('statut', in_array($magasinProduit->statut, ['actif', 'active'], true)) ? 'checked' : '' }}
                        >
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>

            <div class="tips-card">
                <div class="tips-header">
                    <div class="tips-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Conseils pour modifier un produit</h4>
                </div>
                <div class="tips-content">
                    <ul>
                        <li>Utilisez des noms simples et compréhensibles par tous</li>
                        <li>La description doit être concise mais informative</li>
                        <li>Activez le produit seulement si vous êtes prêt à le vendre</li>
                        <li>Vérifiez la quantité en stock avant de mettre en ligne</li>
                    </ul>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-check"></i>
                    Mettre à jour le produit
                </button>
                <a href="{{ route('admin.magasin-produits.index') }}" class="btn-cancel">
                    <i class="fas fa-times"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Character counter for nom
    const nomInput = document.getElementById('nom');
    const nomCounter = document.getElementById('nomCounter');
    
    nomInput?.addEventListener('input', function() {
        nomCounter.textContent = this.value.length;
    });

    // Character counter for description
    const descInput = document.getElementById('description');
    const descCounter = document.getElementById('descCounter');
    
    descInput?.addEventListener('input', function() {
        descCounter.textContent = this.value.length;
    });

    // Initialize counters on page load
    if (nomInput?.value) {
        nomCounter.textContent = nomInput.value.length;
    }
    if (descInput?.value) {
        descCounter.textContent = descInput.value.length;
    }

    // Form validation feedback
    document.getElementById('editForm')?.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('.btn-submit');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mise à jour en cours...';
        submitBtn.disabled = true;
    });
</script>
@endsection