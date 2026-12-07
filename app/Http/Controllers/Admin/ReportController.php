<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Oferta;
use App\Models\Reporte;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Moderación de reportes (admin).
 *
 * Conectado a la base de datos PostgreSQL Work_net: el listado, las
 * estadísticas y las acciones (marcar en revisión, resolver, desestimar)
 * se leen y escriben en la tabla `reporte`.
 */
class ReportController extends Controller
{
    /**
     * Estados posibles de un reporte (valores almacenados en la columna
     * `reporte.estado`) con su presentación en la vista.
     */
    private const ESTADOS = [
        'pendiente' => ['key' => 'pending', 'label' => 'Pendiente', 'icon' => 'hourglass-split', 'badge' => 'warning'],
        'en_revision' => ['key' => 'review', 'label' => 'En revisión', 'icon' => 'search', 'badge' => 'info'],
        'resuelto' => ['key' => 'resolved', 'label' => 'Resuelto', 'icon' => 'check-circle-fill', 'badge' => 'success'],
        'descartado' => ['key' => 'archived', 'label' => 'Archivado', 'icon' => 'archive-fill', 'badge' => 'purple'],
    ];

    /**
     * Tipos de reporte que puede enviar un usuario (RF-17).
     */
    private const TIPOS = [
        'fraud' => 'Estafa o fraude',
        'inappropriate' => 'Contenido inapropiado',
        'misleading' => 'Información engañosa',
        'spam' => 'Spam o duplicado',
        'other' => 'Otro',
    ];

    /**
     * Severidad derivada del tipo de reporte: clasificación interna que
     * usa el panel para priorizar la revisión (mismo criterio que el
     * prototipo Administrador - Reportes.html).
     */
    private const SEVERIDADES = [
        'fraud' => ['key' => 'high', 'label' => 'Alta', 'icon' => 'exclamation-triangle-fill'],
        'misleading' => ['key' => 'high', 'label' => 'Alta', 'icon' => 'exclamation-triangle-fill'],
        'inappropriate' => ['key' => 'medium', 'label' => 'Media', 'icon' => 'exclamation-circle-fill'],
        'spam' => ['key' => 'low', 'label' => 'Baja', 'icon' => 'info-circle-fill'],
        'other' => ['key' => 'low', 'label' => 'Baja', 'icon' => 'info-circle-fill'],
    ];

