@extends('layouts.admin')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Tableau de bord</h1>
        <p>Bienvenue dans l'espace d'administration</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon services"></div>
            <div class="stat-content">
                <h3>{{ $stats['total_services'] }}</h3>
                <p>Services</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon produits"></div>
            <div class="stat-content">
                <h3>{{ $stats['total_produits'] }}</h3>
                <p>Produits Magasin</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon prestations"></div>
            <div class="stat-content">
                <h3>{{ $stats['prestations_en_attente'] }}</h3>
                <p>Prestations en attente</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon commandes"></div>
            <div class="stat-content">
                <h3>{{ $stats['commandes_magasin'] }}</h3>
                <p>Commandes Magasin</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon paiements"></div>
            <div class="stat-content">
                <h3>{{ $stats['paiements_effectues'] }}</h3>
                <p>Paiements effectués</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon validees"></div>
            <div class="stat-content">
                <h3>{{ $stats['prestations_validees'] }}</h3>
                <p>Prestations validées</p>
            </div>
        </div>
    </div>

    <div class="dashboard-sections">
        <div class="section">
            <h2>Prestations récentes</h2>
            <div class="table-container">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Service</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_prestations as $prestation)
                        <tr>
                            <td>{{ $prestation->nom_client }}</td>
                            <td>{{ $prestation->service->nom }}</td>
                            <td>{{ number_format($prestation->prix, 2, ',', ' ') }} FCFA</td>
                            <td>
                                <span class="status status-{{ $prestation->statut }}">
                                    {{ ucfirst($prestation->statut) }}
                                </span>
                            </td>
                            <td>{{ $prestation->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <h2>Commandes récentes</h2>
            <div class="table-container">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Montant</th>
                            <th>Produits</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_commandes as $commande)
                        <tr>
                            <td>{{ $commande->nom_client }}</td>
                            <td>{{ number_format($commande->montant_total, 2, ',', ' ') }} FCFA</td>
                            <td>{{ $commande->total_produits }}</td>
                            <td>
                                <span class="status status-{{ $commande->statut }}">
                                    {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                                </span>
                            </td>
                            <td>{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-container {
    padding: 30px;
    max-width: 1400px;
    margin: 0 auto;
}

.dashboard-header {
    margin-bottom: 30px;
}

.dashboard-header h1 {
    color: #2F1E6F;
    font-size: 32px;
    margin-bottom: 10px;
}

.dashboard-header p {
    color: #666;
    font-size: 16px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    gap: 20px;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon.services {
    background: linear-gradient(135deg, #F75508, #ff8533);
}

.stat-icon.produits {
    background: linear-gradient(135deg, #2F1E6F, #4a3a9f);
}

.stat-icon.prestations {
    background: linear-gradient(135deg, #ff9500, #ffb833);
}

.stat-icon.commandes {
    background: linear-gradient(135deg, #34c759, #66d98a);
}

.stat-icon.paiements {
    background: linear-gradient(135deg, #5856d6, #8a89e8);
}

.stat-icon.validees {
    background: linear-gradient(135deg, #30d158, #66e88a);
}

.stat-content h3 {
    font-size: 28px;
    color: #2F1E6F;
    margin-bottom: 5px;
}

.stat-content p {
    color: #666;
    font-size: 14px;
}

.dashboard-sections {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.section {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.section h2 {
    color: #2F1E6F;
    font-size: 20px;
    margin-bottom: 20px;
}

.table-container {
    overflow-x: auto;
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
}

.dashboard-table th {
    background: #f8f9fa;
    color: #2F1E6F;
    font-weight: 600;
    padding: 12px;
    text-align: left;
    border-bottom: 2px solid #e9ecef;
}

.dashboard-table td {
    padding: 12px;
    border-bottom: 1px solid #e9ecef;
}

.status {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-en_attente {
    background: #fff3cd;
    color: #856404;
}

.status-validee {
    background: #d4edda;
    color: #155724;
}

.status-refusee {
    background: #f8d7da;
    color: #721c24;
}

@media (max-width: 768px) {
    .dashboard-sections {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection