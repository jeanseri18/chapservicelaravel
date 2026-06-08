@extends('layouts.admin')

@section('title', 'Nouvel administrateur — ChapService')

@section('content')
<style>
    .profile-page .profile-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        border: 1px solid var(--line);
        max-width: 640px;
        overflow: hidden;
    }
    .profile-page .profile-card-header {
        background: var(--ink);
        color: var(--white);
        padding: 1.5rem 1.75rem;
    }
    .profile-page .profile-card-header h1 {
        font-size: 1.35rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }
    .profile-page .profile-card-body { padding: 1.75rem; }
    .profile-page .form-label { font-weight: 600; color: var(--ink); font-size: 0.875rem; }
    .profile-page .btn-chap-primary {
        background: var(--orange);
        border: none;
        color: var(--white);
        font-weight: 700;
        padding: 0.55rem 1.35rem;
        border-radius: 999px;
        box-shadow: 0 4px 16px rgba(242, 69, 1, 0.35);
    }
    .profile-page .btn-chap-primary:hover { color: var(--white); filter: brightness(1.05); }
    .profile-page .btn-chap-outline {
        background: transparent;
        border: 1px solid var(--line);
        color: var(--ink);
        font-weight: 600;
        padding: 0.55rem 1.15rem;
        border-radius: 10px;
        text-decoration: none;
    }
    .profile-page .btn-chap-outline:hover { background: var(--cream); color: var(--ink); }
</style>

<div class="profile-page">
    <div class="profile-card">
        <div class="profile-card-header">
            <h1><i class="fas fa-user-plus" style="color: var(--orange);"></i> Nouvel administrateur</h1>
            <p class="mb-0 mt-2 opacity-90 small">Le compte sera créé avec le rôle administrateur.</p>
        </div>
        <div class="profile-card-body">
            <form method="POST" action="{{ route('admin.admins.store') }}">
                @csrf

                <div class="chap-form-grid mb-4">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom complet</label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom') }}" class="form-control @error('nom') is-invalid @enderror" required autocomplete="name">
                        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="numero" class="form-label">Téléphone</label>
                        <input type="text" name="numero" id="numero" value="{{ old('numero') }}" class="form-control @error('numero') is-invalid @enderror" required autocomplete="tel">
                        @error('numero')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse <span class="text-muted fw-normal">(optionnel)</span></label>
                        <textarea name="adresse" id="adresse" rows="2" class="form-control @error('adresse') is-invalid @enderror">{{ old('adresse') }}</textarea>
                        @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="admin_role" class="form-label">Type d’administrateur</label>
                        <select name="admin_role" id="admin_role" class="form-select @error('admin_role') is-invalid @enderror" required>
                            @foreach($adminRoleOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('admin_role', 'gestionnaire') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('admin_role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <small class="text-muted d-block mt-2">
                            <strong>Super administrateur</strong> : accès complet et attribution des rôles.
                            <strong>Gestionnaire</strong> : gestion du contenu et des opérations (sans attribuer le rôle super-admin).
                            <strong>Lecteur</strong> : consultation (restrictions fines pourront être ajoutées plus tard).
                        </small>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-chap-primary">Créer</button>
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-chap-outline">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
