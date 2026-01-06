<?php

namespace App\Http\Controllers;

use App\Models\Prestation;
use Illuminate\Http\Request;

class PrestationController extends Controller
{
    public function index()
    {
        $prestations = Prestation::with(['user', 'service', 'serviceOffre'])->latest()->get();
        return view('admin.prestations.index', compact('prestations'));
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
