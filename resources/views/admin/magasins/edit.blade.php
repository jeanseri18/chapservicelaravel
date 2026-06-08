@extends('layouts.admin')

@section('page-title', 'Modifier le magasin')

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
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
    }
    .breadcrumb-custom a:hover { color: var(--orange); }
    .breadcrumb-custom i { font-size: 11px; }
    .page-header-form h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .page-header-form p { opacity: 0.9; margin: 0; font-size: 14px; }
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
    .form-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        border: none;
        overflow: hidden;
        max-width: 900px;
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
    .form-card-header p { margin: 8px 0 0; font-size: 13px; color: #6c757d; }
    .form-card-body { padding: 30px; }
    .form-label-modern {
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 8px;
        font-size: 14px;
    }
    .required-star { color: #dc3545; }
    .form-control-modern {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        background: #f8f9fa;
        width: 100%;
    }
    .form-control-modern:focus {
        outline: none;
        border-color: var(--orange);
        box-shadow: 0 0 0 4px rgba(242, 69, 1, 0.1);
        background: white;
    }
    .form-hint {
        font-size: 12px;
        color: #6c757d;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .logo-preview-box {
        padding: 12px;
        background: #f8f9fa;
        border-radius: 12px;
        border: 1px solid #e9ecef;
        display: inline-block;
    }
    .logo-preview-box img { max-height: 120px; border-radius: 8px; }
    .form-actions {
        display: flex;
        gap: 12px;
        padding-top: 24px;
        border-top: 2px solid #e9ecef;
        margin-top: 8px;
        flex-wrap: wrap;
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
        cursor: pointer;
    }
    .btn-submit:hover { filter: brightness(1.05); color: white; }
    .btn-cancel {
        background: white;
        color: #6c757d;
        border: 2px solid #e9ecef;
        padding: 14px 28px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-cancel:hover { background: #f8f9fa; color: #495057; }
    .form-group-modern { margin-bottom: 0; }
</style>

<div class="page-header-form">
    <div class="breadcrumb-custom">
        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> Accueil</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.magasins.index') }}">Magasins</a>
        <i class="fas fa-chevron-right"></i>
        <span>Modifier</span>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="header-icon"><i class="fas fa-building"></i></div>
        <div>
            <h1>{{ $magasin->nom }}</h1>
            <p>Mettre à jour le point de vente</p>
        </div>
    </div>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h3><i class="fas fa-pen-to-square"></i> Informations</h3>
        <p>Logo : fichier prioritaire sur l’URL si les deux sont renseignés</p>
    </div>
    <div class="form-card-body">
        <form method="POST" action="{{ route('admin.magasins.update', $magasin) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @if(!empty($returnToMagasinShow))
                <input type="hidden" name="return_to_magasin_show" value="1">
            @endif
            <div class="chap-form-grid mb-4">
                <div class="form-group-modern">
                    <label for="nom" class="form-label-modern">Nom du magasin <span class="required-star">*</span></label>
                    <input type="text" name="nom" id="nom" value="{{ old('nom', $magasin->nom) }}" required maxlength="255"
                           class="form-control form-control-modern @error('nom') is-invalid @enderror">
                    @error('nom')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="form-group-modern">
                    <label for="type_magasin_id" class="form-label-modern">Type de magasin <span class="required-star">*</span></label>
                    <select name="type_magasin_id" id="type_magasin_id" required
                            class="form-control form-control-modern @error('type_magasin_id') is-invalid @enderror">
                        @foreach($typeMagasins as $t)
                            <option value="{{ $t->id }}" {{ old('type_magasin_id', $magasin->type_magasin_id) == $t->id ? 'selected' : '' }}>{{ $t->nom }}</option>
                        @endforeach
                    </select>
                    @error('type_magasin_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                @if($magasin->logo)
                <div class="form-group-modern chap-field-full">
                    <span class="form-label-modern d-block mb-2">Logo actuel</span>
                    <div class="logo-preview-box">
                        <img src="{{ $magasin->logo }}" alt="">
                    </div>
                </div>
                @endif
                <div class="form-group-modern chap-field-full">
                    <label for="logo_upload" class="form-label-modern">Nouveau logo (fichier)</label>
                    <input type="file" name="logo_upload" id="logo_upload" accept="image/jpeg,image/png,image/gif,image/webp"
                           class="form-control form-control-modern @error('logo_upload') is-invalid @enderror">
                    @error('logo_upload')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="form-group-modern chap-field-full">
                    <label for="logo" class="form-label-modern">Ou URL du logo</label>
                    <input type="url" name="logo" id="logo" value="{{ old('logo', $magasin->logo) }}" placeholder="https://..."
                           class="form-control form-control-modern @error('logo') is-invalid @enderror">
                    @error('logo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="form-group-modern chap-field-full">
                    <div class="form-check form-switch pt-1">
                        <input class="form-check-input" type="checkbox" name="statut" id="statut" value="1"
                               {{ old('statut', in_array($magasin->statut, ['actif','active'], true)) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="statut">Magasin actif</label>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Enregistrer</button>
                <a href="{{ route('admin.magasins.index') }}" class="btn-cancel">Retour à la liste</a>
            </div>
        </form>
    </div>
</div>
@endsection
