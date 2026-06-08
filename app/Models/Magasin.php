<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Magasin extends Model
{
    protected $fillable = [
        'type_magasin_id',
        'nom',
        'logo',
        'statut',
    ];

    protected function logo(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => chap_media_url($value),
        );
    }

    public function typeMagasin(): BelongsTo
    {
        return $this->belongsTo(TypeMagasin::class);
    }

    public function produits(): HasMany
    {
        return $this->hasMany(MagasinProduit::class);
    }
}
