<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Texte affiché dans l’app (carte d’info du type « Pressing »).
     */
    public function up(): void
    {
        $detail = <<<'TXT'
NB : ramassage et livraison gratuits à partir de 5 000 F à Abidjan.
Livraison après 5h du ramassage
Ramassage sur Cocody et Bingerville chaque lundi et jeudi
Ramassage sur Marcory et Treichville chaque mardi et vendredi
Ramassage sur Yopougon chaque mercredi et samedi
TXT;

        $detail = trim($detail);

        DB::table('type_services')
            ->where(function ($q) {
                $q->where('nom', 'Pressing')
                    ->orWhere('icon', 'pressing');
            })
            ->update([
                'detail' => $detail,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        $detail = <<<'TXT'
Ramassage et livraison gratuits à partir de 7000 F
Livraison après 5h du ramassage
Ramassage sur Cocody et Bingerville chaque lundi et jeudi
Ramassage sur Marcory et Treichville chaque mardi et vendredi
Ramassage sur Yopougon chaque mercredi et samedi
TXT;

        $detail = trim($detail);

        DB::table('type_services')
            ->where(function ($q) {
                $q->where('nom', 'Pressing')
                    ->orWhere('icon', 'pressing');
            })
            ->update([
                'detail' => $detail,
                'updated_at' => now(),
            ]);
    }
};
