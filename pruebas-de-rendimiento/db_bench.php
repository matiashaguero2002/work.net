<?php
/**
 * db_bench.php
 * Benchmark de consultas PostgreSQL con Query Builder y Eloquent (20 repeticiones).
 * Los resultados se anexan a resultados_rendimiento_worknet.json en la clave "db_bench".
 *
 * Uso:
 *   php db_bench.php
 *   set WORKNET_ROOT=C:\ruta\al\repo && php db_bench.php
 *   set DB_BENCH_REPS=20 && php db_bench.php
 *
 * Requisitos: repositorio Work.net instalado (vendor/ y .env con PostgreSQL).
 */

$root = getenv('WORKNET_ROOT');
if (! $root) {
    // Carpeta hermana del anexo: <Proyecto>/work-net
    $root = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'work-net';
}
if (! is_file($root . '/vendor/autoload.php')) {
    fwrite(STDERR, "No se encontró {$root}/vendor/autoload.php. Definí WORKNET_ROOT.\n");
    exit(1);
}

$t0 = microtime(true);
require $root . '/vendor/autoload.php';
$app = require $root . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$bootstrapMs = (microtime(true) - $t0) * 1000;

use App\Models\Oferta;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

$reps = (int) (getenv('DB_BENCH_REPS') ?: 20);

/**
 * Ejecuta una operación n veces y calcula estadísticas descriptivas.
 */
function bench(string $name, int $n, callable $fn): array
{
    $times = [];
    $errors = 0;
    for ($i = 0; $i < $n; $i++) {
        $start = microtime(true);
        try {
            $fn();
        } catch (Throwable $e) {
            $errors++;
        }
        $times[] = (microtime(true) - $start) * 1000;
    }
    sort($times);
    $count = max(1, count($times));

    return [
        'operacion' => $name,
        'n' => $n,
        'avg_ms' => round(array_sum($times) / $count, 3),
        'p95_ms' => round($times[max(0, (int) ceil(0.95 * $count) - 1)], 3),
        'min_ms' => round($times[0], 3),
        'max_ms' => round($times[$count - 1], 3),
        'errores' => $errors,
    ];
}

$ops = [];

// 1) Conexión PDO inicial
$start = microtime(true);
DB::connection()->getPdo();
$pdoMs = (microtime(true) - $start) * 1000;
$ops[] = ['operacion' => 'Conexión PDO inicial', 'n' => 1, 'avg_ms' => round($pdoMs, 3),
          'p95_ms' => round($pdoMs, 3), 'min_ms' => round($pdoMs, 3), 'max_ms' => round($pdoMs, 3), 'errores' => 0];

// 2) Bootstrap de Laravel (CLI)
$ops[] = ['operacion' => 'Bootstrap de Laravel (CLI)', 'n' => 1, 'avg_ms' => round($bootstrapMs, 3),
          'p95_ms' => round($bootstrapMs, 3), 'min_ms' => round($bootstrapMs, 3), 'max_ms' => round($bootstrapMs, 3), 'errores' => 0];

// 3) Consultas equivalentes a la Tabla 23 del TFG
$ops[] = bench('SELECT count(*) FROM oferta', $reps,
    fn () => DB::table('oferta')->count());

$ops[] = bench('Ofertas activas (filtro + orden + limit 15)', $reps,
    fn () => DB::table('oferta')->where('id_estado_oferta', 1)
        ->orderByDesc('fecha_publicacion')->limit(15)->get());

$ops[] = bench('SELECT count(*) FROM usuario', $reps,
    fn () => DB::table('usuario')->count());

$ops[] = bench('Usuarios (limit 20)', $reps,
    fn () => DB::table('usuario')->limit(20)->get());

$ops[] = bench('JOIN oferta + empleador (limit 15)', $reps,
    fn () => DB::table('oferta as o')
        ->join('empleador as e', 'e.id_empleador', '=', 'o.id_empleador')
        ->select('o.id_oferta', 'o.titulo', 'e.nombre_empresa')
        ->limit(15)->get());

$ops[] = bench('Oferta::with(empleador)->limit(15) [Eloquent]', $reps,
    fn () => Oferta::with('empleador')->limit(15)->get());

$ops[] = bench('Usuario::orderBy(fecha_registro)->take(5)', $reps,
    fn () => Usuario::orderBy('fecha_registro')->take(5)->get());

// Impresión de resultados
echo "=== db_bench.php | PostgreSQL " . DB::selectOne('show server_version')->server_version . " | {$reps} repeticiones ===\n";
printf("%-52s %4s %10s %10s %10s %10s %6s\n", 'Operación', 'n', 'Avg(ms)', 'P95(ms)', 'Mín(ms)', 'Máx(ms)', 'Err');
foreach ($ops as $op) {
    printf("%-52s %4d %10.3f %10.3f %10.3f %10.3f %6d\n",
        $op['operacion'], $op['n'], $op['avg_ms'], $op['p95_ms'], $op['min_ms'], $op['max_ms'], $op['errores']);
}

// Anexar al JSON completo
$jsonPath = __DIR__ . DIRECTORY_SEPARATOR . 'resultados_rendimiento_worknet.json';
$data = [];
if (is_file($jsonPath)) {
    $data = json_decode(file_get_contents($jsonPath), true) ?: [];
}
$data['db_bench'] = [
    'fecha' => date('c'),
    'reps' => $reps,
    'motor' => 'PostgreSQL ' . DB::selectOne('show server_version')->server_version,
    'operaciones' => $ops,
];
file_put_contents($jsonPath, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

echo "\nResultados anexados a: {$jsonPath}\n";
