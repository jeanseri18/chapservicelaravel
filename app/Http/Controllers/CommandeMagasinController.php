<?php

namespace App\Http\Controllers;

use App\Models\CommandesMagasin;
use Illuminate\Http\Request;

class CommandeMagasinController extends Controller
{
    public function index()
    {
        $perPage = config('chap.pagination.per_page', 15);
        $commandes = CommandesMagasin::with(['user', 'commandeLignes.produit.magasin'])->latest()->paginate($perPage);
        $stats = [
            'total' => CommandesMagasin::count(),
            'en_attente' => CommandesMagasin::where('statut', 'en_attente')->count(),
            'en_cours' => CommandesMagasin::where('statut', 'en_cours')->count(),
            'livree' => CommandesMagasin::where('statut', 'livrée')->count(),
        ];

        return view('admin.commande-magasins.index', compact('commandes', 'stats'));
    }

    public function show(CommandesMagasin $commandeMagasin)
    {
        $commandeMagasin->load(['user', 'commandeLignes.produit.magasin']);
        return view('admin.commande-magasins.show', compact('commandeMagasin'));
    }

    public function updateStatus(Request $request, CommandesMagasin $commandeMagasin)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,livrée,annulée'
        ]);

        $commandeMagasin->update(['statut' => $request->statut]);

        return redirect()->route('admin.commandes-magasin.show', $commandeMagasin)
            ->with('success', 'Statut de la commande mis à jour avec succès.');
    }
}
