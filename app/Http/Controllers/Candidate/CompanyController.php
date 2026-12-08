<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Empleador;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CompanyController extends Controller
{

    public function show(int $idEmpleador): View
    {
        $empresa = Empleador::query()
            ->with(['ofertas.ubicacion', 'ofertas.modalidad', 'ofertas.tipoContrato'])
            ->find($idEmpleador);

        if (! $empresa) {
            abort(404);
        }

        $ofertas = $empresa->ofertas
            ->filter(fn ($oferta) => (int) $oferta->id_estado_oferta === 1)
            ->sortByDesc('fecha_publicacion')
            ->values();

        $ciudades = $empresa->ofertas
            ->map(fn ($oferta) => $oferta->ubicacion?->ciudad)
            ->filter()->unique()->values()->implode(', ');

        return view('candidato.company', [
            'empresa' => $empresa,
            'companyInitials' => SavedOfferController::initials($empresa->nombre_empresa ?? ''),
            'companyLogo' => $empresa->logo && Storage::disk('public')->exists($empresa->logo)
                ? asset('storage/' . $empresa->logo)
                : null,
            'ofertas' => $ofertas,
            'ciudades' => $ciudades ?: ($empresa->ubicacion ?: '—'),
        ]);
    }
}
