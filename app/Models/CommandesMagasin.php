<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommandesMagasin extends Model
{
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function commandeLignes(): HasMany
    {
        return $this->hasMany(CommandeLigne::class);
    }
}
