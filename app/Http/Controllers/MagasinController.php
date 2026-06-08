<?php

namespace App\Http\Controllers;

use App\Models\Magasin;
use App\Models\TypeMagasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MagasinController extends Controller
{
    public function index()
    {
        $perPage = config('chap.pagination.per_page', 15);
        $magasins = Magasin::with('typeMagasin')->latest('id')->paginate($perPage);
        $stats = [
            'total' => Magasin::count(),
            'actifs' => Magasin::whereIn('statut', ['actif', 'active'])->count(),
            'inactifs' => Magasin::whereNotIn('statut', ['actif', 'active'])->count(),
        ];

        return view('admin.magasins.index', compact('magasins', 'stats'));
    }

    public function create()
    {
        $typeMagasins = TypeMagasin::orderBy('nom')->get();

        return view('admin.magasins.create', compact('typeMagasins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type_magasin_id' => 'required|exists:type_magasins,id',
            'logo' => 'nullable|string|max:2048',
            'logo_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'statut' => 'nullable|boolean',
        ]);

        $data = [
            'nom' => $request->nom,
            'type_magasin_id' => $request->type_magasin_id,
            'statut' => $request->boolean('statut', true) ? 'actif' : 'inactif',
        ];

        $data['logo'] = $this->resolveLogoFromRequest($request);

        Magasin::create($data);

        if ($request->filled('return_type_magasin_id')) {
            $returnTid = (int) $request->input('return_type_magasin_id');
            if ($returnTid === (int) $request->input('type_magasin_id') && TypeMagasin::whereKey($returnTid)->exists()) {
                return redirect()->route('admin.type-magasins.show', $returnTid)
                    ->with('success', 'Magasin créé avec succès.');
            }
        }

        return redirect()->route('admin.magasins.index')
            ->with('success', 'Magasin créé avec succès.');
    }

    public function edit(Request $request, Magasin $magasin)
    {
        $typeMagasins = TypeMagasin::orderBy('nom')->get();
        $returnToMagasinShow = $request->query('from') === 'show';

        return view('admin.magasins.edit', compact('magasin', 'typeMagasins', 'returnToMagasinShow'));
    }

    public function show(Magasin $magasin)
    {
        $magasin->load(['typeMagasin']);
        $magasin->loadCount('produits');
        $produits = $magasin->produits()->latest('id')->get();

        return view('admin.magasins.show', compact('magasin', 'produits'));
    }

    public function update(Request $request, Magasin $magasin)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type_magasin_id' => 'required|exists:type_magasins,id',
            'logo' => 'nullable|string|max:2048',
            'logo_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'statut' => 'nullable|boolean',
        ]);

        if ($request->hasFile('logo_upload')) {
            $this->deleteStoredLogoIfLocal($magasin->logo);
        }

        $data = [
            'nom' => $request->nom,
            'type_magasin_id' => $request->type_magasin_id,
            'statut' => $request->boolean('statut', true) ? 'actif' : 'inactif',
        ];

        $newLogo = $this->resolveLogoFromRequest($request, $magasin->logo);
        if ($newLogo !== null) {
            $data['logo'] = $newLogo;
        }

        $magasin->update($data);

        if ($request->boolean('return_to_magasin_show')) {
            return redirect()->route('admin.magasins.show', $magasin)
                ->with('success', 'Magasin mis à jour avec succès.');
        }

        return redirect()->route('admin.magasins.index')
            ->with('success', 'Magasin mis à jour avec succès.');
    }

    public function destroy(Magasin $magasin)
    {
        if ($magasin->produits()->exists()) {
            return redirect()->route('admin.magasins.index')
                ->with('error', 'Impossible de supprimer ce magasin : des produits y sont encore liés.');
        }

        $this->deleteStoredLogoIfLocal($magasin->logo);
        $magasin->delete();

        return redirect()->route('admin.magasins.index')
            ->with('success', 'Magasin supprimé avec succès.');
    }

    private function resolveLogoFromRequest(Request $request, ?string $fallback = null): ?string
    {
        if ($request->hasFile('logo_upload')) {
            $path = $request->file('logo_upload')->store('magasins', 'public');

            return asset('storage/'.$path);
        }

        $url = $request->input('logo');
        if (is_string($url) && trim($url) !== '') {
            return trim($url);
        }

        return $fallback;
    }

    private function deleteStoredLogoIfLocal(?string $logoValue): void
    {
        if ($logoValue === null || $logoValue === '') {
            return;
        }

        $path = parse_url($logoValue, PHP_URL_PATH);
        if (! is_string($path) || ! str_contains($path, 'magasins')) {
            return;
        }

        $relative = ltrim(preg_replace('#^/storage/#', '', $path), '/');
        if ($relative !== '' && Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }
}
