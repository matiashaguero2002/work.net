<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureRole
{

    private const PANEL_BY_ROLE = [
        'candidato' => 'candidate.dashboard',
        'empleador' => 'employer.dashboard',
        'admin'     => 'admin.dashboard',
    ];

    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (! Auth::check()) {

            $destino = in_array('admin', $roles, true) ? 'admin.login' : 'login';

            return redirect()->route($destino);
        }

        if ($roles !== [] && ! in_array(Auth::user()->rol, $roles, true)) {
            $propio = self::PANEL_BY_ROLE[Auth::user()->rol] ?? 'login';

            return redirect()
                ->route($propio)
                ->with('error', 'No tenés acceso a esa sección.');
        }

        return $next($request);
    }
}
