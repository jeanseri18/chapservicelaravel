<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithUploadedImages;
use App\Models\Service;
use App\Models\ServiceOffre;
use App\Models\TypeService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use InteractsWithUploadedImages;

    public function index(Request $request)
    {
        $perPage = config('chap.pagination.per_page', 15);
        $typeFilter = $request->filled('type_service_id')
            ? (int) $request->input('type_service_id')
            : null;

        $query = Service::query()
            ->with('typeService')
            ->join('type_services', 'type_services.id', '=', 'services.type_service_id')
            ->when($typeFilter, fn ($q) => $q->where('services.type_service_id', $typeFilter))
            ->orderBy('type_services.nom')
            ->orderBy('services.nom')
            ->select('services.*');

        $services = $query->paginate($perPage)->withQueryString();

        $stats = [
            'total' => Service::count(),
            'actifs' => Service::whereIn('statut', ['actif', 'active'])->count(),
            'inactifs' => Service::whereNotIn('statut', ['actif', 'active'])->count(),
            'prix_moyen' => (float) (Service::avg('prix') ?? 0),
        ];

        $typeServices = TypeService::query()->orderBy('nom')->get(['id', 'nom']);

        return view('admin.services.index', compact('services', 'stats', 'typeServices', 'typeFilter'));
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
            'accroche' => 'nullable|string|max:255',
            'type_service_id' => 'required|exists:type_services,id',
            'prix' => 'required|numeric|min:0',
            'est_apartir_de' => 'sometimes|boolean',
            'statut' => 'nullable|boolean',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_url' => 'nullable|string|max:2048',
        ]);

        $image = $this->resolveImageFromRequest($request, 'image_upload', 'services', null);

        Service::create([
            'nom' => $request->nom,
            'detail' => $request->input('description'),
            'accroche' => $request->input('accroche'),
            'prix' => $request->prix,
            'est_apartir_de' => $request->boolean('est_apartir_de'),
            'type_service_id' => $request->type_service_id,
            'statut' => $request->boolean('statut', true) ? 'actif' : 'inactif',
            'image' => $image,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service créé avec succès.');
    }

    public function show(Service $service)
    {
        $service->load([
            'typeService',
            'serviceOffres' => function ($query) {
                $query->orderByDesc('id');
            },
        ]);

        return view('admin.services.show', compact('service'));
    }

    /**
     * Crée une offre rattachée à ce service (formulaire modal sur la page détail).
     */
    public function storeOffre(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'detail' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'remise' => 'nullable|numeric|min:0|max:100',
            'statut' => 'sometimes|boolean',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_url' => 'nullable|string|max:2048',
        ]);

        $image = $this->resolveImageFromRequest($request, 'image_upload', 'service_offres', null);

        ServiceOffre::create([
            'nom' => $validated['nom'],
            'detail' => $validated['detail'] ?? null,
            'prix' => $validated['prix'],
            'remise' => $validated['remise'] ?? null,
            'service_id' => $service->id,
            'statut' => $request->boolean('statut', true) ? 'actif' : 'inactif',
            'image' => $image,
        ]);

        return redirect()
            ->route('admin.services.show', $service)
            ->with('success', 'Offre de service ajoutée avec succès.');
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
            'accroche' => 'nullable|string|max:255',
            'type_service_id' => 'required|exists:type_services,id',
            'prix' => 'required|numeric|min:0',
            'est_apartir_de' => 'sometimes|boolean',
            'statut' => 'nullable|boolean',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_url' => 'nullable|string|max:2048',
            'remove_image' => 'sometimes|boolean',
        ]);

        $image = $this->resolveImageFromRequest(
            $request,
            'image_upload',
            'services',
            $service->image,
        );

        $service->update([
            'nom' => $request->nom,
            'detail' => $request->input('description'),
            'accroche' => $request->input('accroche'),
            'prix' => $request->prix,
            'est_apartir_de' => $request->boolean('est_apartir_de'),
            'type_service_id' => $request->type_service_id,
            'statut' => $request->boolean('statut', true) ? 'actif' : 'inactif',
            'image' => $image,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service mis à jour avec succès.');
    }

    public function destroy(Service $service)
    {
        $this->deleteStoredPublicImage($service->image, 'services');
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service supprimé avec succès.');
    }
}
