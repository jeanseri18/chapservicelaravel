<?php

namespace App\Http\Controllers;

use App\Models\Magasin;
use App\Models\MagasinProduit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MagasinProduitController extends Controller
{
    public function index()
    {
        $perPage = config('chap.pagination.per_page', 15);
        $magasinProduits = MagasinProduit::with(['magasin.typeMagasin'])->latest('id')->paginate($perPage);
        $stats = [
            'total' => MagasinProduit::count(),
            'actifs' => MagasinProduit::whereIn('statut', ['actif', 'active'])->count(),
            'stock_faible' => MagasinProduit::where('quantite', '<=', 5)->count(),
            'prix_moyen' => (float) (MagasinProduit::avg('prix') ?? 0),
        ];

        return view('admin.magasin-produits.index', compact('magasinProduits', 'stats'));
    }

    public function create()
    {
        $magasins = Magasin::with('typeMagasin')->orderBy('nom')->get();

        return view('admin.magasin-produits.create', compact('magasins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'magasin_id' => 'required|exists:magasins,id',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
            'image' => 'nullable|string|max:2048',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $data = [
            'nom' => $request->nom,
            'magasin_id' => $request->magasin_id,
            'prix' => $request->prix,
            'quantite' => $request->quantite,
            'detail' => $request->input('description'),
            'statut' => $request->boolean('statut') ? 'actif' : 'inactif',
        ];

        $data['image'] = $this->resolveImageFromRequest($request);

        MagasinProduit::create($data);

        if ($request->filled('return_magasin_id')) {
            $returnMid = (int) $request->input('return_magasin_id');
            $magasinId = (int) $request->input('magasin_id');
            if ($returnMid === $magasinId && Magasin::whereKey($returnMid)->exists()) {
                return redirect()->route('admin.magasins.show', $returnMid)
                    ->with('success', 'Produit du magasin créé avec succès.');
            }
        }

        return redirect()->route('admin.magasin-produits.index')
            ->with('success', 'Produit du magasin créé avec succès.');
    }

    public function show(MagasinProduit $magasinProduit)
    {
        $magasinProduit->load(['magasin.typeMagasin']);

        return view('admin.magasin-produits.show', compact('magasinProduit'));
    }

    public function edit(MagasinProduit $magasinProduit)
    {
        $magasins = Magasin::with('typeMagasin')->orderBy('nom')->get();

        return view('admin.magasin-produits.edit', compact('magasinProduit', 'magasins'));
    }

    public function update(Request $request, MagasinProduit $magasinProduit)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'magasin_id' => 'required|exists:magasins,id',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
            'image' => 'nullable|string|max:2048',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('image_upload')) {
            $this->deleteStoredImageIfLocal($magasinProduit->image);
        }

        $data = [
            'nom' => $request->nom,
            'magasin_id' => $request->magasin_id,
            'prix' => $request->prix,
            'quantite' => $request->quantite,
            'detail' => $request->input('description'),
            'statut' => $request->boolean('statut') ? 'actif' : 'inactif',
        ];

        $newImage = $this->resolveImageFromRequest($request, $magasinProduit->image);
        if ($newImage !== null) {
            $data['image'] = $newImage;
        }

        $magasinProduit->update($data);

        return redirect()->route('admin.magasin-produits.index')
            ->with('success', 'Produit du magasin mis à jour avec succès.');
    }

    public function destroy(MagasinProduit $magasinProduit)
    {
        $this->deleteStoredImageIfLocal($magasinProduit->image);
        $magasinProduit->delete();

        return redirect()->route('admin.magasin-produits.index')
            ->with('success', 'Produit du magasin supprimé avec succès.');
    }

    /**
     * Upload prioritaire ; sinon URL texte optionnelle.
     * En mise à jour, si aucun fichier ni URL modifiée, conserve l'ancienne valeur ($fallback).
     */
    private function resolveImageFromRequest(Request $request, ?string $fallback = null): ?string
    {
        if ($request->hasFile('image_upload')) {
            $path = $request->file('image_upload')->store('magasin_produits', 'public');

            return asset('storage/'.$path);
        }

        $url = $request->input('image');
        if (is_string($url) && trim($url) !== '') {
            return trim($url);
        }

        return $fallback;
    }

    private function deleteStoredImageIfLocal(?string $imageValue): void
    {
        if ($imageValue === null || $imageValue === '') {
            return;
        }

        $path = parse_url($imageValue, PHP_URL_PATH);
        if (! is_string($path) || ! str_contains($path, 'magasin_produits')) {
            return;
        }

        $relative = ltrim(preg_replace('#^/storage/#', '', $path), '/');
        if ($relative !== '' && Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }
}
