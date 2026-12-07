<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ManualController extends Controller
{
    /**
     * Centro de ayuda / manual de uso.
     *
     * El rol inicial es el del usuario autenticado; si la cuenta es de
     * empresa o administración, el manual abre directamente en esa pestaña.
     * También se puede forzar con ?rol=candidato|empleador|admin.
     */
    public function index(Request $request): View
    {
        $roles = ['candidato', 'empleador', 'admin'];

        $solicitado = $request->query('rol');
        $defaultRole = in_array($solicitado, $roles, true)
            ? $solicitado
            : (auth()->check() ? auth()->user()->rol : 'candidato');

        if (! in_array($defaultRole, $roles, true)) {
            $defaultRole = 'candidato';
        }

        return view('manual.index', [
            'defaultRole' => $defaultRole,
        ]);
    }
}
