<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Límite de la ciudad de Encarnación.
 *
 * Centraliza la validación de coordenadas para que tanto la búsqueda en
 * el mapa como la publicación de ofertas queden estrictamente dentro del
 * contorno municipal definido en config/encarnacion.php.
 */
class Encarnacion
{
    /** Contornos municipales: lista de anillos de pares [latitud, longitud]. */
    public static function boundary(): array
    {
        return config('encarnacion.boundary', []);
    }

    /** Centro por defecto del mapa. */
    public static function center(): array
    {
        return config('encarnacion.center', ['lat' => -27.3306, 'lng' => -55.8667]);
    }

    /**
     * Indica si un par de coordenadas cae dentro del límite municipal.
     * Algoritmo de ray-casting (punto en polígono).
     */
    public static function contains(float|int|string|null $lat, float|int|string|null $lng): bool
    {
        $lat = (float) $lat;
        $lng = (float) $lng;
        $rings = static::boundary();

        if (empty($rings)) {
            return true;
        }

        $inside = false;

        foreach ($rings as $ring) {
            $total = count($ring);
            if ($total < 3) {
                continue;
            }

            for ($i = 0, $j = $total - 1; $i < $total; $j = $i++) {
                [$latI, $lngI] = $ring[$i];
                [$latJ, $lngJ] = $ring[$j];

                if ((($latI > $lat) !== ($latJ > $lat))
                    && ($lng < (($lngJ - $lngI) * ($lat - $latI)) / ($latJ - $latI) + $lngI)) {
                    $inside = ! $inside;
                }
            }
        }

        return $inside;
    }

    /** Indica si el texto de ciudad corresponde a Encarnación. */
    public static function isCityName(?string $city): bool
    {
        $normalized = preg_replace('/[^a-z]+/', ' ', Str::ascii(mb_strtolower(trim((string) $city)))) ?? '';

        return str_contains($normalized, 'encarnacion');
    }
}
