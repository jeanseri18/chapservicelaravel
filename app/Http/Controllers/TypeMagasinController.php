<?php

namespace App\Http\Controllers;

use App\Models\TypeMagasin;
use Illuminate\Http\Request;

class TypeMagasinController extends Controller
{
    public function index()
    {
        $typeMagasins = TypeMagasin::all();
        return view('admin.type-magasins.index', compact('typeMagasins'));
    }

    public function create()
    {
        return view('admin.type-magasins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'statut' => 'boolean'
        ]);

        TypeMagasin::create($request->all());

        return redirect()->route('admin.type-magasins.index')
            ->with('success', 'Type de magasin créé avec succès.');
    }

    public function show(TypeMagasin $typeMagasin)
    {
        return view('admin.type-magasins.show', compact('typeMagasin'));
    }

    public function edit(TypeMagasin $typeMagasin)
    {
        return view('admin.type-magasins.edit', compact('typeMagasin'));
    }

    public function update(Request $request, TypeMagasin $typeMagasin)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'statut' => 'boolean'
        ]);

        $typeMagasin->update($request->all());

        return redirect()->route('admin.type-magasins.index')
            ->with('success', 'Type de magasin mis à jour avec succès.');
    }

    public function destroy(TypeMagasin $typeMagasin)
    {
        $typeMagasin->delete();

        return redirect()->route('admin.type-magasins.index')
            ->with('success', 'Type de magasin supprimé avec succès.');
    }
}
