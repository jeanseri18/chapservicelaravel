<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommandeLigne extends Model
{
    protected $fillable = [
        'commande_magasin_id',
        'produit_id',
        'quantite',
        'prix_unitaire',
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'decimal:2',
    ];

    public function commandeMagasin(): BelongsTo
    {
        return $this->belongsTo(CommandesMagasin::class, 'commande_magasin_id');
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(MagasinProduit::class);
    }
}
