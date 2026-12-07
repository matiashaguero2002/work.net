<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Los catálogos se cargaron con IDs explícitos y sus secuencias quedaron
     * detrás del MAX(id). Cualquier INSERT sin ID (por ejemplo, dar de alta
     * un idioma nuevo) chocaba con la PK. Sincronizamos TODAS las secuencias
     * de la BD para que eso no vuelva a pasar en ninguna tabla.
     */
    public function up(): void
    {
        $secuencias = DB::select("
            SELECT relname FROM pg_class
            WHERE relkind = 'S' AND relnamespace = 'public'::regnamespace
            ORDER BY relname
        ");

        foreach ($secuencias as $secuencia) {
            $nombre = $secuencia->relname;

            $uso = DB::select("
                SELECT table_name, column_name FROM information_schema.columns
                WHERE table_schema = 'public' AND column_default LIKE ?
                LIMIT 1
            ", ['%' . $nombre . '%']);

            if (! $uso) {
                continue;
            }

            $tabla = $uso[0]->table_name;
            $columna = $uso[0]->column_name;
            $maximo = DB::table($tabla)->max($columna);

            if ($maximo === null) {
                continue;
            }

            DB::statement('SELECT setval(?::regclass, ?, true)', [$nombre, (int) $maximo]);
        }
    }

    public function down(): void
    {
        // No reversible: solo realinea secuencias con los IDs existentes.
    }
};
