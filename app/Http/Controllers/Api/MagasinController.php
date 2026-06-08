<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Magasin;
use Illuminate\Http\Request;

class MagasinController extends Controller
{
    public function index(Request $request)
    {
        $query = Magasin::query()
            ->with('typeMagasin')
            ->whereIn('statut', ['actif', 'active']);

        if ($request->filled('type_magasin_id')) {
            $query->where('type_magasin_id', $request->type_magasin_id);
        }

        $magasins = $query->orderBy('nom')->get();

        return $this->sendResponse($magasins, 'Magasins récupérés avec succès.');
    }
}
