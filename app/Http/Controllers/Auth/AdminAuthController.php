<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\IntentoLoginAdmin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AdminAuthController extends Controller
{

    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    private const RATE_KEY_PREFIX = 'admin-login:';

    public function showLogin(): View
    {
        return view('auth.admin-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $ip = (string) ($request->ip() ?: 'desconocida');
        $email = trim((string) $request->input('email', ''));
        $claveLimite = self::RATE_KEY_PREFIX . $ip;

        if (RateLimiter::tooManyAttempts($claveLimite, self::MAX_ATTEMPTS)) {
            $this->registrarIntento($email, $ip, false, 'rate_limit', $request);
            $segundos = RateLimiter::availableIn($claveLimite);

            return redirect()
                ->route('admin.login')
                ->withErrors([
                    'email' => "Demasiados intentos fallidos. Esperá {$segundos} segundos antes de volver a intentar.",
                ])
                ->withInput($request->only('email'));
        }

        $validator = Validator::make($request->all(), [
            'email'    => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Ingresá tu correo electrónico.',
            'email.email'       => 'Ingresá un correo electrónico válido.',
            'password.required' => 'Ingresá tu contraseña.',
        ]);

        if ($validator->fails()) {
            RateLimiter::hit($claveLimite, self::DECAY_SECONDS);
            $this->registrarIntento($email, $ip, false, 'validacion', $request);

            return redirect()
                ->route('admin.login')
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $credenciales = [
            'email'    => $email,
            'password' => (string) $request->input('password'),
            'rol'      => 'admin',
            'estado'   => 'activo',
        ];

        if (! Auth::attempt($credenciales, $request->boolean('remember'))) {
            RateLimiter::hit($claveLimite, self::DECAY_SECONDS);
            $this->registrarIntento($email, $ip, false, 'credenciales', $request);

            return redirect()
                ->route('admin.login')
                ->withErrors(['email' => 'Credenciales incorrectas.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();
        RateLimiter::clear($claveLimite);

        $request->user()->forceFill(['ultimo_acceso' => now()])->save();
        $this->registrarIntento($email, $ip, true, null, $request);

        return redirect()->route('admin.dashboard');
    }

    private function registrarIntento(
        string $email,
        string $ip,
        bool $exitoso,
        ?string $motivo,
        Request $request
    ): void {
        try {
            $userAgent = $request->userAgent();

            IntentoLoginAdmin::create([
                'email'      => $email !== '' ? mb_substr($email, 0, 150) : null,
                'ip'         => $ip !== '' ? $ip : null,
                'exitoso'    => $exitoso,
                'motivo'     => $motivo,
                'user_agent' => $userAgent ? mb_substr($userAgent, 0, 500) : null,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('No se pudo registrar el intento de login admin: ' . $e->getMessage());
        }
    }
}
