<?php

namespace App\Http\Controllers;

use App\Models\Prestation;
use Illuminate\Http\Request;

class PrestationController extends Controller
{
    public function index()
    {
        $perPage = config('chap.pagination.per_page', 15);
        $prestations = Prestation::with(['user', 'service', 'serviceOffre'])->latest()->paginate($perPage);
        $stats = [
            'total' => Prestation::count(),
            'validees' => Prestation::where('statut', 'validée')->count(),
            'en_attente' => Prestation::where('statut', 'en_attente')->count(),
            'total_prix' => (float) (Prestation::sum('prix') ?? 0),
        ];

        return view('admin.prestations.index', compact('prestations', 'stats'));
    }

    public function show(Prestation $prestation)
    {
        $prestation->load(['user', 'service', 'serviceOffre']);
        return view('admin.prestations.show', compact('prestation'));
    }

    public function valider(Prestation $prestation)
    {
        $prestation->update(['statut' => 'validée']);

        return redirect()->route('admin.prestations.index')
            ->with('success', 'Prestation validée avec succès.');
    }

    public function refuser(Prestation $prestation)
    {
        $prestation->update(['statut' => 'refusée']);

        return redirect()->route('admin.prestations.index')
            ->with('success', 'Prestation refusée avec succès.');
    }
}
