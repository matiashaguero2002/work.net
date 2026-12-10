<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ManualController extends Controller
{

    public function index(): View
    {
        $roles = ['candidato', 'empleador', 'admin'];

        $rol = auth()->check() ? auth()->user()->rol : 'candidato';

        if (! in_array($rol, $roles, true)) {
            $rol = 'candidato';
        }

        return view('manual.index', [
            'defaultRole' => $rol,
        ]);
    }
}
