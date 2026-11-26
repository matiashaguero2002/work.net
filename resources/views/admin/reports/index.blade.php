@extends('layouts.app')

@section('title', 'Work.net - Reportes (moderación)')

@section('content')
    <div class="wn-bg"><div class="wn-bg-grid"></div></div>

    @include('partials.wn-navbar')

    <main class="wn-main wn-page-admin wn-page-admin-reports">

        <header class="wn-header">
            <div class="wn-header-left">
                <h1>Reportes <span class="wn-admin-badge">Moderación</span></h1>
                <p>Revisá los reportes enviados por los usuarios.
                    @if ($pendientes > 0)
                        Tenés <strong>{{ $pendientes }} {{ Str::plural('pendiente', $pendientes) }}</strong> de resolución.
                    @else
                        No hay reportes pendientes de resolución.
                    @endif
                </p>
            </div>
        </header>

        {{-- STATS (conteos reales de la tabla `reporte`) --}}
        <section class="wn-stats" aria-label="Resumen de reportes">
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
        <form method="GET" action="{{ route('admin.reports.index') }}" id="adminFilters" class="wn-filters" aria-label="Filtros de reportes">
            <div class="wn-filter-group">
                <label class="wn-filter-label" for="filterSearch">Buscar</label>
                <div class="wn-filter-search">
                    <i class="bi bi-search"></i>
                    <input type="text" id="filterSearch" name="q" class="wn-filter-input"
                           value="{{ $q }}" placeholder="Motivo, usuario u oferta...">
                </div>
            </div>
            <div class="wn-filter-group">
                <label class="wn-filter-label" for="filterStatus">Estado</label>
                <select id="filterStatus" name="estado" class="wn-filter-select">
                    <option value="">Todos</option>
                    @foreach ($estadosDisponibles as $valor => $info)
                        <option value="{{ $valor }}" {{ $estadoActual === $valor ? 'selected' : '' }}>
                            {{ $info['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="wn-filter-group">
                <label class="wn-filter-label" for="filterReason">Motivo</label>
                <select id="filterReason" name="tipo" class="wn-filter-select">
                    <option value="">Todos</option>
                    @foreach ($tiposDisponibles as $valor => $etiqueta)
                        <option value="{{ $valor }}" {{ $tipoActual === $valor ? 'selected' : '' }}>
                            {{ $etiqueta }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="wn-filter-clear" id="filterClear">
                <i class="bi bi-x-lg"></i> Limpiar
            </button>
        </form>

        {{-- INFO + TABS --}}
        <div class="wn-results-info">
            <div class="wn-results-count">
                <strong id="resultsCount">{{ $reports->total() }}</strong> reportes encontrados
            </div>
            <div class="wn-tabs" role="tablist" aria-label="Filtros rápidos">
                <button type="button" class="wn-tab {{ $estadoActual === '' ? 'active' : '' }}"
                        data-param="estado" data-value="">Todos ({{ $reports->total() }})</button>
                <button type="button" class="wn-tab danger {{ $estadoActual === 'pendiente' ? 'active' : '' }}"
                        data-param="estado" data-value="pendiente">Pendientes ({{ $conteos['pendiente'] ?? 0 }})</button>
                <button type="button" class="wn-tab {{ $estadoActual === 'en_revision' ? 'active' : '' }}"
                        data-param="estado" data-value="en_revision">En revisión ({{ $conteos['en_revision'] ?? 0 }})</button>
                <button type="button" class="wn-tab {{ $estadoActual === 'resuelto' ? 'active' : '' }}"
                        data-param="estado" data-value="resuelto">Resueltos ({{ $conteos['resuelto'] ?? 0 }})</button>
                <button type="button" class="wn-tab {{ $estadoActual === 'descartado' ? 'active' : '' }}"
                        data-param="estado" data-value="descartado">Archivados ({{ $conteos['descartado'] ?? 0 }})</button>
            </div>
        </div>

        {{-- LISTA DE REPORTES --}}
        <section class="wn-reports-list" id="reportsList" aria-label="Listado de reportes">
            @forelse ($reports as $report)
                <article class="wn-report-card severity-{{ $report['severity'] }} {{ in_array($report['status'], ['resolved', 'archived']) ? $report['status'] : '' }}"
                         data-id="{{ $report['id'] }}"
                         data-status="{{ $report['status'] }}" data-severity="{{ $report['severity'] }}"
                         data-reason="{{ $report['reasonKey'] }}" data-name="{{ $report['reporter'] }}"
                         data-offer="{{ $report['offer'] }}">
                    <div class="wn-report-header">
                        <div class="wn-report-header-left">
                            <div class="wn-report-avatar">{{ $report['avatar'] }}</div>
                            <div class="wn-report-info">
                                <h3 class="wn-report-title">{{ $report['title'] }}</h3>
                                <p class="wn-report-subtitle">Reportado por {{ $report['reporter'] }} · {{ $report['when'] }}</p>
                            </div>
                        </div>
                        <div class="wn-report-badges">
                            <span class="wn-report-badge {{ $report['severity'] }}"><i class="bi bi-{{ $report['severityIcon'] }}"></i> {{ $report['severityLabel'] }}</span>
                            <span class="wn-report-badge reason"><i class="bi bi-flag-fill"></i> {{ $report['reason'] }}</span>
                            <span class="wn-report-badge {{ $report['status'] }}" data-role="status-badge">
                                <i class="bi bi-{{ $report['statusIcon'] }}"></i> {{ $report['statusLabel'] }}
                            </span>
                            @if ($report['sanctionActive'])
                                <span class="wn-report-badge sanction">
                                    <i class="bi bi-{{ $report['sanctionType'] === 'permanente' ? 'ban-fill' : 'clock-history' }}"></i>
                                    {{ $report['sanctionType'] === 'permanente' ? 'Ban permanente' : 'Suspendido hasta ' . $report['sanctionUntil'] }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="wn-report-body">
                        <strong>Descripción:</strong> {{ $report['description'] }}
                    </div>
                    <div class="wn-report-meta">
                        <span class="wn-report-meta-item"><i class="bi bi-briefcase-fill"></i> Oferta: <strong>{{ $report['offer'] }}</strong></span>
                        <span class="wn-report-meta-item"><i class="bi bi-building"></i> Empresa: <strong>{{ $report['company'] }}</strong></span>
                        <span class="wn-report-meta-item"><i class="bi bi-hash"></i> <strong>{{ $report['code'] }}</strong></span>
                        @if ($report['resolvedBy'])
                            <span class="wn-report-meta-item">
                                <i class="bi bi-check-circle-fill" style="color: var(--wn-success);"></i>
                                Resuelto por <strong>{{ $report['resolvedBy'] }}</strong>
                                @if ($report['resolvedAt']) · {{ $report['resolvedAt'] }} @endif
                            </span>
                        @endif
                    </div>
                    <div class="wn-report-actions">
                        @if ($report['offerId'])
                            <a href="{{ route('admin.offers.show', $report['offerId']) }}" class="wn-report-action primary">
                                <i class="bi bi-eye"></i> Ver oferta
                            </a>
                        @else
                            <span class="wn-report-action secondary" aria-disabled="true">
                                <i class="bi bi-eye-slash"></i> Oferta no vinculada
                            </span>
                        @endif
                        @if (in_array('review', $report['actions']))
                            <button type="button" class="wn-report-action secondary" data-action="review" data-id="{{ $report['id'] }}">
                                <i class="bi bi-search"></i> Marcar en revisión
                            </button>
                        @endif
                        @if (in_array('resolve', $report['actions']))
                            <button type="button" class="wn-report-action success" data-action="resolve" data-id="{{ $report['id'] }}">
                                <i class="bi bi-check-lg"></i> Resolver
                            </button>
                        @endif
                        @if (in_array('dismiss', $report['actions']))
                            <button type="button" class="wn-report-action danger" data-action="dismiss" data-id="{{ $report['id'] }}">
                                <i class="bi bi-x-lg"></i> Desestimar
                            </button>
                        @endif
                        @if (in_array('revert', $report['actions']))
                            <button type="button" class="wn-report-action warning" data-action="revert" data-id="{{ $report['id'] }}">
                                <i class="bi bi-arrow-counterclockwise"></i> Revertir
                            </button>
                        @endif
                    </div>
                </article>
            @empty
                <div class="wn-empty" id="emptyState">
                    <div class="wn-empty-icon"><i class="bi bi-flag"></i></div>
                    <h3>No encontramos reportes</h3>
                    <p>Probá ajustar los filtros o el estado seleccionado.</p>
                </div>
            @endforelse
        </section>

        {{-- PAGINACIÓN --}}
        @if ($reports->total() > 0)
            <div class="wn-pagination">
                <div class="wn-pagination-info">
                    Mostrando <strong>{{ $reports->firstItem() }}-{{ $reports->lastItem() }}</strong>
                    de <strong>{{ number_format($reports->total(), 0, ',', '.') }}</strong> reportes
                </div>
                <div class="wn-pagination-controls">
                    @if ($reports->onFirstPage())
                        <span class="wn-page-btn" aria-disabled="true"><i class="bi bi-chevron-left"></i></span>
                    @else
                        <a class="wn-page-btn" href="{{ $reports->previousPageUrl() }}" aria-label="Página anterior">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    @endif

                    @php
                        $desde = max(1, $reports->currentPage() - 2);
                        $hasta = min($reports->lastPage(), $reports->currentPage() + 2);
                        $rango = $reports->getUrlRange($desde, $hasta);
                    @endphp
                    @foreach ($rango as $pagina => $url)
                        <a class="wn-page-btn {{ $pagina == $reports->currentPage() ? 'active' : '' }}"
                           href="{{ $url }}">{{ $pagina }}</a>
                    @endforeach

                    @if ($reports->hasMorePages())
                        <a class="wn-page-btn" href="{{ $reports->nextPageUrl() }}" aria-label="Página siguiente">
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
                <p id="actionModalText">Esta acción se aplicará al reporte seleccionado.</p>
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

    {{-- MODAL SANCIÓN AL RESOLVER --}}
    <div class="wn-modal-backdrop wn-page-admin" id="sanctionModal" role="dialog" aria-modal="true" aria-labelledby="sanctionModalTitle">
        <div class="wn-modal wn-sanction-modal">
            <div class="wn-modal-icon success"><i class="bi bi-shield-exclamation"></i></div>
            <div class="wn-sanction-head">
                <h2 id="sanctionModalTitle">Resolver y sancionar cuenta</h2>
                <p id="sanctionModalTarget">La cuenta del denunciado será sancionada.</p>
            </div>
            <form id="sanctionForm">
                <div class="wn-sanction-options">
                    <label class="wn-sanction-option">
                        <input type="radio" name="sancion_tipo" value="temporal" checked>
                        <span class="wn-sanction-option-content">
                            <i class="bi bi-clock-history"></i>
                            <strong>Suspensión temporal</strong>
                            <small>La cuenta se reactiva automáticamente al vencer el plazo.</small>
                        </span>
                    </label>
                    <label class="wn-sanction-option">
                        <input type="radio" name="sancion_tipo" value="permanente">
                        <span class="wn-sanction-option-content">
                            <i class="bi bi-ban"></i>
                            <strong>Ban permanente</strong>
                            <small>La cuenta queda suspendida hasta que un admin la revierta.</small>
                        </span>
                    </label>
                    <label class="wn-sanction-option">
                        <input type="radio" name="sancion_tipo" value="none">
                        <span class="wn-sanction-option-content">
                            <i class="bi bi-check-circle"></i>
                            <strong>Sin sanción</strong>
                            <small>Solo marcar el reporte como resuelto.</small>
                        </span>
                    </label>
                </div>
                <div class="wn-sanction-days" id="sanctionDaysField">
                    <label class="wn-filter-label" for="sanctionDays">Cantidad de días</label>
                    <select id="sanctionDays" name="dias" class="wn-filter-select">
                        <option value="1">1 día</option>
                        <option value="3">3 días</option>
                        <option value="7" selected>7 días</option>
                        <option value="15">15 días</option>
                        <option value="30">30 días</option>
                        <option value="60">60 días</option>
                        <option value="90">90 días</option>
                    </select>
                </div>
            </form>
            <div class="wn-modal-actions">
                <button type="button" class="btn-wn-secondary" id="sanctionModalNo">
                    <i class="bi bi-x-lg"></i> Cancelar
                </button>
                <button type="button" class="btn-wn-primary" id="sanctionModalYes">
                    <i class="bi bi-check-lg"></i> Resolver
                </button>
            </div>
        </div>
    </div>

    {{-- CONFIG PARA admin.js: filtros server-side + acciones de reportes --}}
    <script>
    window.WN_SERVER_FILTERS = true;
    window.WN_ADMIN_REPORTS = {
        urls: {
            review: "{{ route('admin.reports.revisar', [':id']) }}",
            resolve: "{{ route('admin.reports.resolver', [':id']) }}",
            dismiss: "{{ route('admin.reports.descartar', [':id']) }}",
            revertir: "{{ route('admin.reports.revertir', [':id']) }}"
        },
        csrf: "{{ csrf_token() }}"
    };
    </script>
@endsection
