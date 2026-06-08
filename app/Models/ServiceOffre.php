<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceOffre extends Model
{
    protected $fillable = [
        'nom',
        'detail',
        'prix',
        'remise',
        'service_id',
        'image',
        'statut',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'remise' => 'decimal:2',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function prestations(): HasMany
    {
        return $this->hasMany(Prestation::class);
    }
}
