@extends('layouts.admin')

@section('page-title', 'Magasins')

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
    .page-header p { opacity: 0.9; margin: 0; font-size: 14px; }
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
    .stat-card-icon.primary { background: rgba(32, 36, 44, 0.08); color: var(--ink); }
    .stat-card-icon.success { background: rgba(40, 167, 69, 0.1); color: #28a745; }
    .stat-card-icon.warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .stat-value { font-size: 28px; font-weight: 700; color: var(--ink); margin-bottom: 4px; }
    .stat-label { font-size: 13px; color: #6c757d; font-weight: 500; }
    .alert-custom {
        border-radius: 12px;
        border: none;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .alert-custom.success { background: var(--success); color: white; }
    .alert-custom.success .btn-close { filter: brightness(0) invert(1); opacity: 0.9; }
    .alert-custom.danger { background: #dc3545; color: white; }
    .alert-custom.danger .btn-close { filter: brightness(0) invert(1); opacity: 0.85; }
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
    .search-box { position: relative; max-width: 300px; }
    .search-box input {
        border-radius: 10px;
        border: 1px solid #dee2e6;
        padding: 10px 40px 10px 16px;
        font-size: 14px;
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
    .table-modern { margin: 0; }
    .table-modern thead { background: #f8f9fa; }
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
        transition: background 0.2s ease;
    }
    .table-modern tbody tr:hover { background: #f8f9fa; }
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
    .name-cell { font-weight: 600; color: var(--ink); }
    .store-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #495057;
        font-size: 13px;
    }
    .store-badge i { color: var(--orange); }
    .logo-thumb {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e9ecef;
        background: #f8f9fa;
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
    .status-badge.active { background: var(--success); color: white; }
    .status-badge.inactive { background: #6c757d; color: white; }
    .status-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }
    .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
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
    .btn-action.edit {
        background: rgba(255, 193, 7, 0.1);
        color: #ffc107;
        text-decoration: none;
    }
    .btn-action.edit:hover {
        background: #ffc107;
        color: #212529;
        transform: translateY(-2px);
    }
    .btn-action.delete {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }
    .btn-action.delete:hover {
        background: #dc3545;
        color: white;
    }
    .empty-state { text-align: center; padding: 60px 20px; color: #6c757d; }
    .empty-state-icon { font-size: 64px; color: #dee2e6; margin-bottom: 20px; }
    .empty-state h3 { font-size: 20px; color: #495057; margin-bottom: 10px; }
    @media (max-width: 768px) {
        .page-header { padding: 20px; }
        .page-header h1 { font-size: 22px; }
        .stats-container { grid-template-columns: 1fr; }
        .card-header-modern { flex-direction: column; align-items: flex-start; gap: 16px; }
        .search-box { max-width: 100%; }
    }
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="header-icon">
                <i class="fas fa-building"></i>
            </div>
            <div>
                <h1>Magasins</h1>
                <p>Points de vente (nom, logo) rattachés à un type de magasin</p>
            </div>
        </div>
        <a href="{{ route('admin.magasins.create') }}" class="btn-add-new">
            <i class="fas fa-plus"></i>
            Nouveau magasin
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert-custom success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert-custom danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ session('error') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
@endif

<div class="stats-container">
    <div class="stat-card">
        <div class="stat-card-icon primary"><i class="fas fa-building"></i></div>
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-label">Total magasins</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon success"><i class="fas fa-check-circle"></i></div>
        <div class="stat-value">{{ $stats['actifs'] }}</div>
        <div class="stat-label">Actifs</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon warning"><i class="fas fa-pause-circle"></i></div>
        <div class="stat-value">{{ $stats['inactifs'] }}</div>
        <div class="stat-label">Inactifs</div>
    </div>
</div>

<div class="card-modern">
    <div class="card-header-modern">
        <h5>
            <i class="fas fa-table"></i>
            Liste des magasins
        </h5>
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Rechercher..." class="form-control">
            <i class="fas fa-search"></i>
        </div>
    </div>
    <div class="table-responsive">
        @if($magasins->total() === 0)
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-store"></i></div>
                <h3>Aucun magasin</h3>
                <p>Créez un magasin pour y lier des produits.</p>
                <a href="{{ route('admin.magasins.create') }}" class="btn-add-new">
                    <i class="fas fa-plus"></i>
                    Créer un magasin
                </a>
            </div>
        @else
            <table class="table-modern table" id="dataTable" width="100%">
                <thead>
                    <tr>
                        <th style="text-align: left;">ID</th>
                        <th style="text-align: left;">Nom</th>
                        <th style="text-align: left;">Type</th>
                        <th style="text-align: left;">Logo</th>
                        <th style="text-align: left;">Statut</th>
                        <th style="text-align: left;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($magasins as $magasin)
                    <tr>
                        <td><span class="id-badge">#{{ $magasin->id }}</span></td>
                        <td class="name-cell">{{ $magasin->nom }}</td>
                        <td>
                            <span class="store-badge">
                                <i class="fas fa-tag"></i>
                                {{ $magasin->typeMagasin->nom }}
                            </span>
                        </td>
                        <td>
                            @if($magasin->logo)
                                <img src="{{ $magasin->logo }}" alt="" class="logo-thumb">
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            @if(in_array($magasin->statut, ['actif','active'], true))
                                <span class="status-badge active">Actif</span>
                            @else
                                <span class="status-badge inactive">Inactif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.magasins.show', $magasin) }}" class="btn-action view" title="Détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.magasins.edit', $magasin) }}" class="btn-action edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.magasins.destroy', $magasin) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ce magasin ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action delete" title="Supprimer">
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

@if($magasins->total() > 0)
    <div class="d-flex justify-content-center mt-4 px-2">
        {{ $magasins->withQueryString()->links() }}
    </div>
@endif

<script>
document.getElementById('searchInput')?.addEventListener('keyup', function() {
    const v = this.value.toLowerCase();
    document.querySelectorAll('#dataTable tbody tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(v) ? '' : 'none';
    });
});
</script>
@endsection
