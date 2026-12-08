<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Oferta;
use App\Models\OfertaGuardada;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SavedOfferController extends Controller
{

    public function index(): View
    {
        $candidato = auth()->user()?->candidato;

        $savedOffers = [];
        if ($candidato) {
            $guardadas = OfertaGuardada::query()
                ->where('id_candidato', $candidato->id_candidato)
                ->orderByDesc('fecha_guardado')
                ->with(['oferta.empleador', 'oferta.ubicacion', 'oferta.modalidad', 'oferta.tipoContrato'])
                ->get();

            foreach ($guardadas as $guardada) {
                $oferta = $guardada->oferta;
                if (! $oferta) {
                    continue;
                }

                $savedOffers[] = [
                    'id' => $guardada->id_oferta_guardada,
                    'offerId' => $oferta->id_oferta,
                    'title' => $oferta->titulo,
                    'company' => $oferta->empleador->nombre_empresa ?? '—',
                    'companyInitials' => static::initials($oferta->empleador->nombre_empresa ?? ''),
                    'companyLogo' => $oferta->empleador->logo && Storage::disk('public')->exists($oferta->empleador->logo)
                        ? asset('storage/' . $oferta->empleador->logo)
                        : null,
                    'location' => static::locationLabel($oferta),
                    'modality' => $oferta->modalidad?->nombre ?? '—',
                    'contractType' => $oferta->tipoContrato?->nombre ?? '—',
                    'shortDescription' => Str::limit(strip_tags($oferta->descripcion), 140),
                    'salary' => static::salaryLabel($oferta),
                    'salaryMin' => $oferta->remuneracion_min ?: $oferta->remuneracion_max ?: 0,
                    'savedAtTs' => $guardada->fecha_guardado ? Carbon::parse($guardada->fecha_guardado)->getTimestamp() : 0,
                    'savedAt' => 'Guardada ' . Carbon::parse($guardada->fecha_guardado)
                        ->locale('es')->diffForHumans(),
                    'coords' => [
                        (float) $oferta->ubicacion->latitud,
                        (float) $oferta->ubicacion->longitud,
                    ],
                ];
            }
        }

        $postulatedIds = [];
        if ($candidato) {
            $postulatedIds = \App\Models\Postulacion::query()
                ->where('id_candidato', $candidato->id_candidato)
                ->where('id_estado_post', '!=', 5)
                ->pluck('id_oferta')
                ->all();
        }

        return view('candidato.saved', compact('savedOffers', 'postulatedIds'));
    }

    public function store(Request $request, int $idOferta): JsonResponse
    {
        $candidato = auth()->user()?->candidato;

        if (! $candidato) {
            return response()->json([
                'saved' => false,
                'message' => 'Solo los candidatos pueden guardar ofertas.',
            ], 403);
        }

        $oferta = Oferta::query()->find($idOferta);
        if (! $oferta) {
            return response()->json([
                'saved' => false,
                'message' => 'La oferta no existe.',
            ], 404);
        }

        $guardada = OfertaGuardada::query()->firstOrCreate([
            'id_candidato' => $candidato->id_candidato,
            'id_oferta' => $oferta->id_oferta,
        ], [

            'fecha_guardado' => now(),
        ]);
        $this->auditar('guardar_oferta', 'oferta_guardada', (int) $guardada->id_oferta_guardada, null, [
            'id_oferta' => (int) $oferta->id_oferta,
            'titulo_oferta' => $oferta->titulo,
        ]);

        return response()->json([
            'saved' => true,
            'message' => 'Oferta guardada correctamente.',
        ]);
    }

    public function destroy(Request $request, int $idOferta): JsonResponse|RedirectResponse
    {
        $candidato = auth()->user()?->candidato;

        if ($candidato) {
            $guardadas = OfertaGuardada::query()
                ->where('id_candidato', $candidato->id_candidato)
                ->where('id_oferta', $idOferta)
                ->get();

            foreach ($guardadas as $guardada) {
                $this->auditar('quitar_oferta_guardada', 'oferta_guardada', (int) $guardada->id_oferta_guardada, [
                    'id_oferta' => (int) $idOferta,
                ], null);
            }

            OfertaGuardada::query()
                ->where('id_candidato', $candidato->id_candidato)
                ->where('id_oferta', $idOferta)
                ->delete();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => false,
                'message' => 'Oferta quitada de guardadas.',
            ]);
        }

        return redirect()->route('candidate.saved.index');
    }

    public static function initials(string $nombre): string
    {
        $palabras = preg_split('/\s+/', trim($nombre)) ?: [];
        $iniciales = '';
        foreach ($palabras as $palabra) {
            if ($palabra === '') continue;
            if (mb_strtolower($palabra) === 'de' || mb_strtolower($palabra) === 'y') continue;
            $iniciales .= mb_strtoupper(mb_substr($palabra, 0, 1));
            if (mb_strlen($iniciales) >= 2) break;
        }

        return $iniciales !== '' ? $iniciales : Str::substr($nombre, 0, 1);
    }

    public static function locationLabel($oferta): string
    {
        $ubicacion = $oferta->ubicacion;

        return $ubicacion?->ciudad ?? '—';
    }

    public static function salaryLabel($oferta): string
    {
        if (! $oferta->mostrar_remuneracion || (! $oferta->remuneracion_min && ! $oferta->remuneracion_max)) {
            return 'A convenir';
        }

        $fmt = static fn ($v) => rtrim(rtrim(number_format($v / 1000000, 1, '.', ''), '0'), '.');

        if ($oferta->remuneracion_min && $oferta->remuneracion_max && $oferta->remuneracion_min != $oferta->remuneracion_max) {
            return 'Gs. ' . $fmt($oferta->remuneracion_min) . ' - ' . $fmt($oferta->remuneracion_max) . 'M';
        }

        $solo = $oferta->remuneracion_min ?: $oferta->remuneracion_max;

        return 'Gs. ' . number_format($solo, 0, '', '.');
    }
}
