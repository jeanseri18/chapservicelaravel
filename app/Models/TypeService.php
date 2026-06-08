<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeService extends Model
{
    protected $fillable = [
        'nom',
        'icon',
        'detail',
        'statut',
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
