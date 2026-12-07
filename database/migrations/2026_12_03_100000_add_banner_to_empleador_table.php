<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Banner de fondo elegido por la empresa; se usa en su perfil y
     * como imagen de sus ofertas en el mapa.
     */
    public function up(): void
    {
        Schema::table('empleador', function (Blueprint $table) {
            $table->string('banner', 255)->nullable()->after('logo');
        });
    }

    public function down(): void
    {
        Schema::table('empleador', function (Blueprint $table) {
            $table->dropColumn('banner');
        });
    }
};
