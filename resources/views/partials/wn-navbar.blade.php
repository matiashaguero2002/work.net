@php

    if (auth()->check()) {

        $role = auth()->user()->rol;
    } elseif (request()->routeIs('employer.*')) {

        $role = 'empleador';
    } elseif (request()->routeIs('admin.*')) {

        $role = 'admin';
    } elseif (request()->routeIs('candidate.*')) {

        $role = 'candidato';
    } else {

        $role = 'candidato';
    }
@endphp

<nav class="wn-navbar" id="navbar">
    <div class="wn-navbar-brand">
        <div class="wn-navbar-brand-left" id="navbarBrandTrigger">
            @if($role === 'admin')
                <i class="bi bi-shield-lock-fill"></i>
            @else
                <i class="bi bi-briefcase-fill"></i>
            @endif
            <span>Work.net</span>
        </div>
        <button class="wn-navbar-toggle" id="navbarToggle" aria-label="Minimizar menú" type="button">
            <i class="bi bi-chevron-left"></i>
        </button>
    </div>

    <ul class="wn-navbar-menu">
        @if($role === 'candidato')

            <li>
                <a href="{{ route('candidate.dashboard') }}" class="{{ request()->routeIs('candidate.dashboard') ? 'active' : '' }}" title="Inicio">
                    <i class="bi bi-house-door"></i> <span>Inicio</span>
                </a>
            </li>
            <li>
                <a href="{{ route('map.index') }}" class="{{ request()->routeIs('map.*') ? 'active' : '' }}" title="Buscar">
                    <i class="bi bi-map"></i> <span>Buscar</span>
                </a>
            </li>
            <li>
                <a href="{{ route('candidate.saved.index') }}" class="{{ request()->routeIs('candidate.saved.index') ? 'active' : '' }}" title="Guardadas">
                    <i class="bi bi-bookmark"></i> <span>Guardadas</span>
                </a>
            </li>
            <li>
                <a href="{{ route('candidate.applications.index') }}" class="{{ request()->routeIs('candidate.applications.*') ? 'active' : '' }}" title="Mis postulaciones">
                    <i class="bi bi-file-earmark-text"></i> <span>Mis postulaciones</span>
                </a>
            </li>
            <li>
                <a href="{{ route('interviews.index') }}" class="{{ request()->routeIs('interviews.*') ? 'active' : '' }}" title="Entrevistas">
                    <i class="bi bi-calendar-event"></i> <span>Entrevistas</span>
                </a>
            </li>
            <li>
                <a href="{{ route('candidate.profile') }}" class="{{ request()->routeIs('candidate.profile') ? 'active' : '' }}" title="Perfil">
                    <i class="bi bi-person"></i> <span>Perfil</span>
                </a>
            </li>

        @elseif($role === 'empleador')

            <li>
                <a href="{{ route('employer.dashboard') }}" class="{{ request()->routeIs('employer.dashboard') ? 'active' : '' }}" title="Inicio">
                    <i class="bi bi-house-door"></i> <span>Inicio</span>
                </a>
            </li>
            <li>
                <a href="{{ route('employer.offers.index') }}" class="{{ request()->routeIs('employer.offers.*') ? 'active' : '' }}" title="Ofertas">
                    <i class="bi bi-briefcase"></i> <span>Ofertas</span>
                </a>
            </li>
            <li>
                <a href="{{ route('employer.applicants.index') }}" class="{{ request()->routeIs('employer.applicants.index') ? 'active' : '' }}" title="Postulantes">
                    <i class="bi bi-people"></i> <span>Postulantes</span>
                </a>
            </li>
            <li>
                <a href="{{ route('employer.interviews.index') }}" class="{{ request()->routeIs('employer.interviews.*') ? 'active' : '' }}" title="Entrevistas">
                    <i class="bi bi-calendar-event"></i> <span>Entrevistas</span>
                </a>
            </li>
            <li>
                <a href="{{ route('employer.company.profile') }}" class="{{ request()->routeIs('employer.company.*') ? 'active' : '' }}" title="Mi empresa">
                    <i class="bi bi-building"></i> <span>Mi empresa</span>
                </a>
            </li>

        @elseif($role === 'admin')

            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Panel">
                    <i class="bi bi-speedometer2"></i> <span>Panel</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" title="Usuarios">
                    <i class="bi bi-people"></i> <span>Usuarios</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.offers.index') }}" class="{{ request()->routeIs('admin.offers.*') ? 'active' : '' }}" title="Ofertas">
                    <i class="bi bi-briefcase"></i> <span>Ofertas</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" title="Reportes">
                    <i class="bi bi-flag"></i> <span>Reportes</span>
                    @php $reportesPendientesNav = \App\Models\Reporte::where('estado', 'pendiente')->count(); @endphp
                    <span class="badge bg-danger {{ $reportesPendientesNav === 0 ? 'd-none' : '' }}" data-reports-badge style="font-size:0.65rem;">{{ $reportesPendientesNav }}</span>
                </a>
            </li>
        @endif

        @if($role !== 'admin')
        <li>
            @if($role === 'empleador')
                <a href="{{ route('employer.notifications.index') }}" class="{{ request()->routeIs('employer.notifications.*') ? 'active' : '' }}" title="Notificaciones" @if(auth()->check()) data-unread-poll="{{ route('employer.notifications.unread') }}" @endif>
            @else
                <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}" title="Notificaciones" @if(auth()->check()) data-unread-poll="{{ route('notifications.unread') }}" @endif>
            @endif
                <i class="bi bi-bell"></i> <span>Notificaciones</span>
                @php $unreadNotifications = auth()->check() ? auth()->user()->notificaciones()->where('leida', false)->count() : 0; @endphp
                <span class="badge bg-danger ms-auto" style="font-size:0.65rem;{{ $unreadNotifications === 0 ? ' display:none;' : '' }}" data-unread-badge>{{ $unreadNotifications }}</span>
            </a>
        </li>
        @endif
    </ul>

    @php

        if ($role === 'admin') {
            $userName = 'Admin General';
            $userEmail = 'admin@work.net';
        } elseif ($role === 'empleador') {
            $userName = 'Tech Solutions';
            $userEmail = 'contacto@techsolutions.com';
        } else {
            $userName = 'Juan Pérez';
            $userEmail = 'juan.perez@email.com';
        }

        if (auth()->check()) {
            $authUser = auth()->user();
            $userEmail = $authUser->email;
            if ($role === 'empleador') {
                $empresa = $authUser->empleador;
                $userName = ($empresa && $empresa->nombre_empresa) ? $empresa->nombre_empresa : $authUser->nombre;
                $companyLogo = $empresa->logo && Storage::disk('public')->exists($empresa->logo)
                    ? asset('storage/' . $empresa->logo)
                    : null;
            } else {
                $userName = $authUser->nombre;
            }
        }

        $parts = preg_split('/\s+/u', trim($userName));
        $userInitials = strtoupper(
            mb_substr($parts[0] ?? 'W', 0, 1) . mb_substr($parts[1] ?? 'N', 0, 1)
        );

        $userRole = match ($role) {
            'admin' => 'Administrador',
            'empleador' => 'Empleador',
            default => 'Candidato',
        };
    @endphp

    <div class="wn-navbar-footer">
        <div class="wn-user-info" id="userInfoTrigger">
            <div class="wn-avatar {{ $role === 'admin' ? 'wn-avatar-admin' : '' }}">
                @if($companyLogo ?? null)
                    <img class="wn-avatar-img" src="{{ $companyLogo }}" alt="Logo de {{ $userName }}">
                @else
                    {{ $userInitials }}
                @endif
            </div>
            <div class="wn-user-text">
                <div class="wn-user-name">{{ $userName }}</div>
                <div class="wn-user-role">{{ $userRole }}</div>
            </div>
            <i class="bi bi-chevron-up wn-user-chevron"></i>
        </div>

        <div class="wn-user-dropdown" id="userDropdown">
            <div class="wn-user-dropdown-header">
                <p class="wn-user-dropdown-name">{{ $userName }}</p>
                <p class="wn-user-dropdown-email">{{ $userEmail }}</p>
            </div>

            @if($role === 'empleador')
                <a href="{{ route('employer.company.profile') }}" class="wn-user-dropdown-item"><i class="bi bi-building"></i> Mi empresa</a>
            @endif

            <a href="#" class="wn-user-dropdown-item"><i class="bi bi-gear"></i> Configuración</a>
            <a href="{{ route('manual') }}" class="wn-user-dropdown-item"><i class="bi bi-question-circle"></i> Ayuda</a>
            <div class="wn-user-dropdown-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="wn-user-dropdown-item danger"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
            </form>
        </div>
    </div>
</nav>
