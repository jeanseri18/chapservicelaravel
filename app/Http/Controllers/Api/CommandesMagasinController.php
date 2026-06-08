<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CommandesMagasin;
use App\Models\CommandeLigne;
use App\Models\MagasinProduit;
use App\Services\InAppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CommandesMagasinController extends Controller
{
    public function index(Request $request)
    {
        $commandes = $request->user()->commandesMagasin()->with('commandeLignes.produit')->get();
        return $this->sendResponse($commandes, 'Commandes récupérées avec succès.');
    }

    public function show(Request $request, CommandesMagasin $commande)
    {
        if ($commande->user_id !== $request->user()->id) {
            return $this->sendError('Unauthorized.', ['error' => 'Cette commande ne vous appartient pas.'], 403);
        }
        $commande->load('commandeLignes.produit');
        return $this->sendResponse($commande, 'Détails de la commande récupérés avec succès.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'adresse_livraison' => 'required|string',
            'produits' => 'required|array',
            'produits.*.produit_id' => 'required|exists:magasin_produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
            'produits.*.prix_unitaire' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors(), 422);
        }

        $user = $request->user();

        $totalsParProduit = [];
        foreach ($request->produits as $item) {
            $pid = (int) $item['produit_id'];
            $totalsParProduit[$pid] = ($totalsParProduit[$pid] ?? 0) + (int) $item['quantite'];
        }

        try {
            $result = DB::transaction(function () use ($request, $user, $totalsParProduit) {
                $ids = array_keys($totalsParProduit);
                sort($ids);

                $produits = MagasinProduit::query()
                    ->whereIn('id', $ids)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($produits->count() !== count($ids)) {
                    throw ValidationException::withMessages([
                        'produits' => ['Un ou plusieurs produits sont introuvables.'],
                    ]);
                }

                foreach ($totalsParProduit as $produitId => $quantiteDemandee) {
                    /** @var \App\Models\MagasinProduit $p */
                    $p = $produits->get($produitId);
                    if (! in_array($p->statut, ['actif', 'active'], true)) {
                        throw ValidationException::withMessages([
                            'produits' => ['Le produit « '.$p->nom.' » n’est pas disponible à la vente.'],
                        ]);
                    }
                    $stock = (int) $p->quantite;
                    if ($quantiteDemandee > $stock) {
                        throw ValidationException::withMessages([
                            'produits' => [
                                'Stock insuffisant pour « '.$p->nom.' » : '.$stock.' disponible(s), '.$quantiteDemandee.' demandée(s).',
                            ],
                        ]);
                    }
                }

                $commande = CommandesMagasin::create([
                    'user_id' => $user->id,
                    'nom_client' => $user->nom,
                    'numero_client' => $user->numero,
                    'adresse_livraison' => $request->adresse_livraison,
                    'statut' => 'en_attente',
                    'montant_total' => 0,
                    'total_produits' => 0,
                ]);

                $totalAmount = 0;
                $totalProducts = 0;

                foreach ($request->produits as $item) {
                    CommandeLigne::create([
                        'commande_magasin_id' => $commande->id,
                        'produit_id' => $item['produit_id'],
                        'quantite' => $item['quantite'],
                        'prix_unitaire' => $item['prix_unitaire'],
                    ]);

                    $totalAmount += $item['quantite'] * $item['prix_unitaire'];
                    $totalProducts += $item['quantite'];
                }

                $commande->update([
                    'montant_total' => $totalAmount,
                    'total_produits' => $totalProducts,
                ]);

                return $commande->load('commandeLignes.produit');
            });

            $montant = number_format((float) $result->montant_total, 0, ',', ' ');
            InAppNotificationService::notify(
                $user->id,
                'commande_created',
                'Commande enregistrée',
                'Votre commande #'.$result->id.' d’un montant de '.$montant.' CFA a bien été prise en compte.',
                ['commande_id' => $result->id],
            );

            return $this->sendResponse($result, 'Commande créée avec succès.');
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?? 'Erreur de validation.';

            return $this->sendError((string) $msg, $e->errors(), 422);
        } catch (\Exception $e) {
            return $this->sendError('Erreur lors de la création de la commande.', ['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, CommandesMagasin $commande)
    {
        if ($commande->user_id !== $request->user()->id) {
             return $this->sendError('Unauthorized.', ['error' => 'Cette commande ne vous appartient pas.'], 403);
        }
        
        $validator = Validator::make($request->all(), [
             'adresse_livraison' => 'sometimes|string',
             'statut' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors(), 422);
        }

        $commande->update($request->only(['adresse_livraison', 'statut']));

        return $this->sendResponse($commande, 'Commande mise à jour avec succès.');
    }

    public function destroy(Request $request, CommandesMagasin $commande)
    {
        if ($commande->user_id !== $request->user()->id) {
             return $this->sendError('Unauthorized.', ['error' => 'Cette commande ne vous appartient pas.'], 403);
        }

        $commande->delete();

        return $this->sendResponse([], 'Commande supprimée avec succès.');
    }
}
