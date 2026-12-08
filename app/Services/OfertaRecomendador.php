<?php

namespace App\Services;

use App\Models\Candidato;
use App\Models\Oferta;
use Carbon\Carbon;

class OfertaRecomendador
{

    private const MAX_HABILIDADES = 40;
    private const MAX_KEYWORDS = 25;
    private const MAX_EXPERIENCIA = 15;
    private const MAX_FORMACION = 10;
    private const MAX_IDIOMAS = 5;
    private const PUNTOS_FRESCURA = 5;

    private const SINONIMOS = [
        'js' => 'javascript', 'javascript' => 'javascript', 'typescript' => 'javascript',
        'ts' => 'javascript', 'react' => 'react', 'vue' => 'vue', 'angular' => 'angular',
        'php' => 'php', 'laravel' => 'php', 'codeigniter' => 'php', 'wordpress' => 'php',
        'sql' => 'sql', 'bd' => 'sql', 'db' => 'sql', 'mysql' => 'sql', 'postgres' => 'sql',
        'postgresql' => 'sql', 'sqlite' => 'sql', 'oracle' => 'sql', 'supabase' => 'sql',
        'excel' => 'office', 'word' => 'office', 'powerpoint' => 'office',
        'python' => 'python', 'django' => 'python', 'flask' => 'python',
        'java' => 'java', 'kotlin' => 'java', 'spring' => 'java',
        'figma' => 'diseno', 'adobe' => 'diseno', 'photoshop' => 'diseno',
        'illustrator' => 'diseno', 'ux' => 'diseno', 'ui' => 'diseno',
        'ingles' => 'ingles', 'english' => 'ingles', 'portugues' => 'portugues',
        'guarani' => 'guarani', 'espanol' => 'espanol', 'castellano' => 'espanol',
        'frances' => 'frances', 'aleman' => 'aleman', 'italiano' => 'italiano',
        'ventas' => 'ventas', 'vendedor' => 'ventas', 'marketing' => 'marketing',
        'administrador' => 'admin', 'contabilidad' => 'admin', 'contador' => 'admin',
        'rh' => 'rh', 'inglés' => 'ingles',
    ];

    private const STOPWORDS = [
        'de', 'la', 'el', 'en', 'para', 'con', 'los', 'las', 'por', 'una', 'del', 'se', 'y',
        'o', 'a', 'al', 'es', 'un', 'su', 'que', 'como', 'mas', 'the', 'and', 'of', 'to',
        'buscamos', 'buscan', 'busqueda', 'responsable', 'encargado', 'alta', 'nuestra',
        'empleo', 'vacante', 'empresa', 'cliente', 'clientes', 'anos', 'año', 'te', 'vos',
        'favor', 'pos', 'experiencia', 'perfil', 'necesario', 'deseado', 'jornada',
    ];

    public static function senales(Candidato $candidato): ?array
    {
        $senales = [
            'skills' => [],
            'tokensPerfil' => [],
            'tokensExp' => [],
            'tokensForm' => [],
            'idiomas' => [],
        ];

        foreach ($candidato->aptitudes()->get() as $aptitud) {
            $token = static::canonico($aptitud->nombre);
            if ($token === '' || isset($senales['skills'][$token])) continue;
            $peso = match ((string) $aptitud->pivot->nivel ?? '') {
                'Avanzado' => 1.4,
                'Intermedio' => 1.2,
                default => 1.0,
            };
            $senales['skills'][$token] = ['label' => $aptitud->nombre, 'peso' => $peso];
        }

        if ($candidato->perfil) {
            $senales['tokensPerfil'] = static::tokens($candidato->perfil);
        }

        foreach ($candidato->experiencias()->get() as $exp) {
            foreach (static::tokens(($exp->puesto ?? '') . ' ' . ($exp->tareas ?? '')) as $tk) {
                $senales['tokensExp'][$tk] = true;
            }
        }

        foreach ($candidato->titulos()->get() as $tit) {
            foreach (static::tokens(($tit->nombre ?? '') . ' ' . ($tit->tipo ?? '')) as $tk) {
                $senales['tokensForm'][$tk] = true;
            }
        }

        foreach ($candidato->idiomas()->get() as $idioma) {
            $token = static::canonico($idioma->nombre);
            if ($token === '' || isset($senales['idiomas'][$token])) continue;
            $senales['idiomas'][$token] = $idioma->nombre;
        }

        $vacio = empty($senales['skills'])
            && empty($senales['tokensPerfil'])
            && empty($senales['tokensExp'])
            && empty($senales['tokensForm'])
            && empty($senales['idiomas']);

        return $vacio ? null : $senales;
    }

