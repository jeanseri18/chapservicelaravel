<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithUploadedImages;
use App\Models\ServiceOffre;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceOffreController extends Controller
{
    use InteractsWithUploadedImages;

    public function index()
    {
        $perPage = config('chap.pagination.per_page', 15);
        $serviceOffres = ServiceOffre::with('service')->latest('id')->paginate($perPage);
        $stats = [
            'total' => ServiceOffre::count(),
            'actives' => ServiceOffre::where('statut', 'actif')->count(),
            'inactives' => ServiceOffre::where('statut', '!=', 'actif')->count(),
            'remise_moyenne' => (float) (ServiceOffre::avg('remise') ?? 0),
        ];

        return view('admin.service-offres.index', compact('serviceOffres', 'stats'));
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
            'statut' => 'nullable|boolean',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_url' => 'nullable|string|max:2048',
        ]);

        $image = $this->resolveImageFromRequest($request, 'image_upload', 'service_offres', null);

        ServiceOffre::create([
            'nom' => $request->nom,
            'detail' => $request->input('description'),
            'prix' => $request->prix,
            'remise' => $request->input('remise'),
            'service_id' => $request->service_id,
            'statut' => $request->boolean('statut', true) ? 'actif' : 'inactif',
            'image' => $image,
        ]);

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
            'statut' => 'nullable|boolean',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_url' => 'nullable|string|max:2048',
            'remove_image' => 'sometimes|boolean',
        ]);

        $image = $this->resolveImageFromRequest(
            $request,
            'image_upload',
            'service_offres',
            $serviceOffre->image,
        );

        $serviceOffre->update([
            'nom' => $request->nom,
            'detail' => $request->input('description'),
            'prix' => $request->prix,
            'remise' => $request->input('remise'),
            'service_id' => $request->service_id,
            'statut' => $request->boolean('statut', true) ? 'actif' : 'inactif',
            'image' => $image,
        ]);

        return redirect()->route('admin.service-offres.index')
            ->with('success', 'Offre de service mise à jour avec succès.');
    }

    public function destroy(ServiceOffre $serviceOffre)
    {
        $this->deleteStoredPublicImage($serviceOffre->image, 'service_offres');
        $serviceOffre->delete();

        return redirect()->route('admin.service-offres.index')
            ->with('success', 'Offre de service supprimée avec succès.');
    }
}
