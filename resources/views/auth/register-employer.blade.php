@extends('layouts.guest')

@section('title', 'Registrar empresa')

@section('content')
<div id="view-register-employer" class="wn-view active">
    <div class="wn-auth-layout">
        <div class="wn-auth-left">
            <h1>
                Sumá tu<br>
                <span class="accent">empresa.</span>
            </h1>
            <p>
                Publicá ofertas, recibí postulaciones y gestioná
                todo el proceso de selección desde un solo lugar.
            </p>
            <div class="wn-auth-features">
                <div class="wn-auth-feature">
                    <i class="bi bi-building-check"></i>
                    <span>Perfil público de tu empresa</span>
                </div>
                <div class="wn-auth-feature">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>Estadísticas de tus ofertas</span>
                </div>
                <div class="wn-auth-feature">
                    <i class="bi bi-people-fill"></i>
                    <span>Base de candidatos disponibles</span>
                </div>
            </div>
        </div>

        <div class="wn-auth-right">
            <div class="wn-card">
                <a href="{{ route('auth.login.employer') }}" class="wn-back-btn" style="text-decoration: none;">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>

                <h2 class="wn-card-title">Registrar empresa</h2>
                <p class="wn-card-subtitle">Completá los datos de tu organización.</p>

                <form method="POST" action="{{ route('auth.register.employer.post') }}">
                    @csrf

                    @error('nombre_empresa')
                        <div class="alert alert-danger py-2 px-3" role="alert">{{ $message }}</div>
                    @enderror

                    @error('ruc')
                        <div class="alert alert-danger py-2 px-3" role="alert">{{ $message }}</div>
                    @enderror

                    @error('email')
                        <div class="alert alert-danger py-2 px-3" role="alert">{{ $message }}</div>
                    @enderror

                    @error('password')
                        <div class="alert alert-danger py-2 px-3" role="alert">{{ $message }}</div>
                    @enderror

                    @error('acepto_terminos')
                        <div class="alert alert-danger py-2 px-3" role="alert">{{ $message }}</div>
                    @enderror

                    <div class="wn-form-group">
                        <label class="wn-label">Nombre de la empresa <span class="required">*</span></label>
                        <div class="wn-input-icon">
                            <i class="bi bi-building"></i>
                            <input type="text" name="nombre_empresa" value="{{ old('nombre_empresa') }}" class="wn-input" placeholder="Tech Solutions S.A." autocomplete="organization" required>
                        </div>
                    </div>

                    <div class="wn-form-group">
                        <label class="wn-label">RUC <span class="required">*</span></label>
                        <div class="wn-input-icon">
                            <i class="bi bi-card-text"></i>
                            <input type="text" name="ruc" value="{{ old('ruc') }}" class="wn-input" placeholder="80012345-6" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="wn-form-group">
                        <label class="wn-label">Correo corporativo <span class="required">*</span></label>
                        <div class="wn-input-icon">
                            <i class="bi bi-envelope"></i>
                            <input type="email" name="email" value="{{ old('email') }}" class="wn-input" placeholder="contacto@empresa.com" autocomplete="email" required>
                        </div>
                    </div>

                    <div class="wn-form-row">
                        <div class="wn-form-group">
                            <label class="wn-label">Contraseña <span class="required">*</span></label>
                            <div class="wn-input-icon">
                                <i class="bi bi-lock"></i>
                                <input type="password" name="password" class="wn-input" placeholder="••••••••" autocomplete="new-password" required>
                            </div>
                        </div>

                        <div class="wn-form-group">
                            <label class="wn-label">Confirmar <span class="required">*</span></label>
                            <div class="wn-input-icon">
                                <i class="bi bi-lock-fill"></i>
                                <input type="password" name="password_confirmation" class="wn-input" placeholder="••••••••" autocomplete="new-password" required>
                            </div>
                        </div>
                    </div>

                    <div class="wn-form-group">
                        <label class="wn-label">Ubicación <span class="required">*</span></label>
                        <div class="wn-input-icon">
                            <i class="bi bi-geo-alt"></i>
                            <input type="text" name="ubicacion" value="{{ old('ubicacion') }}" class="wn-input" placeholder="Encarnación, Paraguay" autocomplete="address-level2" required>
                        </div>
                    </div>

                    <label class="wn-check wn-check-terms">
                        <input type="checkbox" name="acepto_terminos" value="1" {{ old('acepto_terminos') ? 'checked' : '' }} required>
                        <span>
                            He leído y acepto los
                            <a href="{{ route('legal.terms') }}" target="_blank" rel="noopener" class="wn-link">Términos y Condiciones</a>
                            y la
                            <a href="{{ route('legal.terms') }}#privacidad" target="_blank" rel="noopener" class="wn-link">Política de Privacidad</a>.
                        </span>
                    </label>

                    <button type="submit" class="btn-wn-primary" style="margin-top: 6px;">
                        <i class="bi bi-building-add"></i>
                        Registrar empresa
                    </button>

                    <p class="wn-auth-legal-note">
                        Los datos de la empresa se utilizan para publicar ofertas y gestionar postulaciones.
                        Podés consultar el detalle en los Términos y Condiciones.
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
