<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeMagasin extends Model
{
    protected $fillable = [
        'nom',
        'icon',
        'statut',
    ];

    public function magasins(): HasMany
    {
        return $this->hasMany(Magasin::class);
    }
}
