<?php

namespace App\Http\Controllers;

use App\Models\CommandesMagasin;
use App\Models\Magasin;
use App\Models\MagasinProduit;
use App\Models\Prestation;
use App\Models\Service;
use App\Models\ServiceOffre;
use App\Models\TypeMagasin;
use App\Models\TypeService;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $volumeCommandesMagasin = (float) CommandesMagasin::query()->sum('montant_total');
        $caPrestationsValidees = (float) (Prestation::query()
            ->whereIn('statut', ['validee', 'validée'])
            ->toBase()
            ->selectRaw('COALESCE(SUM(prix * quantite), 0) as ca_agg')
            ->value('ca_agg') ?? 0);

        $global = [
            'utilisateurs' => User::count(),
            'clients' => User::where('role', 'client')->count(),
            'commandes_magasin' => CommandesMagasin::count(),
            'prestations_total' => Prestation::count(),
            'volume_commandes_magasin' => $volumeCommandesMagasin,
            'ca_prestations_validees' => $caPrestationsValidees,
        ];

        $magasins = [
            'types_magasin' => TypeMagasin::count(),
            'magasins' => Magasin::count(),
            'produits' => MagasinProduit::count(),
            'volume_commandes' => $volumeCommandesMagasin,
        ];

        $services = [
            'types_services' => TypeService::count(),
            'services' => Service::count(),
            'offres' => ServiceOffre::count(),
            'prestations' => Prestation::count(),
            'ca_prestations_validees' => $caPrestationsValidees,
        ];

        $ventesParMagasin = DB::table('commande_lignes')
            ->join('magasin_produits', 'magasin_produits.id', '=', 'commande_lignes.produit_id')
            ->join('magasins', 'magasins.id', '=', 'magasin_produits.magasin_id')
            ->select(
                'magasins.id',
                'magasins.nom',
                DB::raw('SUM(commande_lignes.quantite * commande_lignes.prix_unitaire) as ca_lignes')
            )
            ->groupBy('magasins.id', 'magasins.nom')
            ->orderByDesc('ca_lignes')
            ->get();

        $prestationsParService = Prestation::query()
            ->join('services', 'services.id', '=', 'prestations.service_id')
            ->select(
                'services.id',
                'services.nom',
                DB::raw('COUNT(prestations.id) as nb_prestations'),
                DB::raw('SUM(prestations.prix * prestations.quantite) as ca_demande')
            )
            ->groupBy('services.id', 'services.nom')
            ->orderByDesc('nb_prestations')
            ->get();

        $recent_prestations = Prestation::with(['user', 'service'])
            ->latest()
            ->take(8)
            ->get();

        $recent_commandes = CommandesMagasin::with(['user', 'commandeLignes.produit.magasin'])
            ->latest()
            ->take(8)
            ->get();

        $chart = $this->buildChartData();

        return view('admin.dashboard', compact(
            'global',
            'magasins',
            'services',
            'ventesParMagasin',
            'prestationsParService',
            'recent_prestations',
            'recent_commandes',
            'chart'
        ));
    }

    /**
     * Données pour Chart.js : activité 30 jours, statuts prestations, CA par magasin, prestations par service.
     *
     * @return array<string, mixed>
     */
    protected function buildChartData(): array
    {
        $start = Carbon::now()->subDays(29)->startOfDay();
        $dates = [];
        for ($i = 0; $i < 30; $i++) {
            $dates[] = $start->copy()->addDays($i)->format('Y-m-d');
        }

        $labels = array_map(static fn (string $d) => Carbon::parse($d)->format('d/m'), $dates);

        $prestationsDaily = Prestation::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total', 'day');

        $commandesDaily = CommandesMagasin::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total', 'day');

        $linePrestations = [];
        $lineCommandes = [];
        foreach ($dates as $d) {
            $linePrestations[] = (int) ($prestationsDaily[$d] ?? 0);
            $lineCommandes[] = (int) ($commandesDaily[$d] ?? 0);
        }

        $statusRows = Prestation::query()
            ->select('statut', DB::raw('COUNT(*) as c'))
            ->groupBy('statut')
            ->orderByDesc('c')
            ->get();

        $statusLabels = $statusRows->map(static function ($row) {
            $s = (string) $row->statut;

            return match ($s) {
                'en_attente' => 'En attente',
                'validee' => 'Validée',
                'validée' => 'Validée',
                'refusee' => 'Refusée',
                'refusée' => 'Refusée',
                default => ucfirst(str_replace('_', ' ', $s)),
            };
        })->values()->all();

        $statusData = $statusRows->pluck('c')->map(static fn ($v) => (int) $v)->values()->all();

        $ventesMagasin = DB::table('commande_lignes')
            ->join('magasin_produits', 'magasin_produits.id', '=', 'commande_lignes.produit_id')
            ->join('magasins', 'magasins.id', '=', 'magasin_produits.magasin_id')
            ->select(
                'magasins.nom',
                DB::raw('SUM(commande_lignes.quantite * commande_lignes.prix_unitaire) as ca')
            )
            ->groupBy('magasins.id', 'magasins.nom')
            ->orderByDesc('ca')
            ->limit(12)
            ->get();

        $prestationsServiceChart = Prestation::query()
            ->join('services', 'services.id', '=', 'prestations.service_id')
            ->select('services.nom', DB::raw('COUNT(prestations.id) as c'))
            ->groupBy('services.id', 'services.nom')
            ->orderByDesc('c')
            ->limit(10)
            ->get();

        return [
            'labels' => $labels,
            'prestations' => $linePrestations,
            'commandes' => $lineCommandes,
            'status_labels' => $statusLabels,
            'status_data' => $statusData,
            'magasin_ca_labels' => $ventesMagasin->pluck('nom')->map(static fn ($n) => Str::limit((string) $n, 24))->values()->all(),
            'magasin_ca_data' => $ventesMagasin->pluck('ca')->map(static fn ($v) => round((float) $v, 0))->values()->all(),
            'service_prest_labels' => $prestationsServiceChart->pluck('nom')->map(static fn ($n) => Str::limit((string) $n, 22))->values()->all(),
            'service_prest_data' => $prestationsServiceChart->pluck('c')->map(static fn ($v) => (int) $v)->values()->all(),
        ];
    }
}
