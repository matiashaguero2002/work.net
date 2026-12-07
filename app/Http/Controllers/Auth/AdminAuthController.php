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

/**
 * Acceso exclusivo para el rol "admin".
 *
 * La ruta no está enlazada desde la interfaz pública: solo se llega
 * escribiendo /admin/login. Incluye:
 *  - Rate limiting por IP (5 intentos fallidos por minuto).
 *  - Auditoría de cada intento (correo, IP, resultado y motivo).
 *  - Autenticación restringida al rol admin y cuentas activas.
 *  - Regeneración de sesión para prevenir session fixation.
 */
class AdminAuthController extends Controller
{
    /** Máximo de intentos fallidos permitidos por IP y ventana. */
    private const MAX_ATTEMPTS = 5;

    /** Ventana de bloqueo en segundos (1 minuto). */
    private const DECAY_SECONDS = 60;

    /** Prefijo de la clave usada por RateLimiter. */
    private const RATE_KEY_PREFIX = 'admin-login:';

    /**
     * Muestra el formulario de acceso administrativo.
     * Es una vista sobria, sin enlaces de vuelta al sitio público.
     */
    public function showLogin(): View
    {
        return view('auth.admin-login');
    }

    /**
     * Procesa el intento de acceso.
     */
    public function login(Request $request): RedirectResponse
    {
        $ip = (string) ($request->ip() ?: 'desconocida');
        $email = trim((string) $request->input('email', ''));
        $claveLimite = self::RATE_KEY_PREFIX . $ip;

        // 1) Límite de intentos antes de validar: así también cuentan
        //    las peticiones mal formadas y no se puede saltar el límite.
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

        // 2) Validación básica del formulario.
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

        // 3) Autenticación restringida a administradores activos.
        //    Al incluir "rol" y "estado" en las credenciales, un usuario
        //    normal nunca llega a autenticarse en esta ruta.
        $credenciales = [
            'email'    => $email,
            'password' => (string) $request->input('password'),
            'rol'      => 'admin',
            'estado'   => 'activo',
        ];

        if (! Auth::attempt($credenciales, $request->boolean('remember'))) {
            RateLimiter::hit($claveLimite, self::DECAY_SECONDS);
            $this->registrarIntento($email, $ip, false, 'credenciales', $request);

            // Mensaje genérico: no revela si el correo existe, si la
            // contraseña es incorrecta o si la cuenta no es admin.
            return redirect()
                ->route('admin.login')
                ->withErrors(['email' => 'Credenciales incorrectas.'])
                ->withInput($request->only('email'));
        }

        // 4) Acceso correcto: sesión nueva y auditoría del éxito.
        $request->session()->regenerate();
        RateLimiter::clear($claveLimite);

        $request->user()->forceFill(['ultimo_acceso' => now()])->save();
        $this->registrarIntento($email, $ip, true, null, $request);

        return redirect()->route('admin.dashboard');
    }

    /**
     * Guarda un intento en la tabla de auditoría.
     * Un fallo de auditoría nunca debe tumbar el flujo de login.
     */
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
