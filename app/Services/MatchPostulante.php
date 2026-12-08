<?php

namespace App\Services;

use App\Models\Candidato;
use App\Models\Oferta;

class MatchPostulante
{

    public static function puntaje(?Candidato $candidato, ?Oferta $oferta): int
    {
        if (! $candidato || ! $oferta) {
            return 0;
        }

        $senales = OfertaRecomendador::senales($candidato);
        if ($senales === null) {
            return 0;
        }

        return OfertaRecomendador::scoreOferta($senales, $oferta)['score'];
    }
}