    public static function scoreOferta(array $senales, Oferta $oferta): array
    {
        $texto = collect([$oferta->titulo, $oferta->descripcion, $oferta->requisitos, $oferta->beneficios])
            ->filter()
            ->implode(' ');
        $tokens = static::tokens($texto);

        $tokensSet = array_flip($tokens);
        $razones = [];
        $score = 0.0;
        $frescura = 0;

        $matched = [];
        foreach ($senales['skills'] as $token => $info) {
            if (isset($tokensSet[$token])) {
                $score += 12 * $info['peso'];
                $matched[] = $info['label'];
            }
        }
        $score = min($score, self::MAX_HABILIDADES);
        if ($matched) {
            $razones[] = 'Coincide con tus habilidades: ' . implode(', ', array_slice($matched, 0, 4));
        }

        $matchedPerfil = [];
        foreach ($senales['tokensPerfil'] as $tk) {
            if (isset($tokensSet[$tk])) {
                $matchedPerfil[] = $tk;
            }
        }
        $score += min(count($matchedPerfil) * 4, self::MAX_KEYWORDS);
        if ($matchedPerfil) {
            $razones[] = 'Menciona cosas que contás en tu "Sobre mí": ' . implode(', ', array_slice($matchedPerfil, 0, 4));
        }

        $matchedExp = [];
        foreach ($senales['tokensExp'] as $tk => $unused) {
            if (isset($tokensSet[$tk])) $matchedExp[] = $tk;
        }
        $score += min(count($matchedExp) * 6, self::MAX_EXPERIENCIA);
        if ($matchedExp) {
            $razones[] = 'Se relaciona con tu experiencia: ' . implode(', ', array_slice($matchedExp, 0, 3));
        }

        $matchedForm = [];
        foreach ($senales['tokensForm'] as $tk => $unused) {
            if (isset($tokensSet[$tk])) $matchedForm[] = $tk;
        }
        $score += min(count($matchedForm) * 5, self::MAX_FORMACION);
        if ($matchedForm) {
            $razones[] = 'Relacionado con tu formación: ' . implode(', ', array_slice($matchedForm, 0, 3));
        }

        $matchedIdiomas = [];
        foreach ($senales['idiomas'] as $token => $label) {
            if (isset($tokensSet[$token])) $matchedIdiomas[] = $label;
        }
        $score += min(count($matchedIdiomas) * 2.5, self::MAX_IDIOMAS);
        if ($matchedIdiomas) {
            $razones[] = 'Pide ' . implode(' / ', $matchedIdiomas) . ' (lo tenés cargado)';
        }

        if ($oferta->fecha_publicacion && Carbon::parse($oferta->fecha_publicacion) >= now()->subDays(7)) {
            $frescura = self::PUNTOS_FRESCURA;
        }
        $score += $frescura;

        $score = (int) min(100, max(0, round($score)));

        return [
            'score' => $score,
            'razones' => array_slice($razones, 0, 3),
        ];
    }

    public static function tokens(string $texto): array
    {
        $texto = mb_strtolower($texto ?? '');
        $texto = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $texto);
        $texto = strtr($texto, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ü' => 'u', 'ñ' => 'n',
        ]);

        $out = [];
        foreach (preg_split('/\s+/', $texto ?: '') as $palabra) {
            if (strlen($palabra) < 3 || ctype_digit($palabra)) continue;
            if (in_array($palabra, self::STOPWORDS, true)) continue;

            if (strlen($palabra) > 3 && str_ends_with($palabra, 's')) {
                $palabra = substr($palabra, 0, -1);
            }

            $canon = self::SINONIMOS[$palabra] ?? $palabra;
            if ($canon === '') continue;
            $out[$canon] = true;
        }

        return array_keys($out);
    }

    private static function canonico(string $texto): string
    {
        $tk = static::tokens($texto);
        return reset($tk) ?: '';
    }
}