    /**
     * Listado de reportes con filtros server-side y estadísticas reales.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $estado = (string) $request->query('estado', '');
        $tipo = (string) $request->query('tipo', '');

        if ($estado !== '' && !array_key_exists($estado, self::ESTADOS)) {
            $estado = '';
        }
        if ($tipo !== '' && !array_key_exists($tipo, self::TIPOS)) {
            $tipo = '';
        }

        // Las sanciones temporales vencidas reactivan la cuenta y su tarjeta
        // deja de mostrarse (el reporte permanece en BD como historial).
        $this->expirarSanciones();

        $query = Reporte::query()
            ->with(['usuario', 'oferta.empleador', 'adminResolucion'])
            ->leftJoin('oferta', 'reporte.id_oferta', '=', 'oferta.id_oferta')
            ->leftJoin('empleador', 'oferta.id_empleador', '=', 'empleador.id_empleador')
            ->leftJoin('usuario as u_reporta', 'reporte.id_usuario', '=', 'u_reporta.id_usuario')
            ->select('reporte.*')
            ->where(function ($inner) {
                $inner->whereNull('reporte.sancion_tipo')
                    ->orWhere('reporte.sancion_tipo', 'permanente')
                    ->orWhere('reporte.sancion_hasta', '>', now());
            });

        if ($q !== '') {
            $query->where(function ($inner) use ($q) {
                $inner->where('reporte.motivo', 'ILIKE', '%' . $q . '%')
                    ->orWhere('u_reporta.nombre', 'ILIKE', '%' . $q . '%')
                    ->orWhere('u_reporta.email', 'ILIKE', '%' . $q . '%')
                    ->orWhere('oferta.titulo', 'ILIKE', '%' . $q . '%')
                    ->orWhere('empleador.nombre_empresa', 'ILIKE', '%' . $q . '%')
                    ->orWhereRaw("CAST(reporte.id_reporte AS text) ILIKE ?", ['%' . $q . '%']);
            });
        }

        if ($estado !== '') {
            $query->where('reporte.estado', $estado);
        }

        if ($tipo !== '') {
            $query->where('reporte.tipo', $tipo);
        }

        $reportsRaw = $query
            ->orderByDesc('reporte.fecha_creacion')
            ->orderByDesc('reporte.id_reporte')
            ->paginate(10)
            ->withQueryString();

        $reports = $reportsRaw->getCollection()
            ->map(fn (Reporte $reporte) => $this->mapReport($reporte))
            ->all();

        $reports = new LengthAwarePaginator(
            $reports,
            $reportsRaw->total(),
            $reportsRaw->perPage(),
            $reportsRaw->currentPage(),
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // Estadísticas reales (siempre sobre el total, sin filtros aplicados)
        $conteos = Reporte::query()
            ->select('estado', DB::raw('COUNT(*) as total'))
            ->where(function ($inner) {
                $inner->whereNull('sancion_tipo')
                    ->orWhere('sancion_tipo', 'permanente')
                    ->orWhere('sancion_hasta', '>', now());
            })
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $stats = [
            ['icon' => 'flag-fill', 'modifier' => 'danger', 'value' => (string) ($conteos['pendiente'] ?? 0), 'label' => 'Pendientes'],
            ['icon' => 'clock-history', 'modifier' => 'warning', 'value' => (string) ($conteos['en_revision'] ?? 0), 'label' => 'En revisión'],
            ['icon' => 'check-circle-fill', 'modifier' => 'success', 'value' => (string) ($conteos['resuelto'] ?? 0), 'label' => 'Resueltos'],
            ['icon' => 'archive-fill', 'modifier' => 'purple', 'value' => (string) ($conteos['descartado'] ?? 0), 'label' => 'Archivados'],
        ];

        $pendientes = (int) ($conteos['pendiente'] ?? 0);

        return view('admin.reports.index', [
            'reports' => $reports,
            'stats' => $stats,
            'pendientes' => $pendientes,
            'q' => $q,
            'estadoActual' => $estado,
            'tipoActual' => $tipo,
            'estadosDisponibles' => self::ESTADOS,
            'tiposDisponibles' => self::TIPOS,
            'conteos' => $conteos,
        ]);
    }

    /**
     * Marca un reporte como "en revisión".
     */
    public function revisar(int $id): JsonResponse
    {
        return $this->cambiarEstado($id, 'en_revision', 'Reporte marcado como en revisión.', 'revisar_reporte');
    }

    /**
     * Resuelve el reporte y, si corresponde, sanciona a la cuenta del
     * denunciado (empleador titular de la oferta reportada).
     */
    public function resolver(Request $request, int $id): JsonResponse
    {
        $datos = $request->validate([
            'sancion_tipo' => 'required|in:temporal,permanente,none',
            'dias' => 'required_if:sancion_tipo,temporal|nullable|integer|min:1|max:365',
        ]);

        $tipo = $datos['sancion_tipo'];
        $dias = (int) ($datos['dias'] ?? 0);

        $reporte = Reporte::with('oferta.empleador.usuario')->find($id);
        if (!$reporte) {
            return response()->json(['ok' => false, 'message' => 'El reporte no existe o fue eliminado.'], 404);
        }

        $usuario = $reporte->oferta?->empleador?->usuario;
        if ($tipo !== 'none' && !$usuario) {
            return response()->json([
                'ok' => false,
                'message' => 'Este reporte no tiene una oferta vinculada, por lo que no se puede sancionar a ninguna cuenta. Elegí "Sin sanción".',
            ], 422);
        }

        $mensaje = match ($tipo) {
            'temporal' => "Reporte resuelto. Cuenta suspendida por {$dias} " . ($dias === 1 ? 'día' : 'días') . '.',
            'permanente' => 'Reporte resuelto. Cuenta baneada permanentemente.',
            default => 'Reporte resuelto sin sanción.',
        };

        return $this->cambiarEstado(
            $id,
            'resuelto',
            $mensaje,
            'resolver_reporte',
            function (Reporte $reporte) use ($tipo, $dias, $usuario) {
                if ($tipo === 'none' || !$usuario) {
                    $reporte->sancion_tipo = null;
                    $reporte->sancion_hasta = null;
                    return;
                }

                $usuario->estado = 'suspendido';
                $usuario->save();

                $reporte->sancion_tipo = $tipo;
                $reporte->sancion_hasta = $tipo === 'temporal' ? now()->addDays($dias) : null;
            }
        );
    }

