@extends('layouts.guest')

@section('title', 'Acceso administrativo')

@section('content')
<div class="wn-admin-login">
    <div class="wn-card">
        <div class="wn-admin-login-head">
            <div class="wn-admin-login-icon" aria-hidden="true">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h1 class="wn-card-title">Acceso administrativo</h1>
            <p class="wn-card-subtitle">Ingresá con una cuenta autorizada de Work.net.</p>
        </div>

        @if ($errors->any())
            <div class="wn-admin-login-error" role="alert">
                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" autocomplete="off">
            @csrf

            <div class="wn-form-group">
                <label class="wn-label" for="admin-email">Correo electrónico</label>
                <div class="wn-input-icon">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <input
                        id="admin-email"
                        class="wn-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@work.net"
                        required
                        autofocus
                        autocomplete="username"
                    >
                </div>
            </div>

            <div class="wn-form-group">
                <label class="wn-label" for="admin-password">Contraseña</label>
                <div class="wn-input-icon">
                    <i class="bi bi-lock" aria-hidden="true"></i>
                    <input
                        id="admin-password"
                        class="wn-input"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                </div>
            </div>

            <button type="submit" class="btn-wn-primary">
                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                Ingresar al panel
            </button>
        </form>

        <p class="wn-admin-login-foot">
            <i class="bi bi-shield-check" aria-hidden="true"></i>
            Acceso restringido al personal autorizado.
        </p>
    </div>
</div>
@endsection
