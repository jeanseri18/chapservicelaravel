<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MagasinProduit extends Model
{
    protected $fillable = [
        'nom',
        'detail',
        'prix',
        'quantite',
        'image',
        'type_magasin_id',
        'statut',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'quantite' => 'integer',
    ];

    public function typeMagasin(): BelongsTo
    {
        return $this->belongsTo(TypeMagasin::class);
    }

    public function commandeLignes(): HasMany
    {
        return $this->hasMany(CommandeLigne::class);
    }
}
