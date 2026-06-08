@extends('layouts.admin')

@section('title', 'Administrateurs — ChapService')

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
    .page-header h1 { font-size: 28px; font-weight: 700; margin-bottom: 8px; display: flex; align-items: center; gap: 12px; }
    .page-header p { opacity: 0.9; margin: 0; font-size: 14px; }
    .header-icon {
        width: 50px; height: 50px;
        background: rgba(242, 69, 1, 0.2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px; color: var(--orange);
    }
    .btn-add-new {
        background: var(--orange);
        color: white; border: none; padding: 12px 24px; border-radius: 10px;
        font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(242, 69, 1, 0.3);
    }
    .btn-add-new:hover { color: white; transform: translateY(-2px); }
    .stats-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
    .stat-card {
        background: white; border-radius: 12px; padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e9ecef;
    }
    .stat-card-icon {
        width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center;
        font-size: 20px; margin-bottom: 12px;
    }
    .stat-card-icon.primary { background: rgba(32, 36, 44, 0.08); color: var(--ink); }
    .stat-card-icon.success { background: rgba(40, 167, 69, 0.1); color: #28a745; }
    .stat-card-icon.warning { background: rgba(255, 193, 7, 0.15); color: #856404; }
    .stat-value { font-size: 28px; font-weight: 700; color: var(--ink); margin-bottom: 4px; }
    .stat-label { font-size: 13px; color: #6c757d; font-weight: 500; }
    .alert-custom {
        border-radius: 12px; border: none; padding: 16px 20px; margin-bottom: 24px;
        display: flex; align-items: center; gap: 12px;
    }
    .alert-custom.success {
        background: var(--success);
        color: white;
    }
    .alert-custom.danger {
        background: #c82333;
        color: white;
    }
    .card-modern { background: white; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); overflow: hidden; }
    .card-header-modern {
        background: var(--cream);
        padding: 20px 24px; border-bottom: 2px solid #e9ecef;
    }
    .card-header-modern h5 { margin: 0; font-size: 18px; font-weight: 600; color: var(--ink); display: flex; align-items: center; gap: 10px; }
    .search-box { position: relative; max-width: 300px; }
    .search-box input { border-radius: 10px; border: 1px solid #dee2e6; padding: 10px 40px 10px 16px; font-size: 14px; width: 100%; }
    .search-box i { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #6c757d; }
    .table-modern { margin: 0; }
    .table-modern thead { background: #f8f9fa; }
    .table-modern thead th {
        border: none; padding: 16px 20px; font-weight: 600; font-size: 13px;
        text-transform: uppercase; letter-spacing: 0.5px; color: var(--ink);
    }
    .table-modern tbody tr { border-bottom: 1px solid #f0f0f0; }
    .table-modern tbody tr:hover { background: #f8f9fa; }
    .table-modern tbody td { padding: 18px 20px; vertical-align: middle; border: none; font-size: 14px; }
    .id-badge {
        background: var(--cream-dark);
        color: #495057; padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 13px;
    }
    .name-cell { font-weight: 600; color: var(--ink); }
    .status-badge {
        padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .status-badge.active { background: var(--success); color: white; }
    .status-badge.inactive { background: #6c757d; color: white; }
    .action-buttons { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .btn-action {
        width: 36px; height: 36px; border-radius: 8px; border: none;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 14px; cursor: pointer; transition: all 0.2s ease;
    }
    .btn-action.edit { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .btn-action.edit:hover { background: #ffc107; color: #212529; }
    .btn-action.delete { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
    .btn-action.delete:hover { background: #dc3545; color: white; }
    .btn-action.toggle { background: rgba(242, 69, 1, 0.12); color: var(--orange); }
    .btn-action.toggle:hover { background: var(--orange); color: white; }
    .badge-you { font-size: 11px; background: rgba(32, 36, 44, 0.08); color: var(--ink); padding: 4px 8px; border-radius: 6px; font-weight: 700; }
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="header-icon"><i class="fas fa-user-shield"></i></div>
            <div>
                <h1>Administrateurs</h1>
                <p>Créer, modifier, bloquer ou supprimer les comptes administrateur</p>
            </div>
        </div>
        <a href="{{ route('admin.admins.create') }}" class="btn-add-new">
            <i class="fas fa-plus"></i> Nouvel administrateur
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert-custom success" role="alert">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="alert-custom danger" role="alert">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

<div class="stats-container">
    <div class="stat-card">
        <div class="stat-card-icon primary"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-label">Total</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon success"><i class="fas fa-check"></i></div>
        <div class="stat-value">{{ $stats['actifs'] }}</div>
        <div class="stat-label">Actifs</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon warning"><i class="fas fa-ban"></i></div>
        <div class="stat-value">{{ $stats['bloques'] }}</div>
        <div class="stat-label">Bloqués</div>
    </div>
</div>

<div class="card-modern">
    <div class="card-header-modern d-flex flex-wrap justify-content-between align-items-center gap-3">
        <h5><i class="fas fa-table"></i> Liste des administrateurs</h5>
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Rechercher..." class="form-control">
            <i class="fas fa-search"></i>
        </div>
    </div>
    <div class="table-responsive">
        @if($admins->total() === 0)
            <div class="text-center py-5 text-muted">Aucun administrateur.</div>
        @else
            <table class="table-modern table" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                    <tr>
                        <td><span class="id-badge">#{{ $admin->id }}</span></td>
                        <td class="name-cell">
                            {{ $admin->nom }}
                            @if($admin->id === auth()->id())
                                <span class="badge-you ms-1">Vous</span>
                            @endif
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $admin->adminRoleLabel() }}</span></td>
                        <td>{{ $admin->email }}</td>
                        <td>{{ $admin->numero }}</td>
                        <td>
                            @if($admin->statut === 'actif')
                                <span class="status-badge active">Actif</span>
                            @else
                                <span class="status-badge inactive">Bloqué</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                @if($admin->isSuperAdmin() && ! auth()->user()->isSuperAdmin())
                                    <span class="text-muted small" title="Modification réservée au super-admin">—</span>
                                @else
                                <a href="{{ route('admin.admins.edit', $admin) }}" class="btn-action edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if($admin->id !== auth()->id() && (! $admin->isSuperAdmin() || auth()->user()->isSuperAdmin()))
                                    <form action="{{ route('admin.admins.toggle-statut', $admin) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-action toggle" title="{{ $admin->statut === 'actif' ? 'Bloquer' : 'Débloquer' }}">
                                            <i class="fas fa-{{ $admin->statut === 'actif' ? 'lock' : 'unlock' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Supprimer définitivement cet administrateur ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action delete" title="Supprimer">
                                            <i class="fas fa-trash"></i>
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

@if($admins->total() > 0)
    <div class="d-flex justify-content-center mt-4 px-2">
        {{ $admins->withQueryString()->links() }}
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
