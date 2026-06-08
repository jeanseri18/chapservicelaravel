<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_offres', function (Blueprint $table) {
            if (! Schema::hasColumn('service_offres', 'remise')) {
                $table->decimal('remise', 5, 2)->nullable()->after('prix');
            }
        });
    }

    public function down(): void
    {
        Schema::table('service_offres', function (Blueprint $table) {
            if (Schema::hasColumn('service_offres', 'remise')) {
                $table->dropColumn('remise');
            }
        });
    }
};
