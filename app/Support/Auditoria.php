<?php

namespace App\Support;

use App\Models\Auditoria as RegistroAuditoria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request as RequestFacade;

/**
 * Escribe el log de auditoría: quién hizo qué, sobre qué registro y cuándo.
 * Nunca interrumpe la acción principal si el registro falla.
 */
class Auditoria
{
    public static function registrar(
        string $accion,
        string $tablaAfectada,
        ?int $idRegistro = null,
        mixed $datosAnteriores = null,
        mixed $datosNuevos = null
    ): void {
        try {
            RegistroAuditoria::create([
                'id_usuario'       => Auth::id(),
                'accion'           => $accion,
                'tabla_afectada'   => $tablaAfectada,
                'id_registro'      => $idRegistro,
                'datos_anteriores' => static::codificar($datosAnteriores),
                'datos_nuevos'     => static::codificar($datosNuevos),
                'ip'               => RequestFacade::ip(),
                'user_agent'       => RequestFacade::userAgent(),
                'fecha'            => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private static function codificar(mixed $datos): ?string
    {
        if ($datos === null) {
            return null;
        }
        if (is_string($datos)) {
            return mb_substr($datos, 0, 4000);
        }

        return json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: null;
    }
}
