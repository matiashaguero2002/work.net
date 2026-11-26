<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sanción aplicada al resolver un reporte: tipo (temporal/permanente)
     * y fecha de fin. Ambos nullable para no afectar reportes existentes.
     */
    public function up(): void
    {
        Schema::table('reporte', function (Blueprint $table) {
            $table->string('sancion_tipo', 20)->nullable()->after('id_oferta');
            $table->timestamp('sancion_hasta')->nullable()->after('sancion_tipo');
        });
    }

    public function down(): void
    {
        Schema::table('reporte', function (Blueprint $table) {
            $table->dropColumn(['sancion_tipo', 'sancion_hasta']);
        });
    }
};
