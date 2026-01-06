@extends('layouts.admin')

@section('page-title', 'Nouvelle Offre de Service')

@section('content')
<style>
    .page-header-form {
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

    .form-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        border: none;
        overflow: hidden;
    }

    .form-card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 24px 30px;
        border-bottom: 2px solid #e9ecef;
    }

    .form-card-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #2F1E6F;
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
        color: #2F1E6F;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-section-title i {
        color: #F75508;
    }

    .form-group-modern {
        margin-bottom: 24px;
    }

    .form-label-modern {
        font-weight: 600;
        color: #2F1E6F;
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
        border-color: #F75508;
        box-shadow: 0 0 0 4px rgba(247, 85, 8, 0.1);
        background: white;
    }

    .form-actions-modern {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 1px solid #e9ecef;
    }

    .btn-modern-primary {
        background: linear-gradient(135deg, #2F1E6F 0%, #1a0f3d 100%);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        box-shadow: 0 2px 4px rgba(47, 30, 111, 0.3);
    }

    .btn-modern-primary:hover {
        background: linear-gradient(135deg, #1a0f3d 0%, #2F1E6F 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(47, 30, 111, 0.4);
    }

    .btn-modern-secondary {
        background: linear-gradient(135deg, #95a5a6, #7f8c8d);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        box-shadow: 0 2px 4px rgba(149, 165, 166, 0.3);
    }

    .btn-modern-secondary:hover {
        background: linear-gradient(135deg, #7f8c8d, #6c7b7d);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(149, 165, 166, 0.4);
    }

    .tips-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 1px solid #dee2e6;
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 2rem;
    }

    .tips-card h5 {
        color: #2F1E6F;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
    }

    .tips-card h5 i {
        color: #F75508;
    }

    .tip-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        font-size: 0.9rem;
        color: #495057;
    }

    .tip-item i {
        color: #28a745;
        font-size: 0.8rem;
        min-width: 16px;
    }

    .tip-item:last-child {
        margin-bottom: 0;
    }

    .form-control-modern.is-invalid {
        border-color: #dc3545;
        background: #fff5f5;
    }

    .btn-modern-primary {
        background: linear-gradient(135deg, #2F1E6F 0%, #1a0f3d 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(47, 30, 111, 0.3);
    }

    .btn-modern-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(47, 30, 111, 0.4);
        color: white;
    }

    .btn-modern-secondary {
        background: #6c757d;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-modern-secondary:hover {
        background: #5a6268;
        color: white;
        transform: translateY(-2px);
    }

    .form-actions-modern {
        display: flex;
        gap: 16px;
        justify-content: flex-end;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid #e9ecef;
    }

    .tips-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 1px solid #dee2e6;
        border-radius: 12px;
        padding: 20px;
        margin-top: 30px;
    }

    .tips-card h5 {
        color: #2F1E6F;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .tips-card .tip-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
        font-size: 13px;
        color: #495057;
    }

    .tips-card .tip-item:last-child {
        margin-bottom: 0;
    }

    .tips-card .tip-item i {
        color: #F75508;
        font-size: 14px;
        margin-top: 2px;
    }

    @media (max-width: 768px) {
        .page-header-form {
            padding: 20px;
        }
        
        .page-header-form h1 {
            font-size: 24px;
        }
        
        .form-card-body {
            padding: 20px;
        }
        
        .form-actions-modern {
            flex-direction: column;
        }
        
        .btn-modern-primary,
        .btn-modern-secondary {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="container-fluid">
    <div class="page-header-form">
        <div class="breadcrumb-custom">
            <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('admin.service-offres.index') }}">Offres de Service</a>
            <i class="fas fa-chevron-right"></i>
            <span>Créer</span>
        </div>
        <h1>
            <div class="header-icon">
                <i class="fas fa-plus"></i>
            </div>
            Nouvelle Offre de Service
        </h1>
        <p>Créez une nouvelle offre de service pour vos clients</p>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <h3>
                <i class="fas fa-cog"></i>
                Informations de l'offre
            </h3>
            <p>Les champs marqués d'une * sont obligatoires</p>
        </div>
        <div class="form-card-body">
            <form action="{{ route('admin.service-offres.store') }}" method="POST">
                @csrf

                <div class="form-section">
                    <h4 class="form-section-title">
                        <i class="fas fa-info-circle"></i>
                        Informations générales
                    </h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="nom" class="form-label-modern">
                                    Nom de l'offre
                                    <span class="required-star">*</span>
                                </label>
                                <input type="text" class="form-control-modern @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom') }}" required>
                                <div class="form-hint">
                                    <i class="fas fa-lightbulb"></i>
                                    Le nom de votre offre de service
                                </div>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group-modern">
                                <label for="service_id" class="form-label-modern">
                                    Service
                                    <span class="required-star">*</span>
                                </label>
                                <select class="form-control-modern @error('service_id') is-invalid @enderror" id="service_id" name="service_id" required>
                                    <option value="">Sélectionner un service</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                            {{ $service->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-hint">
                                    <i class="fas fa-list"></i>
                                    Choisissez le service associé à cette offre
                                </div>
                                @error('service_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group-modern">
                                <label for="prix" class="form-label-modern">
                                    Prix (FCFA)
                                    <span class="required-star">*</span>
                                </label>
                                <input type="number" step="0.01" class="form-control-modern @error('prix') is-invalid @enderror" id="prix" name="prix" value="{{ old('prix') }}" required>
                                <div class="form-hint">
                                    <i class="fas fa-money-bill-wave"></i>
                                    Prix de base de l'offre en FCFA
                                </div>
                                @error('prix')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="remise" class="form-label-modern">
                                    Remise (%)
                                </label>
                                <input type="number" step="0.01" min="0" max="100" class="form-control-modern @error('remise') is-invalid @enderror" id="remise" name="remise" value="{{ old('remise') }}">
                                <div class="form-hint">
                                    <i class="fas fa-percentage"></i>
                                    Remise optionnelle (0-100%)
                                </div>
                                @error('remise')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group-modern">
                                <label for="description" class="form-label-modern">
                                    Description
                                </label>
                                <textarea class="form-control-modern @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                                <div class="form-hint">
                                    <i class="fas fa-align-left"></i>
                                    Description détaillée de l'offre
                                </div>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group-modern">
                                <label for="statut" class="form-label-modern">
                                    Statut
                                </label>
                                <select class="form-control-modern @error('statut') is-invalid @enderror" id="statut" name="statut">
                                    <option value="1" {{ old('statut', 1) == 1 ? 'selected' : '' }}>Actif</option>
                                    <option value="0" {{ old('statut') == 0 ? 'selected' : '' }}>Inactif</option>
                                </select>
                                <div class="form-hint">
                                    <i class="fas fa-toggle-on"></i>
                                    État de l'offre (active/inactive)
                                </div>
                                @error('statut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions-modern">
                    <a href="{{ route('admin.service-offres.index') }}" class="btn-modern-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn-modern-primary">
                        <i class="fas fa-save"></i>
                        Créer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="tips-card">
        <h5>
            <i class="fas fa-lightbulb"></i>
            Conseils pour créer une offre de service
        </h5>
        <div class="tip-item">
            <i class="fas fa-check-circle"></i>
            <span>Choisissez un nom clair et descriptif pour votre offre</span>
        </div>
        <div class="tip-item">
            <i class="fas fa-check-circle"></i>
            <span>Associez l'offre au service approprié</span>
        </div>
        <div class="tip-item">
            <i class="fas fa-check-circle"></i>
            <span>Définissez un prix compétitif en FCFA</span>
        </div>
        <div class="tip-item">
            <i class="fas fa-check-circle"></i>
            <span>Ajoutez une remise si nécessaire (0-100%)</span>
        </div>
        <div class="tip-item">
            <i class="fas fa-check-circle"></i>
            <span>Rédigez une description détaillée et attrayante</span>
        </div>
        <div class="tip-item">
            <i class="fas fa-check-circle"></i>
            <span>Activez l'offre pour la rendre visible aux clients</span>
        </div>
    </div>
</div>
@endsection