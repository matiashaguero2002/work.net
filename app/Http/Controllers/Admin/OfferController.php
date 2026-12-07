<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Oferta;
use App\Models\Usuario;
use App\Models\Postulacion;
use App\Models\Reporte;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Supervisión de ofertas (admin).
 * Conectado a la BD PostgreSQL Work_net.
 */
class OfferController extends Controller
{
    public function index(Request $request): View
    {
        // Filtros server-side (el listado siempre refleja la BD)
        $q = trim((string) $request->query('q', ''));
        $estadoFiltro = (string) $request->query('estado', '');
        $categoriaFiltro = (int) $request->query('categoria', 0);
        $fechaFiltro = (string) $request->query('fecha', '');

        $mapaEstados = [1 => 'active', 2 => 'paused', 3 => 'closed'];
        if ($estadoFiltro !== '' && $estadoFiltro !== 'reported' && !in_array($estadoFiltro, $mapaEstados, true)) {
            $estadoFiltro = '';
        }
        if (!in_array($fechaFiltro, ['today', 'week', 'month'], true)) {
            $fechaFiltro = '';
        }

        // Consulta base: todas las ofertas de la plataforma
        $query = Oferta::query();

        if ($q !== '') {
            $query->where(function ($inner) use ($q) {
                $inner->where('oferta.titulo', 'ILIKE', '%' . $q . '%')
                    ->orWhere('oferta.descripcion', 'ILIKE', '%' . $q . '%')
                    ->orWhereHas('empleador', fn ($e) => $e->where('nombre_empresa', 'ILIKE', '%' . $q . '%'));
            });
        }

        // "Reportadas": ofertas con al menos un reporte en la tabla `reporte`
        if ($estadoFiltro === 'reported') {
            $query->whereHas('reportes');
        } elseif ($estadoFiltro !== '') {
            $query->where('oferta.id_estado_oferta', (int) array_search($estadoFiltro, $mapaEstados, true));
        }

        if ($categoriaFiltro > 0) {
            $query->where('oferta.id_area', $categoriaFiltro);
        }

        if ($fechaFiltro !== '') {
            $dias = ['today' => 0, 'week' => 7, 'month' => 31][$fechaFiltro];
            $desde = $dias === 0 ? now()->startOfDay() : now()->subDays($dias);
            $query->where('oferta.fecha_publicacion', '>=', $desde);
        }

        // Cargar ofertas con relaciones (objeto paginador original)
        $offersRaw = $query
            ->with(['empleador.usuario', 'areaLaboral', 'modalidad', 'tipoContrato', 'ubicacion', 'reportes'])
            ->orderByDesc('oferta.fecha_publicacion')
            ->orderByDesc('oferta.id_oferta')
            ->paginate(12)
            ->withQueryString();

        // Mapear ofertas Eloquent a arreglos para la vista (compatibilidad con sintaxis $offer['...'])
        $offersMapped = $offersRaw->getCollection()->map(function ($oferta) {
            $empleador = $oferta->empleador;
            $area = $oferta->areaLaboral;
            $modalidad = $oferta->modalidad;
            $contrato = $oferta->tipoContrato;
            $ubicacion = $oferta->ubicacion;

            $initials = $empleador ? mb_substr($empleador->nombre_empresa ?? 'US', 0, 2) : 'US';

            // Mapear estados de oferta
            $statusMap = [1 => 'active', 2 => 'paused', 3 => 'closed'];
            $statusLabelMap = [1 => 'Activa', 2 => 'Pausada', 3 => 'Cerrada'];
            $estadoKey = $oferta->id_estado_oferta ?? 1;
            $status = $statusMap[$estadoKey] ?? 'active';
            $statusLabel = $statusLabelMap[$estadoKey] ?? 'Activa';

            // Badges para la tarjeta
            $badges = [];
            if ($ubicacion) {
                $badges[] = ['icon' => 'geo-alt-fill', 'text' => $ubicacion->ciudad ?? 'Encarnación'];
            }
            if ($modalidad) {
                $badges[] = ['icon' => 'laptop', 'text' => $modalidad->nombre ?? 'Presencial'];
            }
            if ($contrato) {
                $badges[] = ['icon' => 'clock', 'text' => $contrato->nombre ?? 'Tiempo completo'];
            }

            // Contar postulaciones activas (no retiradas)
            $applicants = Postulacion::where('id_oferta', $oferta->id_oferta)
                ->where('id_estado_post', '!=', 5)
                ->count();

            $views = $oferta->visualizaciones ?? 0;

            // Acciones disponibles según estado
            $actions = [];
            if ($estadoKey === 1) {
                $actions[] = 'pause';
                $actions[] = 'cerrar';
                $actions[] = 'delete';
            } elseif ($estadoKey === 2) {
                $actions[] = 'reactivate';
                $actions[] = 'cerrar';
                $actions[] = 'delete';
            } elseif ($estadoKey === 3) {
                $actions[] = 'delete';
            }

            // Reportes reales de esta oferta (tabla `reporte.id_oferta`)
            $reportesCount = $oferta->reportes->count();
            $reportesPendientes = $oferta->reportes
                ->whereIn('estado', ['pendiente', 'en_revision'])
                ->count();

            $reported = null;
            if ($reportesCount > 0) {
                $reported = [
                    'count' => $reportesCount,
                    'pendientes' => $reportesPendientes,
                    'text' => $reportesCount . ' ' . \Illuminate\Support\Str::plural('reporte', $reportesCount),
                ];
            }

            return [
                'id' => $oferta->id_oferta,
                'initials' => strtoupper($initials),
                'title' => $oferta->titulo ?? 'Sin título',
                'company' => $empleador ? $empleador->nombre_empresa : 'Empresa',
                'status' => $status,
                'statusLabel' => $statusLabel,
                'category' => $area ? strtolower(str_replace(' ', '-', $area->nombre)) : 'general',
                'date' => $oferta->fecha_publicacion ? (string) \Carbon\Carbon::parse($oferta->fecha_publicacion)->format('Y-m-d') : '',
                'badges' => $badges,
                'reported' => $reported,
                'description' => mb_strlen($oferta->descripcion ?? '') > 120
                    ? mb_substr($oferta->descripcion ?? '', 0, 120) . '...'
                    : ($oferta->descripcion ?? ''),
                'applicants' => (string) $applicants,
                'views' => (string) $views,
                'actions' => $actions,
            ];
        })->all();

        // Reconstruir paginador con arreglos mapeados
        $offers = new LengthAwarePaginator(
            $offersMapped,
            $offersRaw->total(),
            $offersRaw->perPage(),
            $offersRaw->currentPage(),
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // Estadísticas globales reales de la BD
        $totalOfertas = Oferta::count();
        $ofertasActivas = Oferta::where('id_estado_oferta', 1)->count();
        $ofertasPausadas = Oferta::where('id_estado_oferta', 2)->count();
        $ofertasCerradas = Oferta::where('id_estado_oferta', 3)->count();
        $reportesPendientes = Reporte::whereIn('estado', ['pendiente', 'en_revision'])->count();
        $ofertasReportadas = Reporte::whereNotNull('id_oferta')->distinct()->count('id_oferta');

        $stats = [
            ['icon' => 'briefcase-fill', 'modifier' => '', 'value' => (string) $totalOfertas, 'label' => 'Ofertas totales'],
            ['icon' => 'briefcase-fill', 'modifier' => 'success', 'value' => (string) $ofertasActivas, 'label' => 'Activas'],
            ['icon' => 'flag-fill', 'modifier' => 'danger', 'value' => (string) $reportesPendientes, 'label' => 'Reportes pendientes'],
            ['icon' => 'pause-circle-fill', 'modifier' => 'warning', 'value' => (string) $ofertasPausadas, 'label' => 'Pausadas'],
            ['icon' => 'archive-fill', 'modifier' => 'purple', 'value' => (string) $ofertasCerradas, 'label' => 'Cerradas'],
        ];

        // Distribución por categoría (áreas laborales)
        $areas = DB::table('area_laboral')
            ->select('id_area', 'nombre')
            ->get()
            ->mapWithKeys(fn ($a) => [$a->id_area => $a->nombre])
            ->toArray();

        $categoriaDistribution = [];
        foreach ($areas as $id => $nombre) {
            $count = Oferta::where('id_area', $id)->where('id_estado_oferta', 1)->count();
            if ($count > 0) {
                $categoriaDistribution[$nombre] = (string) $count;
            }
        }

        // Valores disponibles para los filtros
        $estadosDisponibles = $mapaEstados;
        $categoriasDisponibles = $areas;
        $conteos = [
            'total' => $totalOfertas,
            'reported' => $ofertasReportadas,
            'paused' => $ofertasPausadas,
            'active' => $ofertasActivas,
            'closed' => $ofertasCerradas,
        ];

        return view('admin.offers.index', [
            'offers' => $offers,
            'stats' => $stats,
            'categoriaDistribution' => $categoriaDistribution,
            'estadosDisponibles' => $estadosDisponibles,
            'categoriasDisponibles' => $categoriasDisponibles,
            'conteos' => $conteos,
            'q' => $q,
            'estadoActual' => $estadoFiltro,
            'categoriaActual' => $categoriaFiltro,
            'fechaActual' => $fechaFiltro,
        ]);
    }

    public function show($id): \Illuminate\View\View
    {
        // Traer oferta real de la BD con relaciones
        $oferta = Oferta::with(['empleador.usuario', 'areaLaboral', 'modalidad', 'tipoContrato', 'requisitos', 'beneficios', 'ubicacion'])
            ->findOrFail($id);

        $empleador = $oferta->empleador;
        $ubicacion = $oferta->ubicacion;

        // Métricas reales
        $postulantes = Postulacion::where('id_oferta', $oferta->id_oferta)
            ->where('id_estado_post', '!=', 5)
            ->count();
        $vistas = $oferta->visualizaciones ?? 0;
        $diasPublicada = $oferta->fecha_publicacion
            ? (int) now()->diffInDays(\Carbon\Carbon::parse($oferta->fecha_publicacion))
            : 0;

        // Reportes reales de esta oferta (tabla `reporte.id_oferta`)
        $reportes = $oferta->reportes()
            ->with(['usuario', 'adminResolucion'])
            ->orderByDesc('fecha_creacion')
            ->get();

        $reports = $reportes->map(function ($reporte) {
            $tipoKey = $reporte->tipo ?? 'other';
            $tipos = [
                'fraud' => 'Estafa o fraude',
                'inappropriate' => 'Contenido inapropiado',
                'misleading' => 'Información engañosa',
                'spam' => 'Spam o duplicado',
                'other' => 'Otro',
            ];
            $estados = [
                'pendiente' => 'Pendiente',
                'en_revision' => 'En revisión',
                'resuelto' => 'Resuelto',
                'descartado' => 'Archivado',
            ];

            return [
                'id' => $reporte->id_reporte,
                'reason' => ($tipos[$tipoKey] ?? 'Otro') . ' · ' . ($estados[$reporte->estado ?? 'pendiente'] ?? 'Pendiente'),
                'by' => $reporte->usuario?->nombre ?? 'Usuario anónimo',
                'when' => $reporte->fecha_creacion
                    ? (string) \Carbon\Carbon::parse($reporte->fecha_creacion)->locale('es')->diffForHumans()
                    : 'Hace poco',
                'text' => $reporte->motivo ?? 'Sin descripción.',
            ];
        })->values()->all();

        $reportesActivos = $reportes->whereIn('estado', ['pendiente', 'en_revision'])->count();

        // Objeto $offer que espera la vista show.blade.php
        $estadoKey = $oferta->id_estado_oferta ?? 1;
        $statusLabelMap = [1 => 'Activa', 2 => 'Pausada', 3 => 'Cerrada'];
        $statusSlugMap = [1 => 'active', 2 => 'paused', 3 => 'closed'];
        $badgesHero = [
            ['class' => $statusSlugMap[$estadoKey] ?? 'active', 'icon' => 'geo-alt-fill', 'text' => $ubicacion?->ciudad ?? 'Encarnación'],
            ['class' => 'info', 'icon' => 'laptop', 'text' => $oferta->modalidad?->nombre ?? 'Presencial'],
            ['class' => 'info', 'icon' => 'clock', 'text' => $oferta->tipoContrato?->nombre ?? 'Tiempo completo'],
        ];

        $offer = [
            'id' => $oferta->id_oferta,
            'initials' => strtoupper($empleador ? mb_substr($empleador->nombre_empresa ?? 'US', 0, 2) : 'US'),
            'title' => $oferta->titulo ?? 'Sin título',
            'company' => $empleador?->nombre_empresa ?? 'Empresa',
            'published' => $oferta->fecha_publicacion
                ? (string) \Carbon\Carbon::parse($oferta->fecha_publicacion)->locale('es')->diffForHumans()
                : 'Hace poco',
            'reported' => $reportes->isNotEmpty(),
            'heroBadges' => $badgesHero,
            'metrics' => [
                ['value' => (string) $postulantes, 'label' => 'Postulantes'],
                ['value' => (string) $vistas, 'label' => 'Vistas'],
                ['value' => (string) count($reports), 'label' => 'Reportes'],
                ['value' => (string) $diasPublicada, 'label' => 'Días publicada'],
            ],
        ];

        // Descripción en HTML seguro (escapamos y convertimos saltos de línea)
        $descripcionTexto = trim($oferta->descripcion ?? '');
        $requisitosTexto = $oferta->requisitos ?? '';
        $html = '<p>' . nl2br(e($descripcionTexto)) . '</p>';
        if (trim($requisitosTexto) !== '') {
            $html .= '<p><strong>Requisitos:</strong></p><p>' . nl2br(e($requisitosTexto)) . '</p>';
        }
        $description = $html;

        // Información de la oferta
        $offerInfo = [
            ['label' => 'ID de oferta', 'value' => '#O-'.$oferta->id_oferta],
            ['label' => 'Categoría', 'value' => $oferta->areaLaboral?->nombre ?? 'Sin categoría'],
            ['label' => 'Modalidad', 'value' => $oferta->modalidad?->nombre ?? 'Sin definir'],
            ['label' => 'Tipo de contrato', 'value' => $oferta->tipoContrato?->nombre ?? 'Sin definir'],
            ['label' => 'Salario', 'value' => $oferta->remuneracion_min !== null
                ? 'Gs. '.number_format($oferta->remuneracion_min, 0, ',', '.').' - '.($oferta->remuneracion_max ? number_format($oferta->remuneracion_max, 0, ',', '.') : 'a convenir')
                : 'A convenir'],
            ['label' => 'Ubicación', 'value' => $ubicacion
                ? trim(($ubicacion->direccion ?? '') . ', ' . ($ubicacion->ciudad ?? ''), ', ')
                : 'Sin ubicación'],
            ['label' => 'Publicada', 'value' => $oferta->fecha_publicacion
                ? (string) \Carbon\Carbon::parse($oferta->fecha_publicacion)->locale('es')->diffForHumans()
                : 'Hace poco'],
            ['label' => 'Última actualización', 'value' => $oferta->fecha_publicacion
                ? (string) \Carbon\Carbon::parse($oferta->fecha_publicacion)->locale('es')->diffForHumans()
                : 'Hace poco'],
        ];

        // Empleador
        $employerInfo = [
            ['label' => 'Empresa', 'value' => $empleador?->nombre_empresa ?? 'Sin empresa'],
            ['label' => 'Email', 'value' => $empleador?->usuario?->email ?? 'Sin email'],
            ['label' => 'RUC', 'value' => $empleador?->ruc ?? 'Sin RUC'],
            ['label' => 'Ofertas publicadas', 'value' => (string) Oferta::where('id_empleador', $empleador?->id_empleador)->count()],
            ['label' => 'Estado', 'value' => $empleador?->usuario?->estado ?? 'activo', 'style' => in_array($empleador?->usuario?->estado ?? 'activo', ['activo', null]) ? 'color: var(--wn-success)' : 'color: var(--wn-danger)'],
        ];

        // Enlace a la vista pública de la oferta (el mapa acepta ?offer=)
        $urlPublica = route('map.index') . '?offer=' . $oferta->id_oferta;

        return view('admin.offers.show', [
            'offer' => $offer,
            'description' => $description,
            'reports' => $reports,
            'reportesActivos' => $reportesActivos,
            'offerInfo' => $offerInfo,
            'employerInfo' => $employerInfo,
            'id' => $id,
            'idEmpleador' => $empleador?->usuario?->id_usuario,
            'urlPublica' => $urlPublica,
        ]);
    }

    public function pausar($id): \Illuminate\Http\JsonResponse
    {
        $oferta = Oferta::findOrFail($id);

        if ($oferta->id_estado_oferta !== 1) {
            return response()->json(['ok' => false, 'message' => 'Solo ofertas activas se pueden pausar.'], 422);
        }

        $oferta->id_estado_oferta = 2; // Pausada
        $oferta->save();
        $this->auditar('pausar_oferta', 'oferta', (int) $oferta->id_oferta, ['estado' => 1], ['estado' => 2]);

        return response()->json([
            'ok' => true,
            'message' => 'Oferta pausada correctamente.',
            'nuevoEstado' => 'pausada',
            'icon' => 'pause-circle-fill',
            'label' => 'Pausada',
        ]);
    }

    public function reactivar($id): \Illuminate\Http\JsonResponse
    {
        $oferta = Oferta::findOrFail($id);

        if ($oferta->id_estado_oferta !== 2) {
            return response()->json(['ok' => false, 'message' => 'Solo ofertas pausadas se pueden reactivar.'], 422);
        }

        $oferta->id_estado_oferta = 1; // Activa
        $oferta->save();
        $this->auditar('reactivar_oferta', 'oferta', (int) $oferta->id_oferta, ['estado' => 2], ['estado' => 1]);

        return response()->json([
            'ok' => true,
            'message' => 'Oferta reactivada correctamente.',
            'nuevoEstado' => 'activa',
            'icon' => 'check-circle-fill',
            'label' => 'Activa',
        ]);
    }

    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $oferta = Oferta::findOrFail($id);

        $this->auditar('eliminar_oferta', 'oferta', (int) $oferta->id_oferta, [
            'titulo' => $oferta->titulo,
            'id_empleador' => (int) $oferta->id_empleador,
        ], null);

        // Eliminar registros dependientes para no romper la integridad referencial
        DB::table('requisito_oferta')->where('id_oferta', $id)->delete();
        DB::table('beneficio_oferta')->where('id_oferta', $id)->delete();
        DB::table('postulacion')->where('id_oferta', $id)->delete();
        DB::table('oferta_guardada')->where('id_oferta', $id)->delete();

        $oferta->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Oferta eliminada correctamente.',
        ]);
    }

    public function cerrar($id): \Illuminate\Http\JsonResponse
    {
        $oferta = Oferta::findOrFail($id);

        if ($oferta->id_estado_oferta !== 1 && $oferta->id_estado_oferta !== 2) {
            return response()->json(['ok' => false, 'message' => 'La oferta ya no está activa.'], 422);
        }

        $estadoAnterior = (int) $oferta->id_estado_oferta;
        $oferta->id_estado_oferta = 3; // Cerrada
        $oferta->fecha_cierre = now();
        $oferta->save();
        $this->auditar('cerrar_oferta', 'oferta', (int) $oferta->id_oferta, ['estado' => $estadoAnterior], ['estado' => 3]);

        return response()->json([
            'ok' => true,
            'message' => 'Oferta cerrada correctamente.',
            'nuevoEstado' => 'cerrada',
            'icon' => 'x-circle-fill',
            'label' => 'Cerrada',
        ]);
    }
}