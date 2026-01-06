@extends('layouts.admin')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #2F1E6F 0%, #1a0f3d 100%);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        color: white;
        box-shadow: 0 10px 30px rgba(47, 30, 111, 0.2);
    }

    .page-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-header p {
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

    .btn-add-new {
        background: linear-gradient(135deg, #F75508 0%, #e04400 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(247, 85, 8, 0.3);
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-add-new:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(247, 85, 8, 0.4);
        color: white;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .stat-card-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 12px;
    }

    .stat-card-icon.primary {
        background: rgba(47, 30, 111, 0.1);
        color: #2F1E6F;
    }

    .stat-card-icon.success {
        background: rgba(40, 167, 69, 0.1);
        color: #28a745;
    }

    .stat-card-icon.warning {
        background: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #2F1E6F;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 13px;
        color: #6c757d;
        font-weight: 500;
    }

    .alert-custom {
        border-radius: 12px;
        border: none;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideDown 0.3s ease;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.15);
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-custom.success {
        background: linear-gradient(135deg, #28a745 0%, #20873a 100%);
        color: white;
    }

    .alert-custom i {
        font-size: 20px;
    }

    .alert-custom .btn-close {
        filter: brightness(0) invert(1);
    }

    .card-modern {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        border: none;
        overflow: hidden;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px 24px;
        border-bottom: 2px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-header-modern h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #2F1E6F;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .search-box {
        position: relative;
        max-width: 300px;
    }

    .search-box input {
        border-radius: 10px;
        border: 1px solid #dee2e6;
        padding: 10px 40px 10px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        width: 100%;
    }

    .search-box input:focus {
        outline: none;
        border-color: #F75508;
        box-shadow: 0 0 0 3px rgba(247, 85, 8, 0.1);
    }

    .search-box i {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }

    .table-modern {
        margin: 0;
    }

    .table-modern thead {
        background: #f8f9fa;
    }

    .table-modern thead th {
        border: none;
        padding: 16px 20px;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #2F1E6F;
    }

    .table-modern tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.2s ease;
    }

    .table-modern tbody tr:hover {
        background: #f8f9fa;
    }

    .table-modern tbody td {
        padding: 18px 20px;
        vertical-align: middle;
        border: none;
        font-size: 14px;
    }

    .id-badge {
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        color: #495057;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        display: inline-block;
    }

    .name-cell {
        font-weight: 600;
        color: #2F1E6F;
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-badge.active {
        background: linear-gradient(135deg, #28a745 0%, #20873a 100%);
        color: white;
    }

    .status-badge.inactive {
        background: linear-gradient(135deg, #6c757d 0%, #545b62 100%);
        color: white;
    }

    .status-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: flex-start;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-action.view {
        background: rgba(23, 162, 184, 0.1);
        color: #17a2b8;
    }

    .btn-action.view:hover {
        background: #17a2b8;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
    }

    .btn-action.edit {
        background: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }

    .btn-action.edit:hover {
        background: #ffc107;
        color: #212529;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
    }

    .btn-action.delete {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }

    .btn-action.delete:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-state-icon {
        font-size: 64px;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 20px;
        color: #495057;
        margin-bottom: 10px;
    }

    .empty-state p {
        font-size: 14px;
        margin-bottom: 24px;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }

        .page-header h1 {
            font-size: 22px;
        }

        .stats-container {
            grid-template-columns: 1fr;
        }

        .table-modern {
            font-size: 13px;
        }

        .action-buttons {
            flex-direction: column;
            gap: 6px;
        }

        .search-box {
            max-width: 100%;
            margin-bottom: 16px;
        }

        .card-header-modern {
            flex-direction: column;
            gap: 16px;
            align-items: flex-start;
        }
    }
</style>

<div class="container-fluid">
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="header-icon">
                <i class="fas fa-tools"></i>
            </div>
            <div>
                <h1>Prestations</h1>
                <p>Gérez les prestations proposées par votre plateforme</p>
            </div>
        </div>
    </div>
</div>

    @if(session('success'))
        <div class="alert-custom success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-card-icon primary">
                <i class="fas fa-tools"></i>
            </div>
            <div class="stat-value">{{ $prestations->count() }}</div>
            <div class="stat-label">Total prestations</div>
        </div>
        <div class="stat-card">
            <div class="stat-card-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value">{{ $prestations->where('statut', 'validée')->count() }}</div>
            <div class="stat-label">Validées</div>
        </div>
        <div class="stat-card">
            <div class="stat-card-icon warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-value">{{ $prestations->where('statut', 'en_attente')->count() }}</div>
            <div class="stat-label">En attente</div>
        </div>
        <div class="stat-card">
            <div class="stat-card-icon info">
                <i class="fas fa-euro-sign"></i>
            </div>
            <div class="stat-value">{{ number_format($prestations->sum('prix'), 2) }}€</div>
            <div class="stat-label">Total revenus</div>
        </div>
    </div>

    <div class="card-modern">
        <div class="card-header-modern">
            <h5>
                <i class="fas fa-table"></i>
                Liste des prestations
            </h5>
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Rechercher..." class="form-control">
                <i class="fas fa-search"></i>
            </div>
        </div>
        <div class="table-responsive">
            @if($prestations->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Aucune prestation</h3>
                 
                </div>
            @else
                <table class="table-modern table" id="dataTable" width="100%">
                    <thead>
                        <tr>
                            <th style="text-align: left;">ID</th>
                            <th style="text-align: left;">Client</th>
                            <th style="text-align: left;">Service</th>
                            <th style="text-align: left;">Offre</th>
                            <th style="text-align: left;">Prix</th>
                            <th style="text-align: left;">Quantité</th>
                            <th style="text-align: left;">Statut</th>
                            <th style="text-align: left;">Date</th>
                            <th style="text-align: left;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prestations as $prestation)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $prestation->id }}</span>
                            </td>
                            <td class="name-cell">
                                <div class="client-info">
                                    <div class="client-name">{{ $prestation->nom_client }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="service-badge">
                                    <i class="fas fa-concierge-bell"></i>
                                    {{ $prestation->service->nom }}
                                </span>
                            </td>
                            <td>
                                <span class="offer-badge">
                                    {{ $prestation->serviceOffre->nom ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="price-badge">
                                    {{ number_format($prestation->prix, 2, ',', ' ') }} €
                                </span>
                            </td>
                            <td>
                                <span class="qty-badge">
                                    {{ $prestation->quantite }}
                                </span>
                            </td>
                            <td>
                                @if($prestation->statut === 'en_attente')
                                    <span class="status-badge warning">
                                        <i class="fas fa-hourglass-start"></i>
                                        En attente
                                    </span>
                                @elseif($prestation->statut === 'validée')
                                    <span class="status-badge active">
                                        <i class="fas fa-check-circle"></i>
                                        Validée
                                    </span>
                                @elseif($prestation->statut === 'refusée')
                                    <span class="status-badge danger">
                                        <i class="fas fa-times-circle"></i>
                                        Refusée
                                    </span>
                                @else
                                    <span class="status-badge inactive">
                                        {{ ucfirst($prestation->statut) }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="date-badge">
                                    <i class="fas fa-calendar"></i>
                                    {{ $prestation->created_at->format('d/m/Y H:i') }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.prestations.show', $prestation) }}" 
                                       class="btn-action view" 
                                       title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($prestation->statut === 'en_attente')
                                        <form action="{{ route('admin.prestations.valider', $prestation) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Valider cette prestation ?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" 
                                                    class="btn-action success"
                                                    title="Valider">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.prestations.refuser', $prestation) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Refuser cette prestation ?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" 
                                                    class="btn-action danger"
                                                    title="Refuser">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

<script>
    // Simple search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#dataTable tbody tr');
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });
</script>
@endsection