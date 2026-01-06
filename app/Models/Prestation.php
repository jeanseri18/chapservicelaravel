<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prestation extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'service_offre_id',
        'prix',
        'quantite',
        'adresse_livraison',
        'nom_client',
        'numero_client',
        'statut',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'quantite' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function serviceOffre(): BelongsTo
    {
        return $this->belongsTo(ServiceOffre::class);
    }
}