    /**
     * Desestima / archiva un reporte sin acción adicional.
     */
    public function descartar(int $id): JsonResponse
    {
        return $this->cambiarEstado($id, 'descartado', 'Reporte desestimado y archivado.', 'descartar_reporte');
    }

    /**
     * Revierte una sanción activa: reactiva la cuenta y limpia la sanción
     * del reporte para que su tarjeta siga visible como resuelta.
     */
    public function revertir(int $id): JsonResponse
    {
        $reporte = Reporte::with('oferta.empleador.usuario')->find($id);

        if (!$reporte) {
            return response()->json(['ok' => false, 'message' => 'El reporte no existe o fue eliminado.'], 404);
        }

        if (!$reporte->sancion_tipo) {
            return response()->json(['ok' => false, 'message' => 'Este reporte no tiene una sanción activa.'], 422);
        }

        $usuario = $reporte->oferta?->empleador?->usuario;
        if ($usuario) {
            $this->auditar('revertir_sancion_usuario', 'usuario', (int) $usuario->id_usuario, [
                'estado' => $usuario->estado,
                'sancion_tipo' => $usuario->sancion_tipo,
                'sancion_hasta' => $usuario->sancion_hasta ? $usuario->sancion_hasta->format('Y-m-d H:i:s') : null,
            ], [
                'estado' => 'activo',
                'sancion_tipo' => null,
                'sancion_hasta' => null,
            ]);
            $usuario->estado = 'activo';
            $usuario->sancion_tipo = null;
            $usuario->sancion_hasta = null;
            $usuario->save();
        }

        $this->auditar('revertir_reporte', 'reporte', (int) $reporte->id_reporte, [
            'sancion_tipo' => $reporte->sancion_tipo,
            'sancion_hasta' => $reporte->sancion_hasta ? $reporte->sancion_hasta->format('Y-m-d H:i:s') : null,
        ], [
            'sancion_tipo' => null,
            'sancion_hasta' => null,
        ]);

        $reporte->sancion_tipo = null;
        $reporte->sancion_hasta = null;
        $reporte->save();

        return response()->json([
            'ok' => true,
            'message' => 'Sanción revertida. La cuenta volvió a estar activa.',
        ]);
    }

    /**
     * Reactiva las cuentas con suspensiones temporales vencidas. No limpia
     * la sanción del reporte: eso permite ocultar su tarjeta del listado
     * sin borrar el historial en la BD.
     */
    private function expirarSanciones(): void
    {
        $vencidas = Reporte::with('oferta.empleador.usuario')
            ->where('sancion_tipo', 'temporal')
            ->whereNotNull('sancion_hasta')
            ->where('sancion_hasta', '<=', now())
            ->get();

        foreach ($vencidas as $reporte) {
            $usuario = $reporte->oferta?->empleador?->usuario;
            if ($usuario && $usuario->estado === 'suspendido') {
                $usuario->estado = 'activo';
                $usuario->save();
            }
        }
    }

    /**
     * Cambia el estado de un reporte y registra quién lo hizo y cuándo.
     */
    private function cambiarEstado(
        int $id,
        string $nuevoEstado,
        string $mensaje,
        string $accion,
        ?callable $antesGuardar = null
    ): JsonResponse
    {
        $reporte = Reporte::find($id);

        if (!$reporte) {
            return response()->json([
                'ok' => false,
                'message' => 'El reporte no existe o fue eliminado.',
            ], 404);
        }

        if ($reporte->estado === $nuevoEstado) {
            return response()->json([
                'ok' => false,
                'message' => 'El reporte ya tiene ese estado.',
            ], 422);
        }

        $estadoAnterior = $reporte->estado;
        $reporte->estado = $nuevoEstado;

        // \"En revisión\" es un estado intermedio: todavía no hay resolución.
        if (in_array($nuevoEstado, ['resuelto', 'descartado'], true)) {
            $reporte->id_admin_resolucion = Auth::id();
            $reporte->fecha_resolucion = now();
        }

        if ($antesGuardar) {
            $antesGuardar($reporte);
        }

        $reporte->save();

        $this->auditar($accion, 'reporte', (int) $reporte->id_reporte, [
            'estado' => $estadoAnterior,
        ], [
            'estado' => $nuevoEstado,
        ]);

        $info = self::ESTADOS[$nuevoEstado];

        return response()->json([
            'ok' => true,
            'message' => $mensaje,
            'nuevoEstado' => $nuevoEstado,
            'estado' => $info['key'],
            'label' => $info['label'],
            'icon' => $info['icon'],
        ]);
    }

