<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\EstadoPostulacion;
use App\Models\HistorialEstado;
use App\Models\Notificacion;
use App\Models\Oferta;
use App\Models\Postulacion;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ApplicationController extends Controller
{

    public function index(): View
    {
        $postulaciones = $this->postulacionesDelCandidato()->get();

        $applications = [];
        $stats = ['total' => 0, 'registered' => 0, 'in_review' => 0, 'interview' => 0, 'rejected' => 0, 'withdrawn' => 0];

        foreach ($postulaciones as $postulacion) {
            $app = $this->buildApplication($postulacion);

            $applications[] = $app;
            $stats['total']++;

            $statsKey = $app['status'] === 'review' ? 'in_review' : $app['status'];
            $stats[$statsKey] = ($stats[$statsKey] ?? 0) + 1;
        }

        return view('candidato.applications', compact('applications', 'stats'));
    }

    public function store(Request $request, int $idOferta): JsonResponse|RedirectResponse
    {
        $candidato = auth()->user()?->candidato;

        if (! $candidato) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Solo los candidatos pueden postularse.'], 403);
            }

            return back()->withErrors(['postulacion' => 'Solo los candidatos pueden postularse.']);
        }

        $oferta = Oferta::query()->find($idOferta);
        if (! $oferta) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'La oferta no existe.'], 404);
            }

            return back()->withErrors(['postulacion' => 'La oferta no existe.']);
        }

        $existente = Postulacion::query()
            ->where('id_candidato', $candidato->id_candidato)
            ->where('id_oferta', $oferta->id_oferta)
            ->first();

        if ($existente && $existente->id_estado_post != 5) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => true, 'already' => true, 'message' => 'Ya estás postulado a esta oferta.']);
            }

            return back();
        }

        $estado = EstadoPostulacion::query()->where('id_estado_post', 1)->first();

        $postulacion = Postulacion::query()->create([
            'id_candidato' => $candidato->id_candidato,
            'id_oferta' => $oferta->id_oferta,

            'fecha_postulacion' => now(),
            'id_estado_post' => $estado?->id_estado_post ?? 1,
        ]);

        $this->registrarHistorial($postulacion, 1, 'Postulación enviada por el candidato.');
        $this->auditar('postularse', 'postulacion', (int) $postulacion->id_postulacion, null, [
            'id_oferta' => (int) $oferta->id_oferta,
            'titulo_oferta' => $oferta->titulo,
        ]);

        $empresa = $oferta->empleador->nombre_empresa ?? 'la empresa';
        Notificacion::query()->create([
            'id_usuario' => auth()->id(),
            'id_tipo_notif' => 1,
            'titulo' => 'Postulación enviada',
            'mensaje' => 'Te postulaste exitosamente a ' . $oferta->titulo . ' en ' . $empresa . '.',
            'url_destino' => '/candidato/postulaciones',
            'tipo_referencia' => 'postulacion',
            'id_referencia' => $postulacion->id_postulacion,

            'fecha' => now(),
            'leida' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => '¡Postulación enviada correctamente!']);
        }

        return back()->with('success', '¡Postulación enviada correctamente!');
    }

    public function destroy(Request $request, int $idPostulacion): JsonResponse|RedirectResponse
    {
        $postulacion = $this->retirar($idPostulacion);

        if (! $postulacion) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'La postulación no existe.'], 404);
            }

            return back()->withErrors(['postulacion' => 'La postulación no existe.']);
        }

        return $this->respuestaRetiro($request, 'Postulación retirada correctamente.');
    }

    public function destroyByOffer(Request $request, int $idOferta): JsonResponse|RedirectResponse
    {
        $candidato = auth()->user()?->candidato;

        $postulacion = $candidato
            ? Postulacion::query()
                ->where('id_candidato', $candidato->id_candidato)
                ->where('id_oferta', $idOferta)
                ->first()
            : null;

        if (! $postulacion || !$this->retirar($postulacion->id_postulacion)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'No tenés una postulación activa en esta oferta.'], 404);
            }

            return back()->withErrors(['postulacion' => 'No tenés una postulación activa en esta oferta.']);
        }

        return $this->respuestaRetiro($request, 'Postulación retirada correctamente.');
    }

    private function postulacionesDelCandidato()
    {
        $candidato = auth()->user()?->candidato;

        return Postulacion::query()
            ->where('id_candidato', $candidato?->id_candidato ?? 0)
            ->where('id_estado_post', '!=', 5)
            ->with(['oferta.empleador', 'oferta.ubicacion', 'oferta.modalidad', 'oferta.tipoContrato', 'entrevistas']);
    }

    private function retirar(int $idPostulacion): ?Postulacion
    {
        $candidato = auth()->user()?->candidato;

        $postulacion = Postulacion::query()
            ->where('id_postulacion', $idPostulacion)
            ->where('id_candidato', $candidato?->id_candidato ?? 0)
            ->first();

        if (! $postulacion) {
            return null;
        }

        $estadoAnterior = (int) $postulacion->id_estado_post;
        $postulacion->id_estado_post = 5;
        $postulacion->save();

        $this->registrarHistorial($postulacion, 5, 'Postulación retirada por el candidato.');
        $this->auditar('retirar_postulacion', 'postulacion', (int) $postulacion->id_postulacion, [
            'estado' => $estadoAnterior,
        ], [
            'estado' => 5,
        ]);

        $oferta = $postulacion->oferta;
        Notificacion::query()->create([
            'id_usuario' => auth()->id(),
            'id_tipo_notif' => 1,
            'titulo' => 'Postulación retirada',
            'mensaje' => 'Retiraste tu postulación a ' . ($oferta->titulo ?? 'la oferta') . ' en ' . ($oferta->empleador->nombre_empresa ?? 'la empresa') . '.',
            'url_destino' => '/candidato/postulaciones',
            'tipo_referencia' => 'postulacion',
            'id_referencia' => $postulacion->id_postulacion,
            'fecha' => now(),
            'leida' => false,
        ]);

        return $postulacion;
    }

    private function respuestaRetiro(Request $request, string $mensaje): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $mensaje]);
        }

        return redirect()->route('candidate.applications.index')->with('success', $mensaje);
    }

    private function registrarHistorial(Postulacion $postulacion, int $idEstado, string $comentario): void
    {
        HistorialEstado::query()->create([
            'id_postulacion' => $postulacion->id_postulacion,
            'id_estado_post' => $idEstado,

            'fecha_cambio' => now(),
            'comentario' => $comentario,
            'id_usuario_cambio' => auth()->id(),
        ]);
    }

    private function buildApplication(Postulacion $postulacion): array
    {
        $oferta = $postulacion->oferta;
        $empresa = $oferta->empleador;

        $applied = Carbon::parse($postulacion->fecha_postulacion ?? now());

        $presentacion = match ((int) $postulacion->id_estado_post) {
            2 => ['status' => 'review', 'label' => 'En revisión', 'icon' => 'hourglass-split'],
            6, 3 => ['status' => 'interview', 'label' => 'Entrevista', 'icon' => 'calendar-event'],
            4 => ['status' => 'rejected', 'label' => 'Rechazada', 'icon' => 'x-circle-fill'],
            5 => ['status' => 'withdrawn', 'label' => 'Retirada', 'icon' => 'box-arrow-right'],
            default => ['status' => 'registered', 'label' => 'Registrada', 'icon' => 'send'],
        };

        $estado = (int) $postulacion->id_estado_post;
        $empresaNombre = $empresa?->nombre_empresa ?? '—';

        $companyLogo = null;
        if ($empresa?->logo && Storage::disk('public')->exists($empresa->logo)) {
            $companyLogo = asset('storage/' . $empresa->logo);
        }

        $notas = [
            1 => 'Tu postulación fue registrada correctamente. Pronto comenzará la revisión.',
            2 => $empresaNombre . ' está revisando tu postulación. Te notificaremos cuando haya novedades.',
            6 => $empresaNombre . ' te convocó a una entrevista. Revisá "Mis entrevistas" para más información.',
            3 => $empresaNombre . ' te convocó a una entrevista. Revisá "Mis entrevistas" para más información.',
            4 => 'Lamentablemente no fuiste seleccionado. ¡Seguí intentando con otras ofertas!',
            5 => 'Retiraste tu postulación de este proceso de selección.',
        ];

        $timeline = $this->buildTimeline($estado);

        $actions = [];

        if ($oferta?->ubicacion) {
            $actions[] = [
                'kind' => 'primary', 'tag' => 'a', 'icon' => 'map',
                'label' => 'Ver oferta',
                'href' => route('map.index', [
                    'lat' => $oferta->ubicacion->latitud,
                    'lng' => $oferta->ubicacion->longitud,
                    'zoom' => 17,
                    'offer' => $oferta->id_oferta,
                ]),
            ];
        }

        if ($postulacion->entrevistas->isNotEmpty()) {
            $actions[] = ['kind' => 'secondary', 'tag' => 'a', 'icon' => 'calendar-event', 'label' => 'Ver entrevista', 'href' => 'interviews'];
        }

        if ($empresa) {
            $actions[] = ['kind' => 'secondary', 'tag' => 'a', 'icon' => 'building', 'label' => 'Ver empresa', 'href' => 'company:' . $empresa->id_empleador];
        }

        if (in_array($estado, [1, 2, 3, 6], true)) {
            $actions[] = ['kind' => 'danger', 'tag' => 'button', 'icon' => 'x-circle', 'label' => 'Retirar', 'href' => null];
        }

        return [
            'id' => $postulacion->id_postulacion,
            'offerId' => $oferta?->id_oferta,
            'title' => $oferta->titulo ?? 'Oferta eliminada',
            'company' => $empresaNombre,
            'companyInitials' => SavedOfferController::initials($empresaNombre),
            'companyLogo' => $companyLogo,
            'location' => SavedOfferController::locationLabel($oferta),
            'appliedAt' => 'Postulada ' . $applied->locale('es')->diffForHumans(),
            'status' => $presentacion['status'],
            'statusLabel' => $presentacion['label'],
            'statusIcon' => $presentacion['icon'],
            'statusNote' => $notas[$estado],
            'timeline' => $timeline,
            'actions' => $actions,
        ];
    }

    private function buildTimeline(int $estado): array
    {
        $chequear = fn (string $label) => ['label' => $label, 'state' => 'done', 'icon' => 'check'];
        $pendiente = fn (string $label, string $icon = 'circle') => ['label' => $label, 'state' => '', 'icon' => $icon];

        return match ($estado) {
            4 => [
                $chequear('Registrada'),
                $chequear('En revisión'),
                ['label' => 'Rechazada', 'state' => 'rejected', 'icon' => 'x'],
            ],
            5 => [
                $chequear('Registrada'),
                ['label' => 'Retirada', 'state' => 'rejected', 'icon' => 'x'],
            ],
            6, 3 => [
                $chequear('Registrada'),
                $chequear('En revisión'),
                ['label' => 'Entrevista', 'state' => 'current', 'icon' => 'calendar-event'],
            ],
            2 => [
                $chequear('Registrada'),
                ['label' => 'En revisión', 'state' => 'current', 'icon' => 'hourglass-split'],
                $pendiente('Resultado'),
            ],
            default => [
                ['label' => 'Registrada', 'state' => 'current', 'icon' => 'send'],
                $pendiente('En revisión'),
                $pendiente('Resultado'),
            ],
        };
    }
}
