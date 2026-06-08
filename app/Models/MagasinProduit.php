<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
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
        'magasin_id',
        'statut',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'quantite' => 'integer',
    ];

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => chap_media_url($value),
        );
    }

    protected $appends = [
        'type_magasin_id',
        'type_magasin',
    ];

    public function magasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class);
    }

    public function getTypeMagasinIdAttribute(): ?int
    {
        return $this->magasin?->type_magasin_id;
    }

    public function getTypeMagasinAttribute(): ?TypeMagasin
    {
        return $this->magasin?->typeMagasin;
    }

    public function commandeLignes(): HasMany
    {
        return $this->hasMany(CommandeLigne::class);
    }
}