    /**
     * Convierte un reporte en el arreglo que espera la vista.
     */
    private function mapReport(Reporte $reporte): array
    {
        $usuario = $reporte->usuario;
        $oferta = $reporte->oferta;
        $empleador = $oferta?->empleador;

        $tipoKey = $reporte->tipo ?? 'other';
        $tipoLabel = self::TIPOS[$tipoKey] ?? 'Otro';
        $severidad = self::SEVERIDADES[$tipoKey] ?? self::SEVERIDADES['other'];

        $estadoKey = $reporte->estado ?? 'pendiente';
        $estado = self::ESTADOS[$estadoKey] ?? self::ESTADOS['pendiente'];

        $nombre = $usuario?->nombre;
        $iniciales = $nombre
            ? strtoupper(preg_replace('/[^A-Za-zÁÉÍÓÚÑáéíóúñ]/u', '', mb_substr($nombre, 0, 2)))
            : 'AN';

        // Sanción aplicada al resolver (null si no hubo o fue revertida)
        $sancionTipo = $reporte->sancion_tipo;
        $sancionHasta = $reporte->sancion_hasta;
        $sancionActiva = $sancionTipo === 'permanente'
            || ($sancionTipo === 'temporal' && $sancionHasta && $sancionHasta->isFuture());

        // Acciones disponibles según el estado actual del reporte
        $actions = [];
        if ($estadoKey === 'pendiente') {
            $actions = ['review', 'resolve', 'dismiss'];
        } elseif ($estadoKey === 'en_revision') {
            $actions = ['resolve', 'dismiss'];
        }
        if ($sancionActiva) {
            $actions[] = 'revert';
        }

        $resueltoPor = $reporte->adminResolucion?->nombre;

        return [
            'id' => $reporte->id_reporte,
            'code' => '#RPT-' . str_pad((string) $reporte->id_reporte, 6, '0', STR_PAD_LEFT),
            'avatar' => $iniciales,
            'title' => $tipoLabel,
            'reporter' => $nombre ?? 'Usuario anónimo',
            'when' => $reporte->fecha_creacion
                ? (string) \Carbon\Carbon::parse($reporte->fecha_creacion)->locale('es')->diffForHumans()
                : 'Hace poco',
            'severity' => $severidad['key'],
            'severityLabel' => $severidad['label'],
            'severityIcon' => $severidad['icon'],
            'reason' => $tipoLabel,
            'reasonKey' => $tipoKey,
            'status' => $estado['key'],
            'statusLabel' => $estado['label'],
            'statusIcon' => $estado['icon'],
            'statusBadge' => $estado['badge'],
            'dbEstado' => $estadoKey,
            'description' => $reporte->motivo ?? 'Sin descripción.',
            'offerId' => $oferta?->id_oferta,
            'offer' => $oferta?->titulo ?? 'Oferta no vinculada',
            'company' => $empleador?->nombre_empresa ?? 'Sin empresa',
            'defendant' => $empleador?->nombre_empresa ?? 'Sin denunciado',
            'sanctionType' => $sancionTipo,
            'sanctionUntil' => $sancionHasta?->translatedFormat('d M Y'),
            'sanctionActive' => (bool) $sancionActiva,
            'actions' => $actions,
            'resolvedBy' => $resueltoPor,
            'resolvedAt' => $reporte->fecha_resolucion
                ? (string) \Carbon\Carbon::parse($reporte->fecha_resolucion)->locale('es')->diffForHumans()
                : null,
        ];
    }
}
