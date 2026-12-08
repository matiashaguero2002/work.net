<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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

    private function foreignKeyExists(string $table, string $constraint): bool
    {
        $rows = \Illuminate\Support\Facades\DB::select(
            "SELECT 1 FROM pg_constraint WHERE conname = ? AND contype = 'f'",
            [$constraint]
        );

        return count($rows) > 0;
    }
};
