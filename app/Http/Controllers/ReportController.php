<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * RN-17 / RN-18: Guardar un reporte de oferta.
     *
     * - Recibe: id_oferta (a qué oferta se reporta), tipo
     *   (fraud/inappropriate/misleading/spam/other) y motivo texto.
     * - id_usuario se toma de la sesión; si el usuario no inició sesión
     *   queda NULL (reporte anónimo).
     * - El reporte nace en estado 'pendiente' y luego el admin lo resuelve.
     * - No permite que el mismo usuario reporte dos veces la misma oferta.
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'oferta_id' => 'required|integer|exists:oferta,id_oferta',
            'tipo' => 'required|string|in:fraud,inappropriate,misleading,spam,other',
            'motivo' => 'required|string|min:10|max:2000',
        ], [
            'oferta_id.required' => 'La oferta es obligatoria.',
            'oferta_id.exists' => 'La oferta no existe.',
            'tipo.required' => 'El tipo de reporte es obligatorio.',
            'tipo.in' => 'El tipo de reporte no es válido.',
            'motivo.required' => 'El motivo es obligatorio.',
            'motivo.min' => 'El motivo debe tener al menos :min caracteres.',
            'motivo.max' => 'El motivo no puede superar :max caracteres.',
        ]);

        $idOferta = (int) $request->oferta_id;
        $idUsuario = Auth::check() ? Auth::id() : null;

        // Evitar reportes duplicados: mismo usuario reportando la misma oferta.
        if ($idUsuario !== null) {
            $yaReporto = Reporte::where('id_usuario', $idUsuario)
                ->where('id_oferta', $idOferta)
                ->exists();

            if ($yaReporto) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Ya reportaste esta oferta. Nuestro equipo la está revisando.',
                ], 422);
            }
        }

        $reporte = Reporte::create([
            'id_usuario' => $idUsuario,
            'id_oferta' => $idOferta,
            'tipo' => $request->tipo,
            'motivo' => trim($request->motivo),
            'estado' => 'pendiente',
            'fecha_creacion' => now(),
        ]);

        $this->auditar('crear_reporte', 'reporte', (int) $reporte->id_reporte, null, [
            'id_oferta' => $idOferta,
            'tipo' => $request->tipo,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Tu reporte fue enviado correctamente. Muchas gracias por ayudarnos a mejorar la plataforma.',
            'reporte_id' => $reporte->id_reporte,
        ], 201);
    }
}