<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with('user')->latest()->get();
        return view('admin.paiements.index', compact('paiements'));
    }

    public function show(Paiement $paiement)
    {
        $paiement->load('user');
        return view('admin.paiements.show', compact('paiement'));
    }

    public function updateStatus(Request $request, Paiement $paiement)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,validé,refusé,remboursé'
        ]);

        $paiement->update(['statut' => $request->statut]);

        return redirect()->route('admin.paiements.show', $paiement)
            ->with('success', 'Statut du paiement mis à jour avec succès.');
    }
}
