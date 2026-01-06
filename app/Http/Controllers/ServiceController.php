<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\TypeService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('typeService')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $typeServices = TypeService::all();
        return view('admin.services.create', compact('typeServices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_service_id' => 'required|exists:type_services,id',
            'prix' => 'required|numeric|min:0',
            'statut' => 'boolean'
        ]);

        Service::create($request->all());

        return redirect()->route('admin.services.index')
            ->with('success', 'Service créé avec succès.');
    }

    public function show(Service $service)
    {
        return view('admin.services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        $typeServices = TypeService::all();
        return view('admin.services.edit', compact('service', 'typeServices'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_service_id' => 'required|exists:type_services,id',
            'prix' => 'required|numeric|min:0',
            'statut' => 'boolean'
        ]);

        $service->update($request->all());

        return redirect()->route('admin.services.index')
            ->with('success', 'Service mis à jour avec succès.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service supprimé avec succès.');
    }
}
