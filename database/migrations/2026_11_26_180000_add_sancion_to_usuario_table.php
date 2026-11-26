<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sanción aplicada directamente a una cuenta desde el panel admin.
     * Ambos campos nullable para no afectar usuarios existentes.
     */
    public function up(): void
    {
        Schema::table('usuario', function (Blueprint $table) {
            $table->string('sancion_tipo', 20)->nullable()->after('estado');
            $table->timestamp('sancion_hasta')->nullable()->after('sancion_tipo');
        });
    }

    public function down(): void
    {
        Schema::table('usuario', function (Blueprint $table) {
            $table->dropColumn(['sancion_tipo', 'sancion_hasta']);
        });
    }
};
