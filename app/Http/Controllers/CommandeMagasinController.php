<?php

namespace App\Http\Controllers;

use App\Models\CommandesMagasin;
use Illuminate\Http\Request;

class CommandeMagasinController extends Controller
{
    public function index()
    {
        $commandes = CommandesMagasin::with(['user', 'magasinProduit'])->latest()->get();
        return view('admin.commande-magasins.index', compact('commandes'));
    }

    public function show(CommandesMagasin $commandeMagasin)
    {
        $commandeMagasin->load(['user', 'magasinProduit', 'commandeLignes']);
        return view('admin.commande-magasins.show', compact('commandeMagasin'));
    }

    public function updateStatus(Request $request, CommandesMagasin $commandeMagasin)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,livrée,annulée'
        ]);

        $commandeMagasin->update(['statut' => $request->statut]);

        return redirect()->route('admin.commande-magasins.show', $commandeMagasin)
            ->with('success', 'Statut de la commande mis à jour avec succès.');
    }
}
