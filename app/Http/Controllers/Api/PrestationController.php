<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prestation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PrestationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return $this->sendError('Non authentifié.', ['message' => 'Token Bearer requis.'], 401);
        }

        $prestations = $user->prestations()->with(['service', 'serviceOffre'])->get();

        return $this->sendResponse($prestations, 'Prestations récupérées avec succès.');
    }

    public function show(Request $request, Prestation $prestation)
    {
        $user = $request->user();
        if (! $user) {
            return $this->sendError('Non authentifié.', ['message' => 'Token Bearer requis.'], 401);
        }

        if ($prestation->user_id !== $user->id) {
            return $this->sendError('Unauthorized.', ['error' => 'Cette prestation ne vous appartient pas.'], 403);
        }
        $prestation->load(['service', 'serviceOffre']);
        return $this->sendResponse($prestation, 'Détails de la prestation récupérés avec succès.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_id' => 'required|exists:services,id',
            'service_offre_id' => 'nullable|exists:service_offres,id',
            'prix' => 'required|numeric',
            'quantite' => 'required|integer|min:1',
            'adresse_livraison' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors(), 422);
        }

        $user = $request->user();
        if (! $user) {
            return $this->sendError('Non authentifié.', [
                'message' => 'Connectez-vous et envoyez le header Authorization: Bearer {token} (Sanctum).',
            ], 401);
        }

        $prestation = Prestation::create([
            'user_id' => $user->id,
            'nom_client' => $user->nom,
            'numero_client' => $user->numero,
            'service_id' => $request->service_id,
            'service_offre_id' => $request->service_offre_id,
            'prix' => $request->prix,
            'quantite' => $request->quantite,
            'adresse_livraison' => $request->adresse_livraison,
            'statut' => 'en_attente',
        ]);

        $prestation->load(['service', 'serviceOffre']);

        return $this->sendResponse($prestation, 'Prestation créée avec succès.');
    }

    public function update(Request $request, Prestation $prestation)
    {
        $user = $request->user();
        if (! $user) {
            return $this->sendError('Non authentifié.', ['message' => 'Token Bearer requis.'], 401);
        }

        if ($prestation->user_id !== $user->id) {
            return $this->sendError('Unauthorized.', ['error' => 'Cette prestation ne vous appartient pas.'], 403);
        }

        $prestation->update($request->all());

        return $this->sendResponse($prestation, 'Prestation mise à jour avec succès.');
    }

    public function destroy(Request $request, Prestation $prestation)
    {
        $user = $request->user();
        if (! $user) {
            return $this->sendError('Non authentifié.', ['message' => 'Token Bearer requis.'], 401);
        }

        if ($prestation->user_id !== $user->id) {
            return $this->sendError('Unauthorized.', ['error' => 'Cette prestation ne vous appartient pas.'], 403);
        }

        $prestation->delete();

        return $this->sendResponse([], 'Prestation supprimée avec succès.');
    }
}
