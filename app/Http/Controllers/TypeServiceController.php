<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithUploadedImages;
use App\Models\Service;
use App\Models\TypeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TypeServiceController extends Controller
{
    use InteractsWithUploadedImages;

    public function index()
    {
        $perPage = config('chap.pagination.per_page', 15);
        $typeServices = TypeService::latest('id')->paginate($perPage);
        $stats = [
            'total' => TypeService::count(),
            'actifs' => TypeService::where('statut', true)->count(),
            'inactifs' => TypeService::where('statut', false)->count(),
        ];

        return view('admin.type-services.index', compact('typeServices', 'stats'));
    }

    public function create()
    {
        return view('admin.type-services.create');
    }

    public function store(Request $request)
    {
        $allowedIcons = array_keys(config('type_service_icons', []));

        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon_choice' => ['nullable', 'string', Rule::in(array_merge([''], $allowedIcons))],
            'icon_custom_url' => ['nullable', 'string', 'max:2048', $this->iconCustomUrlRule()],
            'statut' => 'boolean',
        ]);

        $icon = $this->resolveTypeServiceIcon($request);

        TypeService::create([
            'nom' => $request->nom,
            'icon' => $icon,
            'detail' => $request->input('description'),
            'statut' => $request->boolean('statut') ? 'actif' : 'inactif',
        ]);

        return redirect()->route('admin.type-services.index')
            ->with('success', 'Type de service créé avec succès.');
    }

    public function show(TypeService $typeService)
    {
        $typeService->load(['services' => function ($query) {
            $query->orderByDesc('id');
        }]);

        return view('admin.type-services.show', compact('typeService'));
    }

    /**
     * Crée un service rattaché à ce type (formulaire modal sur la page détail).
     */
    public function storeService(Request $request, TypeService $typeService)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'detail' => 'nullable|string',
            'accroche' => 'nullable|string|max:500',
            'prix' => 'required|numeric|min:0',
            'est_apartir_de' => 'sometimes|boolean',
            'statut' => 'sometimes|boolean',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_url' => 'nullable|string|max:2048',
        ]);

        $image = $this->resolveImageFromRequest($request, 'image_upload', 'services', null, 'image_url');

        Service::create([
            'nom' => $validated['nom'],
            'detail' => $validated['detail'] ?? null,
            'accroche' => $validated['accroche'] ?? null,
            'prix' => $validated['prix'],
            'est_apartir_de' => $request->boolean('est_apartir_de'),
            'type_service_id' => $typeService->id,
            'statut' => $request->boolean('statut', true) ? 'actif' : 'inactif',
            'image' => $image,
        ]);

        return redirect()
            ->route('admin.type-services.show', $typeService)
            ->with('success', 'Service ajouté avec succès.');
    }

    public function edit(TypeService $typeService)
    {
        return view('admin.type-services.edit', compact('typeService'));
    }

    public function update(Request $request, TypeService $typeService)
    {
        $allowedIcons = array_keys(config('type_service_icons', []));

        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon_choice' => ['nullable', 'string', Rule::in(array_merge([''], $allowedIcons))],
            'icon_custom_url' => ['nullable', 'string', 'max:2048', $this->iconCustomUrlRule()],
            'statut' => 'boolean',
        ]);

        $icon = $this->resolveTypeServiceIcon($request);

        $typeService->update([
            'nom' => $request->nom,
            'icon' => $icon,
            'detail' => $request->input('description'),
            'statut' => $request->boolean('statut') ? 'actif' : 'inactif',
        ]);

        return redirect()->route('admin.type-services.index')
            ->with('success', 'Type de service mis à jour avec succès.');
    }

    public function destroy(TypeService $typeService)
    {
        $typeService->delete();

        return redirect()->route('admin.type-services.index')
            ->with('success', 'Type de service supprimé avec succès.');
    }

    /**
     * URL d’image (prioritaire) ou clé de pictogramme (liste config + sym_*).
     */
    protected function resolveTypeServiceIcon(Request $request): ?string
    {
        $custom = trim((string) $request->input('icon_custom_url', ''));
        if ($custom !== '') {
            return $custom;
        }

        $choice = $request->input('icon_choice');
        if ($choice === null || $choice === '') {
            return null;
        }

        return $choice;
    }

    /**
     * @return \Closure(string, mixed, \Closure): void
     */
    protected function iconCustomUrlRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail): void {
            if (! is_string($value)) {
                return;
            }
            $v = trim($value);
            if ($v === '') {
                return;
            }
            if (! filter_var($v, FILTER_VALIDATE_URL)) {
                $fail('L’URL de l’icône personnalisée n’est pas valide.');
            }
            if (! preg_match('#^https?://#i', $v)) {
                $fail('L’icône personnalisée doit commencer par http:// ou https://');
            }
        };
    }
}
