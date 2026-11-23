<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vincula cada reporte con la oferta sobre la que se emitió.
 *
 * El esquema original de `reporte` solo guardaba quién reportó, el tipo y el
 * motivo, pero no conservaba a qué oferta correspondía. Sin esa referencia el
 * panel de administración no podía mostrar "sobre qué oferta" vers el reporte,
 * ni el listado de ofertas podía filtrar las reportadas.
 *
 * Se agrega una columna nullable (aditivo: no afecta filas existentes) con
 * clave foránea hacia `oferta`. Las filas creadas antes de esta migración
 * quedan con NULL y se muestran como "Oferta no vinculada".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reporte', function (Blueprint $table) {
            if (!Schema::hasColumn('reporte', 'id_oferta')) {
                $table->integer('id_oferta')->nullable()->after('id_usuario');
            }
        });

        Schema::table('reporte', function (Blueprint $table) {
            $foreign = $this->foreignKeyExists('reporte', 'reporte_id_oferta_fkey');

            if (!$foreign) {
                $table->foreign('id_oferta', 'reporte_id_oferta_fkey')
                    ->references('id_oferta')->on('oferta')
                    ->onUpdate('no action')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reporte', function (Blueprint $table) {
            $foreign = $this->foreignKeyExists('reporte', 'reporte_id_oferta_fkey');

            if ($foreign) {
                $table->dropForeign('reporte_id_oferta_fkey');
            }

            if (Schema::hasColumn('reporte', 'id_oferta')) {
                $table->dropColumn('id_oferta');
            }
        });
    }

    /**
     * Comprueba si la clave foránea ya existe (evita error si la migración
     * se ejecuta dos veces sobre la misma base de datos).
     */
    private function foreignKeyExists(string $table, string $constraint): bool
    {
        $rows = \Illuminate\Support\Facades\DB::select(
            "SELECT 1 FROM pg_constraint WHERE conname = ? AND contype = 'f'",
            [$constraint]
        );

        return count($rows) > 0;
    }
};
