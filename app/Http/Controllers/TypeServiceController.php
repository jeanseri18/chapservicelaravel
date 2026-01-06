<?php

namespace App\Http\Controllers;

use App\Models\TypeService;
use Illuminate\Http\Request;

class TypeServiceController extends Controller
{
    public function index()
    {
        $typeServices = TypeService::all();
        return view('admin.type-services.index', compact('typeServices'));
    }

    public function create()
    {
        return view('admin.type-services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'statut' => 'boolean'
        ]);

        TypeService::create($request->all());

        return redirect()->route('admin.type-services.index')
            ->with('success', 'Type de service créé avec succès.');
    }

    public function show(TypeService $typeService)
    {
        return view('admin.type-services.show', compact('typeService'));
    }

    public function edit(TypeService $typeService)
    {
        return view('admin.type-services.edit', compact('typeService'));
    }

    public function update(Request $request, TypeService $typeService)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'statut' => 'boolean'
        ]);

        $typeService->update($request->all());

        return redirect()->route('admin.type-services.index')
            ->with('success', 'Type de service mis à jour avec succès.');
    }

    public function destroy(TypeService $typeService)
    {
        $typeService->delete();

        return redirect()->route('admin.type-services.index')
            ->with('success', 'Type de service supprimé avec succès.');
    }
}
