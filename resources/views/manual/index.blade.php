@extends('layouts.app')

@section('title', 'Work.net - Centro de ayuda')

@section('content')
    <div class="wn-bg"><div class="wn-bg-grid"></div></div>

    @include('partials.wn-navbar')

    @php
        $backUrl = auth()->check()
            ? match (auth()->user()->rol) {
                'empleador' => route('employer.dashboard'),
                'admin' => route('admin.dashboard'),
                default => route('candidate.dashboard'),
            }
            : route('auth.role');
    @endphp

    <main class="wn-main wn-page-manual">

        {{-- HERO --}}
        <header class="wn-manual-hero">
            <div class="wn-manual-hero-icon"><i class="bi bi-life-preserver"></i></div>
            <div class="wn-manual-hero-copy">
                <span class="wn-manual-eyebrow"><i class="bi bi-stars"></i> Centro de ayuda</span>
                <h1>Manual de uso de Work.net</h1>
                <p>
                    Guía completa para aprovechar cada rincón de la plataforma. Elegí tu rol, recorré las
                    secciones y ampliá las capturas para ver cada pantalla en detalle. También podés volver
                    a este manual cuando quieras desde <strong>tu nombre › Ayuda</strong>, en la parte
                    inferior de la barra de navegación.
                </p>
            </div>
            <div class="wn-manual-hero-actions">
                <a href="{{ $backUrl }}" class="btn-wn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver a mi panel
                </a>
            </div>
        </header>

        {{-- PESTAÑAS POR ROL --}}
        <div class="wn-manual-rolebar" role="tablist" aria-label="Elegí el rol del manual">
            <button type="button"
                    class="wn-manual-role-tab {{ $defaultRole === 'candidato' ? 'active' : '' }}"
                    id="manual-tab-candidato"
                    data-manual-tab="candidato"
                    role="tab"
                    aria-selected="{{ $defaultRole === 'candidato' ? 'true' : 'false' }}"
                    aria-controls="manual-panel-candidato">
                <span class="wn-manual-role-icon"><i class="bi bi-person-badge"></i></span>
                <span class="wn-manual-role-text">
                    <strong>Candidato</strong>
                    <small>Perfil, búsqueda de ofertas, postulaciones y entrevistas.</small>
                </span>
            </button>

            <button type="button"
                    class="wn-manual-role-tab {{ $defaultRole === 'empleador' ? 'active' : '' }}"
                    id="manual-tab-empleador"
                    data-manual-tab="empleador"
                    role="tab"
                    aria-selected="{{ $defaultRole === 'empleador' ? 'true' : 'false' }}"
                    aria-controls="manual-panel-empleador">
                <span class="wn-manual-role-icon"><i class="bi bi-building"></i></span>
                <span class="wn-manual-role-text">
                    <strong>Empresa</strong>
                    <small>Perfil de empresa, ofertas, postulantes y entrevistas.</small>
                </span>
            </button>

            <button type="button"
                    class="wn-manual-role-tab {{ $defaultRole === 'admin' ? 'active' : '' }}"
                    id="manual-tab-admin"
                    data-manual-tab="admin"
                    role="tab"
                    aria-selected="{{ $defaultRole === 'admin' ? 'true' : 'false' }}"
                    aria-controls="manual-panel-admin">
                <span class="wn-manual-role-icon"><i class="bi bi-shield-lock"></i></span>
                <span class="wn-manual-role-text">
                    <strong>Administración</strong>
                    <small>Usuarios, supervisión de ofertas, reportes y sanciones.</small>
                </span>
            </button>
        </div>

        {{-- LAYOUT: ÍNDICE + CONTENIDO --}}
        <div class="wn-manual-layout">

            <aside class="wn-manual-toc">
                <div class="wn-manual-toc-title"><i class="bi bi-list-ul"></i> En este manual</div>

                <nav class="wn-manual-toc-nav" data-manual-toc="candidato" @if($defaultRole !== 'candidato') hidden @endif>
                    <a href="#cand-inicio"><i class="bi bi-house-door"></i> Inicio y panel</a>
                    <a href="#cand-mapa"><i class="bi bi-map"></i> Buscar ofertas</a>
                    <a href="#cand-oferta"><i class="bi bi-window-stack"></i> Detalle de oferta</a>
                    <a href="#cand-guardadas"><i class="bi bi-bookmark"></i> Guardar ofertas</a>
                    <a href="#cand-postulaciones"><i class="bi bi-send"></i> Postulaciones</a>
                    <a href="#cand-entrevistas"><i class="bi bi-calendar-event"></i> Entrevistas</a>
                    <a href="#cand-perfil"><i class="bi bi-person-vcard"></i> Perfil y CV</a>
                    <a href="#cand-notificaciones"><i class="bi bi-bell"></i> Notificaciones</a>
                    <a href="#cand-empresa"><i class="bi bi-building"></i> Conocer empresas</a>
                    <a href="#cand-menu"><i class="bi bi-person-gear"></i> Menú y ayuda</a>
                    <a href="#cand-faq"><i class="bi bi-question-circle"></i> Preguntas frecuentes</a>
                </nav>

                <nav class="wn-manual-toc-nav" data-manual-toc="empleador" @if($defaultRole !== 'empleador') hidden @endif>
                    <a href="#emp-inicio"><i class="bi bi-house-door"></i> Inicio y panel</a>
                    <a href="#emp-empresa"><i class="bi bi-building-gear"></i> Mi empresa</a>
                    <a href="#emp-publicar"><i class="bi bi-plus-square"></i> Publicar oferta</a>
                    <a href="#emp-ofertas"><i class="bi bi-briefcase"></i> Mis ofertas</a>
                    <a href="#emp-detalle"><i class="bi bi-window-stack"></i> Detalle de oferta</a>
                    <a href="#emp-postulantes"><i class="bi bi-people"></i> Postulantes</a>
                    <a href="#emp-postulante"><i class="bi bi-person-lines-fill"></i> Perfil del postulante</a>
                    <a href="#emp-convocar"><i class="bi bi-calendar-plus"></i> Convocar a entrevista</a>
                    <a href="#emp-entrevistas"><i class="bi bi-calendar-event"></i> Entrevistas</a>
                    <a href="#emp-notificaciones"><i class="bi bi-bell"></i> Notificaciones</a>
                    <a href="#emp-menu"><i class="bi bi-person-gear"></i> Menú y ayuda</a>
                    <a href="#emp-faq"><i class="bi bi-question-circle"></i> Preguntas frecuentes</a>
                </nav>

                <nav class="wn-manual-toc-nav" data-manual-toc="admin" @if($defaultRole !== 'admin') hidden @endif>
                    <a href="#admin-inicio"><i class="bi bi-speedometer2"></i> Panel general</a>
                    <a href="#admin-usuarios"><i class="bi bi-people"></i> Usuarios</a>
                    <a href="#admin-usuario"><i class="bi bi-person-vcard"></i> Detalle de usuario</a>
                    <a href="#admin-ofertas"><i class="bi bi-briefcase"></i> Ofertas</a>
                    <a href="#admin-oferta"><i class="bi bi-window-stack"></i> Detalle de oferta</a>
                    <a href="#admin-reportes"><i class="bi bi-flag"></i> Reportes y sanciones</a>
                    <a href="#admin-menu"><i class="bi bi-person-gear"></i> Menú y ayuda</a>
                    <a href="#admin-faq"><i class="bi bi-question-circle"></i> Preguntas frecuentes</a>
                </nav>

                <div class="wn-manual-toc-tip">
                    <i class="bi bi-lightbulb-fill"></i>
                    Las capturas son ampliables: hacé clic sobre cualquiera para verla en grande.
                </div>
            </aside>

            <div class="wn-manual-content">
                @include('manual._candidato')
                @include('manual._empresa')
                @include('manual._admin')
            </div>
        </div>

        <footer class="wn-manual-footer">
            <span><i class="bi bi-briefcase-fill"></i> Work.net · Manual de uso</span>
            <span><i class="bi bi-calendar3"></i> Actualizado en diciembre de 2026</span>
            <span><i class="bi bi-info-circle"></i> Las capturas corresponden a datos de demostración.</span>
        </footer>
    </main>

    {{-- LIGHTBOX PARA AMPLIAR CAPTURAS --}}
    <div class="wn-manual-lightbox" id="manualLightbox" role="dialog" aria-modal="true" aria-label="Captura ampliada" aria-hidden="true">
        <button type="button" class="wn-manual-lightbox-close" id="manualLightboxClose" aria-label="Cerrar captura">
            <i class="bi bi-x-lg"></i>
        </button>
        <img src="" alt="" id="manualLightboxImg">
        <div class="wn-manual-lightbox-caption" id="manualLightboxCaption"></div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const defaultRole = @json($defaultRole);
            const tabs = Array.from(document.querySelectorAll('[data-manual-tab]'));
            const panels = Array.from(document.querySelectorAll('[data-manual-panel]'));
            const tocs = Array.from(document.querySelectorAll('[data-manual-toc]'));

            function visibleToc() {
                return document.querySelector('.wn-manual-toc-nav:not([hidden])');
            }

            function setActiveTocLink() {
                const nav = visibleToc();
                if (!nav) return;
                const links = Array.from(nav.querySelectorAll('a'));
                if (!links.length) return;

                const sections = links
                    .map((link) => document.querySelector(link.getAttribute('href')))
                    .filter(Boolean);

                let current = sections[0] || null;
                sections.forEach((section) => {
                    if (section.getBoundingClientRect().top <= 140) current = section;
                });

                links.forEach((link) => {
                    link.classList.toggle('active', current && link.getAttribute('href') === '#' + current.id);
                });
            }

            function activateRole(role, updateUrl) {
                tabs.forEach((tab) => {
                    const isActive = tab.dataset.manualTab === role;
                    tab.classList.toggle('active', isActive);
                    tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });

                panels.forEach((panel) => {
                    panel.hidden = panel.dataset.manualPanel !== role;
                });

                tocs.forEach((nav) => {
                    nav.hidden = nav.dataset.manualToc !== role;
                });

                if (updateUrl) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('rol', role);
                    window.history.replaceState({}, '', url.toString());
                }

                window.requestAnimationFrame(setActiveTocLink);
            }

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => activateRole(tab.dataset.manualTab, true));
            });

            // Navegación suave dentro del índice.
            document.querySelectorAll('.wn-manual-toc-nav a').forEach((link) => {
                link.addEventListener('click', (event) => {
                    const target = document.querySelector(link.getAttribute('href'));
                    if (!target) return;
                    event.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    window.history.replaceState({}, '', link.getAttribute('href'));
                });
            });

            let scrollTick = false;
            window.addEventListener('scroll', () => {
                if (scrollTick) return;
                scrollTick = true;
                window.requestAnimationFrame(() => {
                    setActiveTocLink();
                    scrollTick = false;
                });
            }, { passive: true });

            // Lightbox de capturas.
            const lightbox = document.getElementById('manualLightbox');
            const lightboxImg = document.getElementById('manualLightboxImg');
            const lightboxCaption = document.getElementById('manualLightboxCaption');
            let lastFocused = null;

            function openLightbox(link) {
                lastFocused = document.activeElement;
                lightboxImg.src = link.getAttribute('href');
                lightboxImg.alt = link.dataset.caption || 'Captura del manual';
                lightboxCaption.textContent = link.dataset.caption || '';
                lightbox.classList.add('show');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.classList.add('wn-manual-lock');
                document.getElementById('manualLightboxClose').focus();
            }

            function closeLightbox() {
                lightbox.classList.remove('show');
                lightbox.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('wn-manual-lock');
                lightboxImg.src = '';
                if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
            }

            document.querySelectorAll('.wn-manual-shot').forEach((link) => {
                link.addEventListener('click', (event) => {
                    event.preventDefault();
                    openLightbox(link);
                });
            });

            document.getElementById('manualLightboxClose').addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', (event) => {
                if (event.target === lightbox) closeLightbox();
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && lightbox.classList.contains('show')) closeLightbox();
            });

            // Estado inicial.
            activateRole(defaultRole, false);
            window.addEventListener('load', setActiveTocLink);
        })();
    </script>
@endpush
