@extends('layouts.admin')

@section('title', 'Tableau de bord — ChapService')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Tableau de bord</h1>
        <p>Vue d’ensemble : activité globale, magasins et services</p>
    </div>

    {{-- Vue globale --}}
    <section class="dashboard-block" aria-labelledby="dash-global">
        <h2 id="dash-global" class="dashboard-block__title">Vue globale</h2>
        <div class="stats-grid stats-grid--global">
            <div class="stat-card">
                <div class="stat-icon users"></div>
                <div class="stat-content">
                    <h3>{{ $global['utilisateurs'] }}</h3>
                    <p>Utilisateurs</p>
                    <span class="stat-sub">{{ $global['clients'] }} clients</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon commandes"></div>
                <div class="stat-content">
                    <h3>{{ $global['commandes_magasin'] }}</h3>
                    <p>Commandes magasin</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon prestations"></div>
                <div class="stat-content">
                    <h3>{{ $global['prestations_total'] }}</h3>
                    <p>Demandes de prestations</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon volume"></div>
                <div class="stat-content">
                    <h3 class="stat-amount">{{ chap_money($global['volume_commandes_magasin']) }}</h3>
                    <p>Volume commandes magasin</p>
                    <span class="stat-sub">Σ montants des commandes</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon validees"></div>
                <div class="stat-content">
                    <h3 class="stat-amount">{{ chap_money($global['ca_prestations_validees']) }}</h3>
                    <p>CA prestations validées</p>
                    <span class="stat-sub">Σ prix × quantité (statut validée)</span>
                </div>
            </div>
        </div>
    </section>

    <div class="charts-section">
        <div class="chart-card chart-card--wide">
            <h2>Activité sur 30 jours</h2>
            <p class="chart-hint">Prestations et commandes magasin créées par jour</p>
            <div class="chart-canvas-wrap">
                <canvas id="chartActivite" height="120"></canvas>
            </div>
        </div>
        <div class="chart-card chart-card--wide">
            <h2>Répartition des prestations</h2>
            <p class="chart-hint">Selon le statut</p>
            @if(!empty($chart['status_data']) && array_sum($chart['status_data']) > 0)
                <div class="chart-canvas-wrap chart-canvas-wrap--donut">
                    <canvas id="chartStatuts"></canvas>
                </div>
            @else
                <p class="chart-empty">Aucune prestation pour l’instant.</p>
            @endif
        </div>
        <div class="charts-grid-2">
            <div class="chart-card">
                <h2>Répartition du CA par magasin</h2>
                <p class="chart-hint">Somme des lignes de commande (prix × quantité) par magasin — top 12</p>
                @if(!empty($chart['magasin_ca_data']) && array_sum($chart['magasin_ca_data']) > 0)
                    <div class="chart-canvas-wrap chart-canvas-wrap--hbar">
                        <canvas id="chartCaMagasins"></canvas>
                    </div>
                @else
                    <p class="chart-empty">Aucune ligne de commande rattachée à un magasin.</p>
                @endif
            </div>
            <div class="chart-card">
                <h2>Demandes de prestations par service</h2>
                <p class="chart-hint">Nombre de prestations — top 10 services</p>
                @if(!empty($chart['service_prest_data']) && array_sum($chart['service_prest_data']) > 0)
                    <div class="chart-canvas-wrap">
                        <canvas id="chartPrestationsService" height="220"></canvas>
                    </div>
                @else
                    <p class="chart-empty">Aucune prestation enregistrée.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Magasins --}}
    <section class="dashboard-block" aria-labelledby="dash-magasins">
        <h2 id="dash-magasins" class="dashboard-block__title">Magasins</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon types"></div>
                <div class="stat-content">
                    <h3>{{ $magasins['types_magasin'] }}</h3>
                    <p>Types de magasin</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon magasins"></div>
                <div class="stat-content">
                    <h3>{{ $magasins['magasins'] }}</h3>
                    <p>Magasins</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon produits"></div>
                <div class="stat-content">
                    <h3>{{ $magasins['produits'] }}</h3>
                    <p>Produits en magasin</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon volume"></div>
                <div class="stat-content">
                    <h3 class="stat-amount">{{ chap_money($magasins['volume_commandes']) }}</h3>
                    <p>Volume ventes commandes</p>
                </div>
            </div>
        </div>

        <div class="section section--flush-top">
            <h3 class="section__subtitle">Répartition des ventes par magasin</h3>
            <p class="section__hint">Chiffre calculé à partir des lignes de commande</p>
            <div class="table-container">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Magasin</th>
                            <th class="text-end">CA (lignes)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ventesParMagasin as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row->nom }}</td>
                                <td class="text-end">{{ chap_money($row->ca_lignes) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-muted text-center py-4">Aucune donnée</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section section--flush-top">
            <h3 class="section__subtitle">Commandes récentes</h3>
            <div class="table-container">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Magasins</th>
                            <th class="text-end">Montant</th>
                            <th class="text-end">Qté</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_commandes as $commande)
                            <tr>
                                <td>{{ $commande->nom_client }}</td>
                                <td class="small text-muted">{{ $commande->resumeMagasins() }}</td>
                                <td class="text-end">{{ chap_money($commande->montant_total) }}</td>
                                <td class="text-end">{{ $commande->total_produits }}</td>
                                <td>
                                    <span class="status status-{{ $commande->statut }}">
                                        {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                                    </span>
                                </td>
                                <td>{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted text-center py-4">Aucune commande</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="dashboard-block" aria-labelledby="dash-services">
        <h2 id="dash-services" class="dashboard-block__title">Services</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon types"></div>
                <div class="stat-content">
                    <h3>{{ $services['types_services'] }}</h3>
                    <p>Types de services</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon services"></div>
                <div class="stat-content">
                    <h3>{{ $services['services'] }}</h3>
                    <p>Services</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon offres"></div>
                <div class="stat-content">
                    <h3>{{ $services['offres'] }}</h3>
                    <p>Offres de services</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon prestations"></div>
                <div class="stat-content">
                    <h3>{{ $services['prestations'] }}</h3>
                    <p>Demandes (prestations)</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon validees"></div>
                <div class="stat-content">
                    <h3 class="stat-amount">{{ chap_money($services['ca_prestations_validees']) }}</h3>
                    <p>CA prestations validées</p>
                </div>
            </div>
        </div>

        <div class="section section--flush-top">
            <h3 class="section__subtitle">Répartition des prestations par service</h3>
            <div class="table-container">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th class="text-end">Nombre</th>
                            <th class="text-end">CA demandé (Σ prix × qté)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestationsParService as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row->nom }}</td>
                                <td class="text-end">{{ $row->nb_prestations }}</td>
                                <td class="text-end">{{ chap_money($row->ca_demande) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted text-center py-4">Aucune prestation</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section section--flush-top">
            <h3 class="section__subtitle">Prestations récentes</h3>
            <div class="table-container">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Service</th>
                            <th class="text-end">Montant</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_prestations as $prestation)
                            <tr>
                                <td>{{ $prestation->nom_client }}</td>
                                <td>{{ $prestation->service?->nom ?? '—' }}</td>
                                <td class="text-end">{{ chap_money((float) $prestation->prix * (int) $prestation->quantite) }}</td>
                                <td>
                                    <span class="status status-{{ $prestation->statut }}">
                                        {{ ucfirst(str_replace('_', ' ', $prestation->statut)) }}
                                    </span>
                                </td>
                                <td>{{ $prestation->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted text-center py-4">Aucune prestation</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<style>
.dashboard-container {
    padding: 30px;
    max-width: 1400px;
    margin: 0 auto;
}

.dashboard-header {
    margin-bottom: 28px;
}

.dashboard-header h1 {
    color: var(--ink);
    font-size: 32px;
    margin-bottom: 10px;
    font-family: 'Outfit', system-ui, sans-serif;
    font-weight: 800;
}

.dashboard-header p {
    color: var(--muted);
    font-size: 16px;
}

.dashboard-block {
    margin-bottom: 36px;
}

.dashboard-block__title {
    color: var(--ink);
    font-size: 22px;
    margin: 0 0 18px 0;
    font-family: 'Outfit', system-ui, sans-serif;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
    margin-bottom: 8px;
}

.stats-grid--global {
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 22px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--line);
    display: flex;
    align-items: flex-start;
    gap: 16px;
}

.stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon.services { background: var(--orange); }
.stat-icon.produits { background: var(--bleu); }
.stat-icon.prestations { background: #f0a000; }
.stat-icon.commandes { background: #34c759; }
.stat-icon.validees { background: #30d158; }
.stat-icon.users { background: #5856d6; }
.stat-icon.money { background: #2a9d8f; }
.stat-icon.volume { background: #8e8e93; }
.stat-icon.types { background: #af52de; }
.stat-icon.magasins { background: #ff9500; }
.stat-icon.offres { background: #007aff; }

.stat-content h3 {
    font-size: 26px;
    color: var(--ink);
    margin: 0 0 4px 0;
    font-family: 'Outfit', system-ui, sans-serif;
    font-weight: 800;
    line-height: 1.15;
}

.stat-amount {
    font-size: 1.15rem !important;
    word-break: break-word;
}

.stat-content p {
    color: var(--muted);
    font-size: 13px;
    margin: 0;
    font-weight: 600;
}

.stat-sub {
    display: block;
    font-size: 11px;
    color: var(--muted);
    margin-top: 8px;
    line-height: 1.35;
}

.section {
    background: white;
    border-radius: 12px;
    padding: 22px 24px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--line);
    margin-top: 18px;
}

.section--flush-top {
    margin-top: 18px;
}

.section__subtitle {
    color: var(--ink);
    font-size: 17px;
    margin: 0 0 6px 0;
    font-family: 'Outfit', system-ui, sans-serif;
    font-weight: 700;
}

.section__hint {
    color: var(--muted);
    font-size: 13px;
    margin: 0 0 14px 0;
}

.table-container {
    overflow-x: auto;
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
}

.dashboard-table th {
    background: var(--cream);
    color: var(--ink);
    font-weight: 600;
    padding: 12px;
    text-align: left;
    border-bottom: 2px solid var(--cream-dark, #e6e2d8);
    font-family: 'Outfit', system-ui, sans-serif;
}

.dashboard-table td {
    padding: 12px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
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

.status-validee,
.status-validée {
    background: #d4edda;
    color: #155724;
}

.status-refusee,
.status-refusée {
    background: #f8d7da;
    color: #721c24;
}

.charts-section {
    display: flex;
    flex-direction: column;
    gap: 22px;
    margin-bottom: 36px;
}

.chart-card {
    background: white;
    border-radius: 12px;
    padding: 22px 24px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--line);
}

.chart-card h2 {
    color: var(--ink);
    font-size: 18px;
    margin: 0 0 6px 0;
    font-family: 'Outfit', system-ui, sans-serif;
    font-weight: 700;
}

.chart-hint {
    color: var(--muted);
    font-size: 13px;
    margin: 0 0 16px 0;
}

.chart-canvas-wrap {
    position: relative;
    min-height: 220px;
}

.chart-card--wide .chart-canvas-wrap {
    min-height: 280px;
}

.chart-canvas-wrap--donut {
    max-width: 280px;
    margin: 0 auto;
    min-height: 240px;
}

.chart-canvas-wrap--hbar {
    min-height: 280px;
}

.chart-empty {
    color: var(--muted);
    font-size: 14px;
    text-align: center;
    padding: 2rem 1rem;
    margin: 0;
}

.charts-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

@media (max-width: 992px) {
    .charts-grid-2 {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .stats-grid,
    .stats-grid--global {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const chartData = @json($chart);
    const orange = '#F24501';
    const teal = '#2a9d8f';
    const slate = '#5c6370';
    const font = "'DM Sans', system-ui, sans-serif";

    Chart.defaults.font.family = font;
    Chart.defaults.color = '#5a5663';

    const lineEl = document.getElementById('chartActivite');
    if (lineEl) {
        new Chart(lineEl, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Prestations',
                        data: chartData.prestations,
                        borderColor: orange,
                        backgroundColor: 'rgba(242, 69, 1, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2,
                        pointRadius: 2,
                        pointHoverRadius: 5
                    },
                    {
                        label: 'Commandes magasin',
                        data: chartData.commandes,
                        borderColor: teal,
                        backgroundColor: 'rgba(42, 157, 143, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2,
                        pointRadius: 2,
                        pointHoverRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 16 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { maxRotation: 45, minRotation: 0, autoSkip: true, maxTicksLimit: 12 }
                    }
                }
            }
        });
    }

    const donutEl = document.getElementById('chartStatuts');
    if (donutEl && chartData.status_data && chartData.status_data.length) {
        const palette = [orange, '#34c759', '#ff9500', '#af52de', slate, '#5856d6'];
        new Chart(donutEl, {
            type: 'doughnut',
            data: {
                labels: chartData.status_labels,
                datasets: [{
                    data: chartData.status_data,
                    backgroundColor: chartData.status_labels.map((_, i) => palette[i % palette.length]),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 12 }
                    }
                }
            }
        });
    }

    const magBar = document.getElementById('chartCaMagasins');
    if (magBar && chartData.magasin_ca_data && chartData.magasin_ca_data.length) {
        new Chart(magBar, {
            type: 'bar',
            data: {
                labels: chartData.magasin_ca_labels,
                datasets: [{
                    label: 'CA (FCFA)',
                    data: chartData.magasin_ca_data,
                    backgroundColor: 'rgba(47, 30, 111, 0.75)',
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                const v = ctx.raw || 0;
                                return new Intl.NumberFormat('fr-FR').format(v) + ' FCFA';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (v) {
                                return new Intl.NumberFormat('fr-FR', { notation: 'compact' }).format(v);
                            }
                        }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    const svcBar = document.getElementById('chartPrestationsService');
    if (svcBar && chartData.service_prest_data && chartData.service_prest_data.length) {
        new Chart(svcBar, {
            type: 'bar',
            data: {
                labels: chartData.service_prest_labels,
                datasets: [{
                    label: 'Prestations',
                    data: chartData.service_prest_data,
                    backgroundColor: 'rgba(240, 160, 0, 0.85)',
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return ctx.dataset.label + ' : ' + (ctx.raw || 0);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { maxRotation: 50, minRotation: 0, autoSkip: true, maxTicksLimit: 8 }
                    }
                }
            }
        });
    }
})();
</script>
@endpush
