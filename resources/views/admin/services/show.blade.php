@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Détails du Service</h1>
        <div>
            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-warning">Modifier</a>
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Informations du service</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>ID:</strong></td>
                            <td>{{ $service->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nom:</strong></td>
                            <td>{{ $service->nom }}</td>
                        </tr>
                        <tr>
                            <td><strong>Type de service:</strong></td>
                            <td>{{ $service->typeService->nom }}</td>
                        </tr>
                        <tr>
                            <td><strong>Prix:</strong></td>
                            <td>{{ number_format($service->prix, 2) }} FCFA</td>
                        </tr>
                        <tr>
                            <td><strong>Statut:</strong></td>
                            <td>
                                @if($service->statut)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-danger">Inactif</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Description</h5>
                    <p>{{ $service->description ?? 'Aucune description' }}</p>
                    
                    <h5>Dates</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Créé le:</strong></td>
                            <td>{{ $service->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Mis à jour le:</strong></td>
                            <td>{{ $service->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5>Actions</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
        </div>
    </div>
</div>
@endsection