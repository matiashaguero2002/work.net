<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManualController extends Controller
{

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
