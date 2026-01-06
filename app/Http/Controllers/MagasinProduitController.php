<?php

namespace App\Http\Controllers;

use App\Models\MagasinProduit;
use App\Models\TypeMagasin;
use Illuminate\Http\Request;

class MagasinProduitController extends Controller
{
    public function index()
    {
        $magasinProduits = MagasinProduit::with('typeMagasin')->get();
        return view('admin.magasin-produits.index', compact('magasinProduits'));
    }

    public function create()
    {
        $typeMagasins = TypeMagasin::all();
        return view('admin.magasin-produits.create', compact('typeMagasins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_magasin_id' => 'required|exists:type_magasins,id',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
            'image' => 'nullable|string|max:255',
            'statut' => 'boolean'
        ]);

        MagasinProduit::create($request->all());

        return redirect()->route('admin.magasin-produits.index')
            ->with('success', 'Produit du magasin créé avec succès.');
    }

    public function show(MagasinProduit $magasinProduit)
    {
        return view('admin.magasin-produits.show', compact('magasinProduit'));
    }

    public function edit(MagasinProduit $magasinProduit)
    {
        $typeMagasins = TypeMagasin::all();
        return view('admin.magasin-produits.edit', compact('magasinProduit', 'typeMagasins'));
    }

    public function update(Request $request, MagasinProduit $magasinProduit)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_magasin_id' => 'required|exists:type_magasins,id',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
            'image' => 'nullable|string|max:255',
            'statut' => 'boolean'
        ]);

        $magasinProduit->update($request->all());

        return redirect()->route('admin.magasin-produits.index')
            ->with('success', 'Produit du magasin mis à jour avec succès.');
    }

    public function destroy(MagasinProduit $magasinProduit)
    {
        $magasinProduit->delete();

        return redirect()->route('admin.magasin-produits.index')
            ->with('success', 'Produit du magasin supprimé avec succès.');
    }
}
