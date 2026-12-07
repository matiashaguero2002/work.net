<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Registra un movimiento en la tabla de auditoría.
     * Disponible en todos los controladores.
     */
    protected function auditar(
        string $accion,
        string $tablaAfectada,
        ?int $idRegistro = null,
        mixed $datosAnteriores = null,
        mixed $datosNuevos = null
    ): void {
        \App\Support\Auditoria::registrar(
            $accion,
            $tablaAfectada,
            $idRegistro,
            $datosAnteriores,
            $datosNuevos
        );
    }
}
