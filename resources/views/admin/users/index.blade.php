@extends('layouts.app')

@section('title', 'Work.net - Usuarios')

@section('content')
    <div class="wn-bg"><div class="wn-bg-grid"></div></div>

    @include('partials.wn-navbar')

    <main class="wn-main wn-page-admin">

        <header class="wn-header">
            <div class="wn-header-left">
                <h1>Usuarios <span class="wn-admin-badge">Admin</span></h1>
                <p>Gestioná los usuarios registrados en la plataforma.</p>
            </div>
        </header>

        {{-- STATS --}}
        <section class="wn-stats" aria-label="Resumen de usuarios">
            @foreach ($stats as $stat)
                <div class="wn-stat-card">
                    <div class="wn-stat-icon {{ $stat['modifier'] }}"><i class="bi bi-{{ $stat['icon'] }}"></i></div>
                    <div class="wn-stat-info">
                        <div class="wn-stat-value">{{ $stat['value'] }}</div>
                        <div class="wn-stat-label">{{ $stat['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- FILTROS (server-side: reflejan el estado real de la BD) --}}
        <form method="GET" action="{{ route('admin.users.index') }}" id="adminFilters" class="wn-filters" aria-label="Filtros de usuarios">
            <div class="wn-filter-group">
                <label class="wn-filter-label" for="filterSearch">Buscar</label>
                <div class="wn-filter-search">
                    <i class="bi bi-search"></i>
                    <input type="text" id="filterSearch" name="q" class="wn-filter-input"
                           value="{{ $q }}" placeholder="Nombre, email o empresa...">
                </div>
            </div>
            <div class="wn-filter-group">
                <label class="wn-filter-label" for="filterRole">Rol</label>
                <select id="filterRole" name="rol" class="wn-filter-select">
                    <option value="">Todos</option>
                    <option value="candidato" {{ $rolActual === 'candidato' ? 'selected' : '' }}>Candidato</option>
                    <option value="empleador" {{ $rolActual === 'empleador' ? 'selected' : '' }}>Empleador</option>
                    <option value="admin" {{ $rolActual === 'admin' ? 'selected' : '' }}>Administrador</option>
                </select>
            </div>
            <div class="wn-filter-group">
                <label class="wn-filter-label" for="filterStatus">Estado</label>
                <select id="filterStatus" name="estado" class="wn-filter-select">
                    <option value="">Todos</option>
                    <option value="activo" {{ $estadoActual === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="pendiente" {{ $estadoActual === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="suspendido" {{ $estadoActual === 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                </select>
            </div>
            <div class="wn-filter-group">
                <label class="wn-filter-label" for="filterDate">Registro</label>
                <select id="filterDate" name="fecha" class="wn-filter-select">
                    <option value="">Cualquier fecha</option>
                    <option value="today" {{ $fechaActual === 'today' ? 'selected' : '' }}>Hoy</option>
                    <option value="week" {{ $fechaActual === 'week' ? 'selected' : '' }}>Esta semana</option>
                    <option value="month" {{ $fechaActual === 'month' ? 'selected' : '' }}>Este mes</option>
                </select>
            </div>
            <button type="button" class="wn-filter-clear" id="filterClear">
                <i class="bi bi-x-lg"></i> Limpiar
            </button>
        </form>

        {{-- INFO + TABS --}}
        <div class="wn-results-info">
            <div class="wn-results-count">
                <strong id="resultsCount">{{ $users->total() }}</strong> usuarios encontrados
            </div>
            <div class="wn-tabs" role="tablist" aria-label="Filtros rápidos">
                <button type="button" class="wn-tab {{ $estadoActual === '' ? 'active' : '' }}"
                        data-param="estado" data-value="">Todos ({{ $users->total() }})</button>
                <button type="button" class="wn-tab {{ $estadoActual === 'pendiente' ? 'active' : '' }}"
                        data-param="estado" data-value="pendiente">Pendientes ({{ $conteos['pendiente'] ?? 0 }})</button>
                <button type="button" class="wn-tab {{ $estadoActual === 'suspendido' ? 'active' : '' }}"
                        data-param="estado" data-value="suspendido">Suspendidos ({{ $conteos['suspendido'] ?? 0 }})</button>
            </div>
        </div>

        {{-- TABLA --}}
        <div class="wn-table-wrap">
            <table class="wn-table" id="usersTable">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Registro</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="usersTbody">
                    @foreach ($users as $user)
                        <tr data-id="{{ $user['id'] }}" data-role="{{ $user['role'] }}" data-status="{{ $user['status'] }}" data-name="{{ $user['name'] }}" data-email="{{ $user['email'] }}" data-date="{{ $user['registeredDate'] }}">
                            <td>
                                <a href="{{ route('admin.users.show', $user['id']) }}" class="wn-table-user" style="text-decoration:none;color:inherit;">
                                    <div class="wn-table-avatar">{{ $user['initials'] }}</div>
                                    <div>
                                        <p class="wn-table-name">{{ $user['name'] }}</p>
                                        <p class="wn-table-email">{{ $user['email'] }}</p>
                                    </div>
                                </a>
                            </td>
                            <td><span class="wn-role-badge {{ $user['role'] }}">{{ $user['roleLabel'] }}</span></td>
                            <td>
                                <span class="wn-status-badge {{ $user['status'] }}"><i class="bi bi-{{ $user['statusIcon'] }}"></i> {{ $user['statusLabel'] }}</span>
                                @if ($user['sanctionActive'])
                                    <span class="wn-status-badge sanction">
                                        <i class="bi bi-{{ $user['sanctionType'] === 'permanente' ? 'ban-fill' : 'clock-history' }}"></i>
                                        {{ $user['sanctionType'] === 'permanente' ? 'Ban permanente' : 'Hasta ' . $user['sanctionUntil'] }}
                                    </span>
                                @endif
                            </td>
                            <td><span style="font-size: 0.8rem; color: var(--wn-text-muted);">{{ $user['registered'] }}</span></td>
                            <td>
                                <div class="wn-table-actions">
                                    <a href="{{ route('admin.users.show', $user['id']) }}" class="wn-icon-btn primary" title="Ver detalle"><i class="bi bi-eye"></i></a>
                                    @if (in_array('suspend', $user['actions']))
                                        <button type="button" class="wn-icon-btn danger" title="Suspender" data-action="suspend" data-id="{{ $user['id'] }}" data-name="{{ $user['name'] }}"><i class="bi bi-slash-circle"></i></button>
                                    @endif
                                    @if (in_array('approve', $user['actions']))
                                        <button type="button" class="wn-icon-btn" title="Aprobar" data-action="approve" data-id="{{ $user['id'] }}" data-name="{{ $user['name'] }}"><i class="bi bi-check-lg"></i></button>
                                    @endif
                                    @if (in_array('reject', $user['actions']))
                                        <button type="button" class="wn-icon-btn danger" title="Rechazar" data-action="reject" data-id="{{ $user['id'] }}" data-name="{{ $user['name'] }}"><i class="bi bi-x-lg"></i></button>
                                    @endif
                                    @if (in_array('reactivate', $user['actions']))
                                        <button type="button" class="wn-icon-btn" title="Reactivar" data-action="reactivate" data-id="{{ $user['id'] }}" data-name="{{ $user['name'] }}"><i class="bi bi-arrow-clockwise"></i></button>
                                    @endif
                                    @if (in_array('revert', $user['actions']))
                                        <button type="button" class="wn-icon-btn warning" title="Revertir sanción" data-action="revert" data-id="{{ $user['id'] }}" data-name="{{ $user['name'] }}"><i class="bi bi-arrow-counterclockwise"></i></button>
                                    @endif
                                    @if (in_array('delete', $user['actions']))
                                        <button type="button" class="wn-icon-btn danger" title="Eliminar" data-action="delete" data-id="{{ $user['id'] }}" data-name="{{ $user['name'] }}"><i class="bi bi-trash"></i></button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- EMPTY STATE --}}
        <div class="wn-empty" id="emptyState" @if ($users->count() > 0) style="display: none;" @endif>
            <div class="wn-empty-icon"><i class="bi bi-person-x"></i></div>
            <h3>No encontramos usuarios</h3>
            <p>Probá ajustar los filtros de búsqueda o el estado seleccionado.</p>
        </div>

        {{-- PAGINACIÓN --}}
        @if ($users->total() > 0)
            <div class="wn-pagination">
                <div class="wn-pagination-info">
                    Mostrando <strong>{{ $users->firstItem() }}-{{ $users->lastItem() }}</strong>
                    de <strong>{{ number_format($users->total(), 0, ',', '.') }}</strong> usuarios
                </div>
                <div class="wn-pagination-controls">
                    @if ($users->onFirstPage())
                        <span class="wn-page-btn" aria-disabled="true"><i class="bi bi-chevron-left"></i></span>
                    @else
                        <a class="wn-page-btn" href="{{ $users->previousPageUrl() }}" aria-label="Página anterior">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    @endif

                    @php
                        $desde = max(1, $users->currentPage() - 2);
                        $hasta = min($users->lastPage(), $users->currentPage() + 2);
                        $rango = $users->getUrlRange($desde, $hasta);
                    @endphp
                    @foreach ($rango as $pagina => $url)
                        <a class="wn-page-btn {{ $pagina == $users->currentPage() ? 'active' : '' }}"
                           href="{{ $url }}">{{ $pagina }}</a>
                    @endforeach

                    @if ($users->hasMorePages())
                        <a class="wn-page-btn" href="{{ $users->nextPageUrl() }}" aria-label="Página siguiente">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    @else
                        <span class="wn-page-btn" aria-disabled="true"><i class="bi bi-chevron-right"></i></span>
                    @endif
                </div>
            </div>
        @endif

    </main>

    {{-- MODAL ACCIÓN --}}
    <div class="wn-modal-backdrop wn-page-admin" id="actionModal" role="dialog" aria-modal="true" aria-labelledby="actionModalTitle">
        <div class="wn-modal">
            <div class="wn-modal-icon" id="actionModalIcon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div>
                <h2 id="actionModalTitle">¿Confirmar acción?</h2>
                <p id="actionModalText">Esta acción se aplicará al usuario seleccionado.</p>
            </div>
            <div class="wn-modal-actions">
                <button type="button" class="btn-wn-secondary" id="actionModalNo">
                    <i class="bi bi-x-lg"></i> Cancelar
                </button>
                <button type="button" class="btn-wn-primary" id="actionModalYes">
                    <i class="bi bi-check-lg"></i> Confirmar
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL DE SANCIÓN (compartido con reportes) --}}
    @include('partials.wn-sanction-modal')

    {{-- CONFIG PARA admin.js: filtros server-side + acciones de usuarios --}}
    <script>
    window.WN_SERVER_FILTERS = true;
    window.WN_ADMIN_USERS = {
        urls: {
            suspend: "{{ route('admin.users.suspender', [':id']) }}",
            reactivate: "{{ route('admin.users.reactivar', [':id']) }}",
            approve: "{{ route('admin.users.aprobar', [':id']) }}",
            reject: "{{ route('admin.users.rechazar', [':id']) }}",
            delete: "{{ route('admin.users.destroy', [':id']) }}"
        },
        csrf: "{{ csrf_token() }}"
    };
    </script>
@endsection
