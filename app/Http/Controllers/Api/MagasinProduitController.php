<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MagasinProduit;
use App\Models\TypeMagasin;
use Illuminate\Http\Request;

class MagasinProduitController extends Controller
{
    public function index(Request $request)
    {
        $query = MagasinProduit::query()->with(['magasin.typeMagasin']);

        if ($request->filled('magasin_id')) {
            $query->where('magasin_id', $request->magasin_id);
        }

        if ($request->filled('type_magasin_id')) {
            $query->whereHas('magasin', function ($q) use ($request) {
                $q->where('type_magasin_id', $request->type_magasin_id);
            });
        }

        $produits = $query->orderBy('nom')->get();

        return $this->sendResponse($produits, 'Produits récupérés avec succès.');
    }

    public function byType(TypeMagasin $typeMagasin)
    {
        $produits = MagasinProduit::query()
            ->with(['magasin.typeMagasin'])
            ->whereHas('magasin', function ($q) use ($typeMagasin) {
                $q->where('type_magasin_id', $typeMagasin->id);
            })
            ->orderBy('nom')
            ->get();

        return $this->sendResponse($produits, 'Produits du type de magasin récupérés avec succès.');
    }
}
