<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubicación declarada por la empresa al registrarse (texto libre).
     * La sede geolocalizada sigue viviendo en sede + ubicacion.
     * Nullable para no afectar las empresas existentes.
     */
    public function up(): void
    {
        Schema::table('empleador', function (Blueprint $table) {
            $table->string('ubicacion', 255)->nullable()->after('telefono');
        });
    }

    public function down(): void
    {
        Schema::table('empleador', function (Blueprint $table) {
            $table->dropColumn('ubicacion');
        });
    }
};
