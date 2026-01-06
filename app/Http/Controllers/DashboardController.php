<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\MagasinProduit;
use App\Models\Prestation;
use App\Models\CommandesMagasin;
use App\Models\Paiement;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_services' => Service::count(),
            'total_produits' => MagasinProduit::count(),
            'prestations_en_attente' => Prestation::where('statut', 'en_attente')->count(),
            'prestations_validees' => Prestation::where('statut', 'validee')->count(),
            'prestations_refusees' => Prestation::where('statut', 'refusee')->count(),
            'commandes_magasin' => CommandesMagasin::count(),
            'paiements_effectues' => Paiement::where('statut', 'effectue')->count(),
        ];

        $recent_prestations = Prestation::with(['user', 'service'])
            ->latest()
            ->take(5)
            ->get();

        $recent_commandes = CommandesMagasin::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_prestations', 'recent_commandes'));
    }
}
