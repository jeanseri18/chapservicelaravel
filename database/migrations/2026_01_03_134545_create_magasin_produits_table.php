<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('magasin_produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('detail')->nullable();
            $table->decimal('prix', 10, 2);
            $table->integer('quantite')->default(0);
            $table->string('image')->nullable();
            $table->foreignId('type_magasin_id')->constrained('type_magasins');
            $table->string('statut')->default('actif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('magasin_produits');
    }
};
