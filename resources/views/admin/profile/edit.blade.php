@extends('layouts.admin')

@section('title', 'Mon profil — ChapService')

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
    }
    .profile-page .btn-chap-outline:hover { background: var(--cream); color: var(--ink); }
</style>

<div class="profile-page">
    <div class="profile-card">
        <div class="profile-card-header">
            <h1><i class="fas fa-user-edit" style="color: var(--orange);"></i> Mon profil</h1>
            <p class="mb-0 mt-2 opacity-90 small">Modifiez vos informations de compte.</p>
        </div>
        <div class="profile-card-body">
            @if (session('success'))
                <div class="alert alert-success border-0 mb-4" style="background: rgba(25, 135, 84, 0.12); color: #0f5132;">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="chap-form-grid mb-4">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom complet</label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom', $user->nom) }}"
                               class="form-control @error('nom') is-invalid @enderror" required autocomplete="name">
                        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="numero" class="form-label">Téléphone</label>
                        <input type="text" name="numero" id="numero" value="{{ old('numero', $user->numero) }}"
                               class="form-control @error('numero') is-invalid @enderror" required autocomplete="tel">
                        @error('numero')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse <span class="text-muted fw-normal">(optionnel)</span></label>
                        <textarea name="adresse" id="adresse" rows="2" class="form-control @error('adresse') is-invalid @enderror"
                                  autocomplete="street-address">{{ old('adresse', $user->adresse) }}</textarea>
                        @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-chap-primary">Enregistrer</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-chap-outline">Annuler</a>
                    <a href="{{ route('admin.profile.password.edit') }}" class="btn btn-chap-outline ms-auto">
                        <i class="fas fa-key me-1"></i> Changer le mot de passe
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
