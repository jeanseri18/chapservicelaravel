@extends('layouts.admin')

@section('content')
<style>
    .page-header {
        background: var(--ink);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        color: white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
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
        background: rgba(242, 69, 1, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--orange);
    }

    .btn-add-new {
        background: var(--orange);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(242, 69, 1, 0.3);
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-add-new:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(242, 69, 1, 0.4);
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
        background: rgba(32, 36, 44, 0.08);
        color: var(--ink);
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
        color: var(--ink);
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
        background: var(--success);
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
        background: var(--cream);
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
        color: var(--ink);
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
        border-color: var(--orange);
        box-shadow: 0 0 0 3px rgba(242, 69, 1, 0.1);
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
        color: var(--ink);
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
        background: var(--cream-dark);
        color: #495057;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        display: inline-block;
    }

    .name-cell {
        font-weight: 600;
        color: var(--ink);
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
        background: var(--success);
        color: white;
    }

    .status-badge.inactive {
        background: #6c757d;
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
                <i class="fas fa-store"></i>
            </div>
            <div>
                <h1>Produits Magasins</h1>
                <p>Gérez les produits de vos magasins</p>
            </div>
        </div>
        <a href="{{ route('admin.magasin-produits.create') }}" class="btn-add-new">
            <i class="fas fa-plus"></i>
            Nouveau produit
        </a>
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
                <i class="fas fa-store"></i>
            </div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Total produits</div>
        </div>
        <div class="stat-card">
            <div class="stat-card-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value">{{ $stats['actifs'] }}</div>
            <div class="stat-label">Actifs</div>
        </div>
        <div class="stat-card">
            <div class="stat-card-icon warning">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-value">{{ $stats['stock_faible'] }}</div>
            <div class="stat-label">Stock faible</div>
        </div>
        <div class="stat-card">
            <div class="stat-card-icon info">
                <i class="fas fa-coins"></i>
            </div>
            <div class="stat-value" style="font-size: 0.95rem; line-height: 1.35;">{{ chap_money_short($stats['prix_moyen']) }}</div>
            <div class="stat-label">Prix moyen</div>
        </div>
    </div>

    <div class="card-modern">
        <div class="card-header-modern">
            <h5>
                <i class="fas fa-table"></i>
                Liste des produits magasins
            </h5>
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Rechercher..." class="form-control">
                <i class="fas fa-search"></i>
            </div>
        </div>
        <div class="table-responsive">
            @if($magasinProduits->total() === 0)
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3>Aucun produit</h3>
                    <p>Commencez par créer votre premier produit magasin</p>
                    <a href="{{ route('admin.magasin-produits.create') }}" class="btn-add-new">
                        <i class="fas fa-plus"></i>
                        Créer un produit
                    </a>
                </div>
            @else
                <table class="table-modern table" id="dataTable" width="100%">
                    <thead>
                        <tr>
                            <th style="text-align: left;">ID</th>
                            <th style="text-align: left;">Nom</th>
                            <th style="text-align: left;">Magasin</th>
                            <th style="text-align: left;">Prix</th>
                            <th style="text-align: left;">Quantité</th>
                            <th style="text-align: left;">Image</th>
                            <th style="text-align: left;">Statut</th>
                            <th style="text-align: left;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($magasinProduits as $magasinProduit)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $magasinProduit->id }}</span>
                            </td>
                            <td>
                                <span class="product-badge">
                                    <i class="fas fa-box"></i>
                                    {{ $magasinProduit->nom }}
                                </span>
                            </td>
                            <td>
                                <span class="store-badge">
                                    <i class="fas fa-building"></i>
                                    {{ $magasinProduit->magasin->nom }}
                                    <small class="text-muted d-block">{{ $magasinProduit->magasin->typeMagasin->nom }}</small>
                                </span>
                            </td>
                            <td>
                                <span class="price-badge">
                                    {{ chap_money($magasinProduit->prix) }}
                                </span>
                            </td>
                            <td>
                                @if($magasinProduit->quantite <= 5)
                                    <span class="stock-badge low">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        {{ $magasinProduit->quantite }}
                                    </span>
                                @else
                                    <span class="stock-badge normal">
                                        <i class="fas fa-boxes"></i>
                                        {{ $magasinProduit->quantite }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($magasinProduit->image)
                                    <img src="{{ $magasinProduit->image }}" alt="{{ $magasinProduit->nom }}" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <span class="text-muted">Pas d'image</span>
                                @endif
                            </td>
                            <td>
                                @if(in_array($magasinProduit->statut, ['actif', 'active'], true))
                                    <span class="status-badge active">
                                        <i class="fas fa-check-circle"></i>
                                        Actif
                                    </span>
                                @else
                                    <span class="status-badge danger">
                                        <i class="fas fa-times-circle"></i>
                                        Inactif
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.magasin-produits.show', $magasinProduit) }}" 
                                       class="btn-action view" 
                                       title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.magasin-produits.edit', $magasinProduit) }}" 
                                       class="btn-action edit"
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.magasin-produits.destroy', $magasinProduit) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit magasin ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn-action delete"
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    @if($magasinProduits->total() > 0)
        <div class="d-flex justify-content-center mt-4 px-2">
            {{ $magasinProduits->withQueryString()->links() }}
        </div>
    @endif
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