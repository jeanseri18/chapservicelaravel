<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'nom',
        'detail',
        'prix',
        'est_apartir_de',
        'image',
        'type_service_id',
        'statut',
    ];

    protected $casts = [
        'est_apartir_de' => 'boolean',
        'prix' => 'decimal:2',
    ];

    public function typeService(): BelongsTo
    {
        return $this->belongsTo(TypeService::class);
    }

    public function serviceOffres(): HasMany
    {
        return $this->hasMany(ServiceOffre::class);
    }

    public function prestations(): HasMany
    {
        return $this->hasMany(Prestation::class);
    }
}
