<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommandesMagasin extends Model
{
    protected $table = 'commandes_magasin';
    protected $fillable = [
        'user_id',
        'montant_total',
        'total_produits',
        'adresse_livraison',
        'nom_client',
        'numero_client',
        'statut',
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
        'total_produits' => 'integer',
    ];

    /**
     * Alias utilisé par certaines vues (montant réel : montant_total).
     */
    public function getPrixTotalAttribute(): ?string
    {
        return $this->montant_total;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function commandeLignes(): HasMany
    {
        return $this->hasMany(CommandeLigne::class, 'commande_magasin_id');
    }

    /**
     * Noms des magasins distincts (via les produits des lignes), pour l’admin.
     */
    public function resumeMagasins(): string
    {
        if (! $this->relationLoaded('commandeLignes')) {
            $this->load('commandeLignes.produit.magasin');
        } else {
            $this->loadMissing('commandeLignes.produit.magasin');
        }

        $names = $this->commandeLignes
            ->map(fn (CommandeLigne $l) => $l->produit?->magasin?->nom)
            ->filter()
            ->unique()
            ->values();

        return $names->isEmpty() ? '—' : $names->implode(', ');
    }

    /**
     * Résumé court des articles (premier libellé + nombre de lignes).
     */
    public function resumeProduitsCourt(): string
    {
        if (! $this->relationLoaded('commandeLignes')) {
            $this->load('commandeLignes.produit');
        } else {
            $this->loadMissing('commandeLignes.produit');
        }

        $lignes = $this->commandeLignes;
        if ($lignes->isEmpty()) {
            return '—';
        }

        $first = $lignes->first()->produit?->nom ?? '—';
        $n = $lignes->count();
        if ($n <= 1) {
            return $first;
        }

        return $first.' (+'.($n - 1).')';
    }
}
