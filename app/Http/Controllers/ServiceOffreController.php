<?php

namespace App\Http\Controllers;

use App\Models\ServiceOffre;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceOffreController extends Controller
{
    public function index()
    {
        $serviceOffres = ServiceOffre::with('service')->get();
        return view('admin.service-offres.index', compact('serviceOffres'));
    }

    public function create()
    {
        $services = Service::all();
        return view('admin.service-offres.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'service_id' => 'required|exists:services,id',
            'prix' => 'required|numeric|min:0',
            'remise' => 'nullable|numeric|min:0|max:100',
            'statut' => 'boolean'
        ]);

        ServiceOffre::create($request->all());

        return redirect()->route('admin.service-offres.index')
            ->with('success', 'Offre de service créée avec succès.');
    }

    public function show(ServiceOffre $serviceOffre)
    {
        return view('admin.service-offres.show', compact('serviceOffre'));
    }

    public function edit(ServiceOffre $serviceOffre)
    {
        $services = Service::all();
        return view('admin.service-offres.edit', compact('serviceOffre', 'services'));
    }

    public function update(Request $request, ServiceOffre $serviceOffre)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'service_id' => 'required|exists:services,id',
            'prix' => 'required|numeric|min:0',
            'remise' => 'nullable|numeric|min:0|max:100',
            'statut' => 'boolean'
        ]);

        $serviceOffre->update($request->all());

        return redirect()->route('admin.service-offres.index')
            ->with('success', 'Offre de service mise à jour avec succès.');
    }

    public function destroy(ServiceOffre $serviceOffre)
    {
        $serviceOffre->delete();

        return redirect()->route('admin.service-offres.index')
            ->with('success', 'Offre de service supprimée avec succès.');
    }
}
