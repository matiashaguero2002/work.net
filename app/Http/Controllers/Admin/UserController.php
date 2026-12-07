<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Gestión de usuarios (admin).
 * Conectado a la base de datos PostgreSQL Work_net.
 */
class UserController extends Controller
{
    /** Roles y estados admitidos por los filtros del listado. */
    private const ROLES = ['candidato', 'empleador', 'admin'];
    private const ESTADOS = ['activo', 'pendiente', 'suspendido'];
    private const RANGOS_FECHA = ['today' => 0, 'week' => 7, 'month' => 31];

    /**
     * Listado de usuarios con filtros server-side (búsqueda, rol, estado y
     * fecha de registro) y estadísticas reales de la base de datos.
     */
    public function index(Request $request): View
    {
        // Las suspensiones temporales vencidas se reactivan automáticamente.
        $this->expirarSanciones();

        $q = trim((string) $request->query('q', ''));
        $rol = (string) $request->query('rol', '');
        $estado = (string) $request->query('estado', '');
        $fecha = (string) $request->query('fecha', '');

        if (!in_array($rol, self::ROLES, true)) {
            $rol = '';
        }
        if (!in_array($estado, self::ESTADOS, true)) {
            $estado = '';
        }
        if (!array_key_exists($fecha, self::RANGOS_FECHA)) {
            $fecha = '';
        }

        // Consulta base con la empresa (para poder buscar por nombre de empresa)
        $query = Usuario::query()
            ->leftJoin('empleador', 'empleador.id_usuario', '=', 'usuario.id_usuario')
            ->select('usuario.*');

        if ($q !== '') {
            $query->where(function ($inner) use ($q) {
                $inner->where('usuario.nombre', 'ILIKE', '%' . $q . '%')
                    ->orWhere('usuario.email', 'ILIKE', '%' . $q . '%')
                    ->orWhere('empleador.nombre_empresa', 'ILIKE', '%' . $q . '%');
            });
        }

        if ($rol !== '') {
            $query->where('usuario.rol', $rol);
        }

        if ($estado !== '') {
            $query->where('usuario.estado', $estado);
        }

        if ($fecha !== '') {
            $dias = self::RANGOS_FECHA[$fecha];
            $desde = $dias === 0 ? now()->startOfDay() : now()->subDays($dias);
            $query->where('usuario.fecha_registro', '>=', $desde);
        }

        $usersRaw = $query
            ->orderByDesc('usuario.fecha_registro')
            ->orderByDesc('usuario.id_usuario')
            ->paginate(10)
            ->withQueryString();

        // Mapear objetos Eloquent a arreglos para compatibilidad con la vista
        $users = $usersRaw->getCollection()->map(function ($user) {
            $initials = mb_substr($user->nombre ?? 'US', 0, 2);
            $roleLabels = ['candidato' => 'Candidato', 'empleador' => 'Empleador', 'admin' => 'Administrador'];
            $statusLabels = ['activo' => 'Activo', 'pendiente' => 'Pendiente', 'suspendido' => 'Suspendido'];
            $statusIcons = ['activo' => 'check-circle-fill', 'pendiente' => 'hourglass-split', 'suspendido' => 'x-circle-fill'];

            $sancionTipo = $user->sancion_tipo;
            $sancionHasta = $user->sancion_hasta;
            $sancionActiva = $sancionTipo === 'permanente'
                || ($sancionTipo === 'temporal' && $sancionHasta && $sancionHasta->isFuture());

            $actions = [];
            if ($user->estado === 'activo') {
                $actions[] = 'suspend';
            } elseif ($user->estado === 'pendiente') {
                $actions[] = 'approve';
                $actions[] = 'reject';
            } elseif ($user->estado === 'suspendido') {
                $actions[] = $sancionActiva ? 'revert' : 'reactivate';
                $actions[] = 'delete';
            }

            return [
                'id' => $user->id_usuario,
                'initials' => strtoupper($initials),
                'name' => $user->nombre ?? 'Sin nombre',
                'email' => $user->email,
                'role' => $user->rol,
                'roleLabel' => $roleLabels[$user->rol] ?? ucfirst((string) $user->rol),
                'status' => $user->estado ?? 'activo',
                'statusIcon' => $statusIcons[$user->estado] ?? 'hourglass-split',
                'statusLabel' => $statusLabels[$user->estado] ?? ucfirst((string) $user->estado),
                'registered' => $user->fecha_registro
                    ? (string) \Carbon\Carbon::parse($user->fecha_registro)->locale('es')->diffForHumans()
                    : 'Hace poco',
                'registeredDate' => $user->fecha_registro
                    ? (string) \Carbon\Carbon::parse($user->fecha_registro)->format('Y-m-d')
                    : '',
                'sanctionType' => $sancionTipo,
                'sanctionUntil' => $sancionHasta?->translatedFormat('d M Y'),
                'sanctionActive' => (bool) $sancionActiva,
                'actions' => $actions,
            ];
        })->all();

        // Reconstruir el paginador con los arreglos mapeados
        $users = new LengthAwarePaginator(
            $users,
            $usersRaw->total(),
            $usersRaw->perPage(),
            $usersRaw->currentPage(),
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // Conteos reales por estado (se usan en las tarjetas y en las pestañas)
        $conteos = Usuario::query()
            ->select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $totalUsuarios = (int) $conteos->sum();
        $usuariosActivos = (int) ($conteos['activo'] ?? 0);
        $usuariosPendientes = (int) ($conteos['pendiente'] ?? 0);
        $usuariosSuspendidos = (int) ($conteos['suspendido'] ?? 0);

        $stats = [
            ['icon' => 'people-fill', 'modifier' => '', 'value' => (string) $totalUsuarios, 'label' => 'Total'],
            ['icon' => 'check-circle-fill', 'modifier' => 'success', 'value' => (string) $usuariosActivos, 'label' => 'Activos'],
            ['icon' => 'hourglass-split', 'modifier' => 'warning', 'value' => (string) $usuariosPendientes, 'label' => 'Pendientes'],
            ['icon' => 'x-circle-fill', 'modifier' => 'danger', 'value' => (string) $usuariosSuspendidos, 'label' => 'Suspendidos'],
        ];

        // Distribución por rol (datos reales)
        $porRol = Usuario::query()
            ->select('rol', DB::raw('COUNT(*) as total'))
            ->groupBy('rol')
            ->pluck('total', 'rol');

        $candidatos = (int) ($porRol['candidato'] ?? 0);
        $empleadores = (int) ($porRol['empleador'] ?? 0);
        $administradores = (int) ($porRol['admin'] ?? 0);

        $roleDistribution = [
            ['key' => 'candidate', 'icon' => 'person-fill', 'label' => 'Candidatos', 'value' => (string) $candidatos, 'share' => number_format(($candidatos / max($totalUsuarios, 1)) * 100, 1) . ' % del total'],
            ['key' => 'employer', 'icon' => 'building-fill', 'label' => 'Empleadores', 'value' => (string) $empleadores, 'share' => number_format(($empleadores / max($totalUsuarios, 1)) * 100, 1) . ' % del total'],
            ['key' => 'admin', 'icon' => 'shield-lock-fill', 'label' => 'Administradores', 'value' => (string) $administradores, 'share' => number_format(($administradores / max($totalUsuarios, 1)) * 100, 1) . ' % del total'],
        ];

        return view('admin.users.index', [
            'users' => $users,
            'stats' => $stats,
            'roleDistribution' => $roleDistribution,
            'rolesDisponibles' => self::ROLES,
            'estadosDisponibles' => self::ESTADOS,
            'conteos' => $conteos,
            'q' => $q,
            'rolActual' => $rol,
            'estadoActual' => $estado,
            'fechaActual' => $fecha,
        ]);
    }

    public function show($id): View
    {
        // Traer usuario real de la BD
        $usuario = Usuario::with(['candidato', 'empleador'])->findOrFail($id);

        // Arreglo de presentación que espera la vista (misma forma que el listado)
        $roleLabels = ['candidato' => 'Candidato', 'empleador' => 'Empleador', 'admin' => 'Administrador'];
        $statusLabels = ['activo' => 'Activo', 'pendiente' => 'Pendiente', 'suspendido' => 'Suspendido'];
        $statusIcons = ['activo' => 'check-circle-fill', 'pendiente' => 'hourglass-split', 'suspendido' => 'x-circle-fill'];

        $estado = $usuario->estado ?? 'activo';
        $sancionTipo = $usuario->sancion_tipo;
        $sancionHasta = $usuario->sancion_hasta;
        $sancionActiva = $sancionTipo === 'permanente'
            || ($sancionTipo === 'temporal' && $sancionHasta && $sancionHasta->isFuture());
        $user = [
            'id' => $usuario->id_usuario,
            'initials' => strtoupper(mb_substr($usuario->nombre ?? 'US', 0, 2)),
            'name' => $usuario->nombre ?? 'Sin nombre',
            'email' => $usuario->email,
            'role' => $usuario->rol,
            'roleLabel' => $roleLabels[$usuario->rol] ?? ucfirst((string) $usuario->rol),
            'status' => $estado,
            'statusIcon' => $statusIcons[$estado] ?? 'hourglass-split',
            'statusLabel' => $statusLabels[$estado] ?? ucfirst((string) $estado),
            'sanctionType' => $sancionTipo,
            'sanctionUntil' => $sancionHasta?->translatedFormat('d M Y'),
            'sanctionActive' => (bool) $sancionActiva,
        ];

        // Datos personales
        $personalRows = [
            ['label' => 'Nombre completo', 'value' => $usuario->nombre ?? 'Sin nombre'],
            ['label' => 'Email', 'value' => $usuario->email],
            ['label' => 'Teléfono', 'value' => $usuario->empleador?->telefono ?? $usuario->candidato?->telefono ?? 'No registrado'],
            ['label' => 'Ciudad', 'value' => 'No registrada'],
            ['label' => 'Fecha de nacimiento', 'value' => $usuario->candidato?->fecha_nacimiento ?? 'No registrada'],
            ['label' => 'Fecha de registro', 'value' => $usuario->fecha_registro ? (string) \Carbon\Carbon::parse($usuario->fecha_registro)->locale('es')->diffForHumans() : 'No registrada'],
            ['label' => 'Último acceso', 'value' => $usuario->ultimo_acceso ? (string) \Carbon\Carbon::parse($usuario->ultimo_acceso)->locale('es')->diffForHumans() : 'Nunca'],
        ];

        // Información de cuenta
        $accountRows = [
            ['label' => 'ID de usuario', 'value' => '#' . str_pad((string) $usuario->id_usuario, 6, '0', STR_PAD_LEFT)],
            ['label' => 'Rol', 'value' => ucfirst((string) $usuario->rol)],
            ['label' => 'Estado', 'value' => ucfirst((string) $estado), 'icon' => in_array($estado, ['activo', null]) ? 'check-circle-fill' : 'hourglass-split', 'iconStyle' => in_array($estado, ['activo', null]) ? 'color: var(--wn-success)' : 'color: var(--wn-danger)'],
            ['label' => 'Email verificado', 'value' => 'Sí'],
            ['label' => 'Perfil completo', 'value' => $usuario->candidato || $usuario->empleador ? '100 %' : '0 %'],
            ['label' => 'CV cargado', 'value' => $usuario->candidato?->cv ? 'Sí' : 'No'],
            ['label' => 'Verificación de identidad', 'value' => 'No'],
        ];

        $idCandidato = $usuario->candidato?->id_candidato;

        // Estadísticas del usuario (postulaciones, guardadas, entrevistas)
        $userStats = [
            ['value' => (string) ($idCandidato
                ? DB::table('postulacion')->where('id_candidato', $idCandidato)->where('id_estado_post', '!=', 5)->count()
                : 0), 'label' => 'Postulaciones'],
            ['value' => (string) ($idCandidato
                ? DB::table('oferta_guardada')->where('id_candidato', $idCandidato)->count()
                : 0), 'label' => 'Guardadas'],
            ['value' => (string) ($idCandidato
                ? DB::table('entrevista')
                    ->whereIn('id_postulacion', function ($q) use ($idCandidato) {
                        $q->select('id_postulacion')->from('postulacion')->where('id_candidato', $idCandidato);
                    })
                    ->count()
                : 0), 'label' => 'Entrevistas'],
        ];

        // Actividad reciente del usuario (postulaciones)
        $activity = $idCandidato
            ? DB::table('postulacion as p')
                ->join('oferta as o', 'p.id_oferta', '=', 'o.id_oferta')
                ->join('empleador as e', 'o.id_empleador', '=', 'e.id_empleador')
                ->where('p.id_candidato', $idCandidato)
                ->where('p.id_estado_post', '!=', 5)
                ->orderByDesc('p.fecha_postulacion')
                ->take(5)
                ->get()
                ->map(function ($p) {
                    $empresa = $p->nombre_empresa ?? 'Empresa';
                    $titulo = $p->titulo ?? 'Oferta';

                    return [
                        'icon' => 'file-earmark-text-fill',
                        'modifier' => '',
                        'special' => 'applied',
                        'action' => $titulo . '|' . 'en ' . $empresa,
                        'actor' => $empresa,
                        'time' => $p->fecha_postulacion
                            ? (string) \Carbon\Carbon::parse($p->fecha_postulacion)->locale('es')->diffForHumans()
                            : 'Hace poco',
                    ];
                })
                ->values()
                ->all()
            : [];

        // Últimas postulaciones vistas en el sistema
        $applications = $idCandidato
            ? DB::table('postulacion as p')
                ->join('oferta as o', 'p.id_oferta', '=', 'o.id_oferta')
                ->join('empleador as e', 'o.id_empleador', '=', 'e.id_empleador')
                ->where('p.id_candidato', $idCandidato)
                ->where('p.id_estado_post', '!=', 5)
                ->orderByDesc('p.fecha_postulacion')
                ->take(3)
                ->get()
                ->map(function ($p) {
                    $empresa = $p->nombre_empresa ?? 'Empresa';

                    return [
                        'id' => $p->id_oferta,
                        'logo' => strtoupper(mb_substr($empresa, 0, 2)),
                        'title' => $p->titulo ?? 'Oferta',
                        'meta' => $empresa . ' · ' . ($p->fecha_postulacion
                            ? (string) \Carbon\Carbon::parse($p->fecha_postulacion)->locale('es')->diffForHumans()
                            : 'Hace poco'),
                        'statusClass' => 'active',
                        'status' => match ((int) $p->id_estado_post) {
                            1 => 'Registrada',
                            2 => 'En revisión',
                            3, 6 => 'Entrevista',
                            4 => 'Rechazada',
                            5 => 'Retirada',
                            default => 'Sin estado',
                        },
                    ];
                })
                ->values()
                ->all()
            : [];

        return view('admin.users.show', [
            'user' => $user,
            'usuario' => $usuario,
            'personalRows' => $personalRows,
            'accountRows' => $accountRows,
            'userStats' => $userStats,
            'activity' => $activity,
            'applications' => $applications,
            'id' => $id,
        ]);
    }

    /**
     * Suspender un usuario, con suspension temporal (días) o ban permanente.
     */
    public function suspender(Request $request, $id): JsonResponse
    {
        $usuario = Usuario::findOrFail($id);

        if ($usuario->id_usuario === Auth::id() || $usuario->estado === 'suspendido') {
            return response()->json(['ok' => false, 'message' => 'No se puede realizar esta acción.'], 422);
        }

        $datos = $request->validate([
            'sancion_tipo' => 'required|in:temporal,permanente,none',
            'dias' => 'required_if:sancion_tipo,temporal|nullable|integer|min:1|max:365',
        ]);

        $tipo = $datos['sancion_tipo'];
        $dias = (int) ($datos['dias'] ?? 0);

        $estadoAnterior = $usuario->estado;
        $usuario->estado = 'suspendido';
        $usuario->sancion_tipo = $tipo === 'none' ? null : $tipo;
        $usuario->sancion_hasta = $tipo === 'temporal' ? now()->addDays($dias) : null;
        $usuario->save();

        $this->auditar('suspender_usuario', 'usuario', (int) $usuario->id_usuario, [
            'estado' => $estadoAnterior,
            'sancion_tipo' => $usuario->sancion_tipo ?? null,
            'sancion_hasta' => $usuario->sancion_hasta ? $usuario->sancion_hasta->format('Y-m-d H:i:s') : null,
        ], [
            'estado' => 'suspendido',
            'sancion_tipo' => $tipo === 'none' ? null : $tipo,
            'sancion_hasta' => $tipo === 'temporal' ? now()->addDays($dias)->format('Y-m-d H:i:s') : null,
        ]);

        $mensaje = match ($tipo) {
            'temporal' => "Usuario suspendido por {$dias} " . ($dias === 1 ? 'día' : 'días') . '.',
            'permanente' => 'Usuario baneado permanentemente.',
            default => 'Usuario suspendido correctamente.',
        };

        return response()->json([
            'ok' => true,
            'message' => $mensaje,
            'nuevoEstado' => 'suspendido',
            'icon' => 'x-circle-fill',
            'label' => 'Suspendido',
        ]);
    }

    /**
     * Reactivar un usuario suspendido y limpiar cualquier sanción activa.
     */
    public function reactivar($id): JsonResponse
    {
        $usuario = Usuario::findOrFail($id);

        if ($usuario->estado !== 'suspendido') {
            return response()->json(['ok' => false, 'message' => 'El usuario ya está activo.'], 422);
        }

        $estadoAnterior = $usuario->estado;
        $usuario->estado = 'activo';
        $usuario->sancion_tipo = null;
        $usuario->sancion_hasta = null;
        $usuario->save();

        $this->auditar('reactivar_usuario', 'usuario', (int) $usuario->id_usuario, [
            'estado' => $estadoAnterior,
            'sancion_tipo' => $usuario->sancion_tipo ?? null,
            'sancion_hasta' => $usuario->sancion_hasta ? $usuario->sancion_hasta->format('Y-m-d H:i:s') : null,
        ], [
            'estado' => 'activo',
            'sancion_tipo' => null,
            'sancion_hasta' => null,
        ]);

        return $this->ok('Usuario reactivado correctamente.', 'activo');
    }

    /**
     * Reactiva automáticamente las cuentas con suspensiones vencidas.
     */
    private function expirarSanciones(): void
    {
        Usuario::where('sancion_tipo', 'temporal')
            ->whereNotNull('sancion_hasta')
            ->where('sancion_hasta', '<=', now())
            ->where('estado', 'suspendido')
            ->get()
            ->each(function (Usuario $usuario) {
                $usuario->estado = 'activo';
                $usuario->sancion_tipo = null;
                $usuario->sancion_hasta = null;
                $usuario->save();
            });
    }

    /**
     * Aprobar un usuario pendiente de verificación.
     */
    public function aprobar($id): JsonResponse
    {
        $usuario = Usuario::findOrFail($id);

        if ($usuario->estado !== 'pendiente') {
            return response()->json(['ok' => false, 'message' => 'Solo se pueden aprobar usuarios pendientes.'], 422);
        }

        $estadoAnterior = $usuario->estado;
        $usuario->estado = 'activo';
        $usuario->save();

        $this->auditar('aprobar_usuario', 'usuario', (int) $usuario->id_usuario, [
            'estado' => $estadoAnterior,
        ], [
            'estado' => 'activo',
        ]);

        return $this->ok('Usuario aprobado correctamente.', 'activo');
    }

    /**
     * Rechazar un usuario pendiente: queda suspendido (sin acceso).
     */
    public function rechazar($id): JsonResponse
    {
        $usuario = Usuario::findOrFail($id);

        if ($usuario->estado !== 'pendiente') {
            return response()->json(['ok' => false, 'message' => 'Solo se pueden rechazar usuarios pendientes.'], 422);
        }

        $estadoAnterior = $usuario->estado;
        $usuario->estado = 'suspendido';
        $usuario->save();

        $this->auditar('rechazar_usuario', 'usuario', (int) $usuario->id_usuario, [
            'estado' => $estadoAnterior,
        ], [
            'estado' => 'suspendido',
        ]);

        return $this->ok('Usuario rechazado. No podrá acceder a la plataforma.', 'suspendido');
    }

    /**
     * Eliminar un usuario junto con todos sus datos dependientes.
     *
     * Se ejecuta en una transacción y en orden inverso a las claves
     * foráneas para no violar la integridad referencial de PostgreSQL.
     */
    public function destroy($id): JsonResponse
    {
        $usuario = Usuario::findOrFail($id);

        if ($usuario->id_usuario === Auth::id()) {
            return response()->json(['ok' => false, 'message' => 'No podés eliminar tu propia cuenta.'], 422);
        }

        if ($usuario->rol === 'admin') {
            $otrosAdmins = Usuario::where('rol', 'admin')->where('id_usuario', '!=', $usuario->id_usuario)->count();
            if ($otrosAdmins === 0) {
                return response()->json(['ok' => false, 'message' => 'No se puede eliminar el único administrador de la plataforma.'], 422);
            }
        }

        // Auditar la eliminación antes de borrar los datos dependientes.
        $this->auditar('eliminar_usuario', 'usuario', (int) $usuario->id_usuario, [
            'nombre' => $usuario->nombre,
            'email' => $usuario->email,
            'rol' => $usuario->rol,
            'estado' => $usuario->estado,
        ], null);

        DB::transaction(function () use ($usuario) {
            $idUsuario = $usuario->id_usuario;

            // 1) Registros que apuntan directamente al usuario
            DB::table('reporte')
                ->where('id_usuario', $idUsuario)
                ->orWhere('id_admin_resolucion', $idUsuario)
                ->update(['id_usuario' => null, 'id_admin_resolucion' => null]);
            DB::table('notificacion')->where('id_usuario', $idUsuario)->delete();
            DB::table('historial_estado')->where('id_usuario_cambio', $idUsuario)->delete();

            // 2) Datos del candidato
            $candidato = DB::table('candidato')->where('id_usuario', $idUsuario)->first();
            if ($candidato) {
                $idCandidato = $candidato->id_candidato;

                $idsPostulaciones = DB::table('postulacion')->where('id_candidato', $idCandidato)->pluck('id_postulacion');

                if ($idsPostulaciones->isNotEmpty()) {
                    DB::table('entrevista')->whereIn('id_postulacion', $idsPostulaciones)->delete();
                    DB::table('historial_estado')->whereIn('id_postulacion', $idsPostulaciones)->delete();
                }
                DB::table('postulacion')->where('id_candidato', $idCandidato)->delete();
                DB::table('oferta_guardada')->where('id_candidato', $idCandidato)->delete();
                DB::table('experiencia')->where('id_candidato', $idCandidato)->delete();
                DB::table('titulo')->where('id_candidato', $idCandidato)->delete();
                DB::table('candidato_aptitud')->where('id_candidato', $idCandidato)->delete();
                DB::table('candidato_idioma')->where('id_candidato', $idCandidato)->delete();
                DB::table('curso')->where('id_candidato', $idCandidato)->delete();
                DB::table('candidato')->where('id_candidato', $idCandidato)->delete();
            }

            // 3) Datos del empleador (ofertas, sedes y todo lo que cuelga)
            $empleador = DB::table('empleador')->where('id_usuario', $idUsuario)->first();
            if ($empleador) {
                $idEmpleador = $empleador->id_empleador;
                $idsOfertas = DB::table('oferta')->where('id_empleador', $idEmpleador)->pluck('id_oferta');

                if ($idsOfertas->isNotEmpty()) {
                    $idsPostulaciones = DB::table('postulacion')->whereIn('id_oferta', $idsOfertas)->pluck('id_postulacion');

                    if ($idsPostulaciones->isNotEmpty()) {
                        DB::table('entrevista')->whereIn('id_postulacion', $idsPostulaciones)->delete();
                        DB::table('historial_estado')->whereIn('id_postulacion', $idsPostulaciones)->delete();
                    }
                    DB::table('postulacion')->whereIn('id_oferta', $idsOfertas)->delete();
                    DB::table('oferta_guardada')->whereIn('id_oferta', $idsOfertas)->delete();
                    DB::table('requisito_oferta')->whereIn('id_oferta', $idsOfertas)->delete();
                    DB::table('beneficio_oferta')->whereIn('id_oferta', $idsOfertas)->delete();

                    // Los reportes de estas ofertas quedan sin vinculación
                    DB::table('reporte')->whereIn('id_oferta', $idsOfertas)->update(['id_oferta' => null]);

                    DB::table('oferta')->whereIn('id_oferta', $idsOfertas)->delete();
                }

                $idsSedes = DB::table('sede')->where('id_empleador', $idEmpleador)->pluck('id_ubicacion')->filter();
                DB::table('sede')->where('id_empleador', $idEmpleador)->delete();

                // Ubicaciones que ya no usa ninguna sede ni oferta
                if ($idsSedes->isNotEmpty()) {
                    DB::table('ubicacion')
                        ->whereIn('id_ubicacion', $idsSedes)
                        ->whereNotIn('id_ubicacion', function ($q) {
                            $q->select('id_ubicacion')->from('oferta')->whereNotNull('id_ubicacion');
                        })
                        ->whereNotIn('id_ubicacion', function ($q) {
                            $q->select('id_ubicacion')->from('sede')->whereNotNull('id_ubicacion');
                        })
                        ->delete();
                }

                DB::table('empleador')->where('id_empleador', $idEmpleador)->delete();
            }

            // 4) El usuario al final
            $usuario->delete();
        });

        return response()->json([
            'ok' => true,
            'message' => 'Usuario eliminado junto con sus datos.',
        ]);
    }

    /**
     * Respuesta estándar de cambio de estado.
     */
    private function ok(string $mensaje, string $estado): JsonResponse
    {
        $labels = ['activo' => 'Activo', 'pendiente' => 'Pendiente', 'suspendido' => 'Suspendido'];
        $icons = ['activo' => 'check-circle-fill', 'pendiente' => 'hourglass-split', 'suspendido' => 'x-circle-fill'];

        return response()->json([
            'ok' => true,
            'message' => $mensaje,
            'nuevoEstado' => $estado,
            'icon' => $icons[$estado],
            'label' => $labels[$estado],
        ]);
    }
}
