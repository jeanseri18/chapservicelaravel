@extends('layouts.admin')

@section('title', 'Mot de passe — ChapService')

@section('content')
<style>
    .profile-page .profile-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        border: 1px solid var(--line);
        max-width: 520px;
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
            <h1><i class="fas fa-key" style="color: var(--orange);"></i> Mot de passe</h1>
            <p class="mb-0 mt-2 opacity-90 small">Choisissez un mot de passe fort et unique.</p>
        </div>
        <div class="profile-card-body">
            @if (session('success'))
                <div class="alert alert-success border-0 mb-4" style="background: rgba(25, 135, 84, 0.12); color: #0f5132;">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.profile.password.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label">Mot de passe actuel</label>
                    <input type="password" name="current_password" id="current_password"
                           class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control" required autocomplete="new-password">
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-chap-primary">Mettre à jour</button>
                    <a href="{{ route('admin.profile.edit') }}" class="btn btn-chap-outline">Retour au profil</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
