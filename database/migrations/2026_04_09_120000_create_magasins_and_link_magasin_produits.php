 <?php

use App\Models\Magasin;
use App\Models\MagasinProduit;
use App\Models\TypeMagasin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magasins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_magasin_id')->constrained('type_magasins')->cascadeOnDelete();
            $table->string('nom');
            $table->string('logo')->nullable();
            $table->string('statut')->default('actif');
            $table->timestamps();
        });

        Schema::table('magasin_produits', function (Blueprint $table) {
            $table->foreignId('magasin_id')->nullable()->after('id')->constrained('magasins');
        });

        foreach (TypeMagasin::query()->orderBy('id')->get() as $type) {
            Magasin::create([
                'type_magasin_id' => $type->id,
                'nom' => $type->nom.' — Magasin principal',
                'logo' => null,
                'statut' => 'actif',
            ]);
        }

        foreach (MagasinProduit::query()->get() as $produit) {
            $magasin = Magasin::query()
                ->where('type_magasin_id', $produit->type_magasin_id)
                ->orderBy('id')
                ->first();
            if ($magasin) {
                $produit->magasin_id = $magasin->id;
                $produit->save();
            }
        }

        Schema::table('magasin_produits', function (Blueprint $table) {
            $table->dropForeign(['type_magasin_id']);
            $table->dropColumn('type_magasin_id');
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE magasin_produits MODIFY magasin_id BIGINT UNSIGNED NOT NULL');
        }
    }

    public function down(): void
    {
        Schema::table('magasin_produits', function (Blueprint $table) {
            $table->foreignId('type_magasin_id')->nullable()->constrained('type_magasins');
        });

        foreach (MagasinProduit::query()->with('magasin')->get() as $produit) {
            if ($produit->magasin) {
                $produit->type_magasin_id = $produit->magasin->type_magasin_id;
                $produit->save();
            }
        }

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE magasin_produits MODIFY type_magasin_id BIGINT UNSIGNED NOT NULL');
        }

        Schema::table('magasin_produits', function (Blueprint $table) {
            $table->dropForeign(['magasin_id']);
            $table->dropColumn('magasin_id');
        });

        Schema::dropIfExists('magasins');
    }
};
