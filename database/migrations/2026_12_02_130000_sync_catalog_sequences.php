<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{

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

    }
};
