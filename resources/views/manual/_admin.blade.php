{{-- ============================================================
     MANUAL — ROL ADMINISTRACIÓN
     ============================================================ --}}
<section class="wn-manual-panel"
         data-manual-panel="admin"
         id="manual-panel-admin"
         role="tabpanel"
         aria-labelledby="manual-tab-admin"
         @if($defaultRole !== 'admin') hidden @endif>

    {{-- 01. PANEL --}}
    <section class="wn-manual-section" id="admin-inicio">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">01</span>
            <div>
                <h2>Panel de administración</h2>
                <p class="wn-manual-lead">La vista general de la plataforma: usuarios pendientes, reportes sin revisar y actividad reciente.</p>
            </div>
        </div>

        <p>
            Al iniciar sesión como administrador llegás al <strong>panel de administración</strong>. Arriba ves
            cuántos <strong>usuarios pendientes de aprobación</strong> y cuántos
            <strong>reportes sin revisar</strong> tenés. Debajo se muestran las tarjetas de estadísticas, la
            distribución de usuarios por rol, los últimos registros y la actividad reciente.
        </p>

        <div class="wn-manual-grid-2">
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-people"></i> Usuarios</strong>
                <span>Totales por rol y estado, con accesos directos a la gestión de cuentas.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-briefcase"></i> Ofertas</strong>
                <span>Supervisión de publicaciones activas, pausadas, cerradas y reportadas.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-flag"></i> Reportes</strong>
                <span>Denuncias de usuarios pendientes de revisión y resolución.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-activity"></i> Actividad reciente</strong>
                <span>Registros, reportes y movimientos importantes de la plataforma.</span>
            </div>
        </div>

        <h3>Cómo empezar el día</h3>
        <ol class="wn-manual-steps">
            <li>Revisá los contadores de usuarios pendientes y reportes sin revisar.</li>
            <li>Entrá a <strong>Usuarios</strong> y aprobá o rechazá las cuentas pendientes.</li>
            <li>Revisá <strong>Reportes</strong> y resolvé primero los de mayor gravedad.</li>
            <li>Supervisá las <strong>Ofertas reportadas</strong> y pausá o eliminá las que incumplan las normas.</li>
            <li>Consultá la actividad reciente para detectar patrones o casos repetidos.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/22-admin-dashboard.png') }}"
               class="wn-manual-shot"
               data-caption="Panel de administración con estadísticas, distribución por rol, últimos usuarios y actividad reciente.">
                <img src="{{ asset('manual/22-admin-dashboard.png') }}"
                     alt="Panel de administración de Work.net"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Panel de administración.</strong> Los contadores superiores indican dónde hace falta intervenir primero.</span>
            </figcaption>
        </figure>
    </section>

    {{-- 02. USUARIOS --}}
    <section class="wn-manual-section" id="admin-usuarios">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">02</span>
            <div>
                <h2>Usuarios: aprobación y moderación</h2>
                <p class="wn-manual-lead">Gestioná cuentas de candidatos, empresas y administradores, y aplicá suspensiones cuando corresponda.</p>
            </div>
        </div>

        <p>
            La sección <strong>Usuarios</strong> muestra todas las cuentas registradas. Podés buscar por nombre,
            correo o empresa; filtrar por rol, estado y fecha de registro; y usar las pestañas
            <strong>Todos</strong>, <strong>Pendientes</strong> y <strong>Suspendidos</strong>. La tabla indica
            el rol, el estado, la fecha de registro y las acciones disponibles para cada cuenta.
        </p>

        <h3>Estados de una cuenta</h3>
        <div class="wn-manual-grid-2">
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-check-circle"></i> Activo</strong>
                <span>Puede iniciar sesión y usar la plataforma con normalidad.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-hourglass-split"></i> Pendiente</strong>
                <span>Espera aprobación. Puede aprobarse o rechazarse desde la tabla o el detalle.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-slash-circle"></i> Suspendido</strong>
                <span>No puede iniciar sesión. La sanción puede ser temporal o permanente.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-clock-history"></i> Sanción activa</strong>
                <span>Se muestra la fecha de fin de la suspensión temporal o el aviso de ban permanente.</span>
            </div>
        </div>

        <h3>Acciones disponibles</h3>
        <ul>
            <li><strong>Ver detalle:</strong> abre el perfil completo del usuario.</li>
            <li><strong>Suspender:</strong> abre el modal de sanción para elegir temporal, permanente o sin sanción.</li>
            <li><strong>Aprobar:</strong> activa una cuenta pendiente.</li>
            <li><strong>Rechazar:</strong> rechaza una cuenta pendiente.</li>
            <li><strong>Reactivar:</strong> vuelve a activar una cuenta suspendida.</li>
            <li><strong>Revertir sanción:</strong> quita la sanción y reactiva la cuenta.</li>
            <li><strong>Eliminar:</strong> borra la cuenta de forma permanente. Pide confirmación y está disponible en el detalle y en las cuentas suspendidas.</li>
        </ul>

        <p>
            Las acciones cambian según el estado: las cuentas <strong>activas</strong> se pueden suspender;
            las <strong>pendientes</strong>, aprobar o rechazar; y las <strong>suspendidas</strong>, reactivar,
            revertir la sanción o eliminar.
        </p>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/23-admin-usuarios.png') }}"
               class="wn-manual-shot"
               data-caption="Listado de usuarios con filtros por rol, estado y fecha, pestañas rápidas y acciones de moderación.">
                <img src="{{ asset('manual/23-admin-usuarios.png') }}"
                     alt="Listado de usuarios del panel de administración"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Usuarios.</strong> Las pestañas permiten ver rápido las cuentas pendientes y las suspendidas.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>Antes de suspender o eliminar una cuenta, revisá su actividad y los reportes asociados. Una sanción mal aplicada afecta a una persona o empresa real.</div>
        </div>
    </section>

    {{-- 03. DETALLE USUARIO --}}
    <section class="wn-manual-section" id="admin-usuario">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">03</span>
            <div>
                <h2>Detalle de un usuario</h2>
                <p class="wn-manual-lead">Toda la información de la cuenta, su actividad y las acciones administrativas en un solo lugar.</p>
            </div>
        </div>

        <p>
            Desde el listado podés abrir el <strong>detalle de un usuario</strong>. La cabecera muestra su
            nombre, correo, rol, estado y sanción activa. Debajo aparece un resumen de actividad y dos bloques
            con los datos personales y la información de la cuenta. Más abajo se ven la actividad reciente y las
            últimas postulaciones, y al final la <strong>zona peligrosa</strong>.
        </p>

        <h3>Qué revisar antes de actuar</h3>
        <ul>
            <li>El rol y el estado actual de la cuenta.</li>
            <li>La fecha de registro y la última actividad.</li>
            <li>Las postulaciones u ofertas asociadas.</li>
            <li>Los reportes recibidos o enviados, si existen.</li>
            <li>La sanción activa y su fecha de finalización.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/24-admin-usuario.png') }}"
               class="wn-manual-shot"
               data-caption="Detalle de usuario: cabecera con rol y estado, resumen de actividad, datos personales, cuenta, actividad y zona peligrosa.">
                <img src="{{ asset('manual/24-admin-usuario.png') }}"
                     alt="Detalle de un usuario en el panel de administración"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Detalle de usuario.</strong> La información de actividad ayuda a decidir si corresponde una sanción.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout danger">
            <i class="bi bi-exclamation-octagon-fill"></i>
            <div><strong>Eliminar es permanente.</strong> La zona peligrosa borra la cuenta y no se puede deshacer. Usala solo cuando estés seguro y después de revisar el caso.</div>
        </div>
    </section>

    {{-- 04. OFERTAS --}}
    <section class="wn-manual-section" id="admin-ofertas">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">04</span>
            <div>
                <h2>Supervisión de ofertas</h2>
                <p class="wn-manual-lead">Revisá las publicaciones, detectá las reportadas y aplicá acciones de moderación.</p>
            </div>
        </div>

        <p>
            La sección <strong>Ofertas</strong> muestra todas las publicaciones de la plataforma. Podés buscar
            por título, empresa o descripción; filtrar por estado, categoría y fecha de publicación; y usar las
            pestañas <strong>Todas</strong>, <strong>Reportadas</strong>, <strong>Pausadas</strong> y
            <strong>Cerradas</strong>. Cada tarjeta indica el estado, la empresa, las etiquetas, una descripción
            breve, los postulantes, las vistas y las acciones disponibles.
        </p>

        <h3>Acciones de moderación</h3>
        <ul>
            <li><strong>Ver detalle:</strong> abre la oferta completa con sus reportes y métricas.</li>
            <li><strong>Pausar:</strong> oculta la oferta del mapa y detiene las postulaciones.</li>
            <li><strong>Reactivar:</strong> vuelve a publicar una oferta pausada.</li>
            <li><strong>Cerrar:</strong> finaliza la publicación.</li>
            <li><strong>Eliminar:</strong> borra la oferta de forma permanente. Pide confirmación.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/25-admin-ofertas.png') }}"
               class="wn-manual-shot"
               data-caption="Supervisión de ofertas: filtros, pestañas por estado y tarjetas con métricas y acciones de moderación.">
                <img src="{{ asset('manual/25-admin-ofertas.png') }}"
                     alt="Listado de ofertas del panel de administración"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Ofertas.</strong> La pestaña <strong>Reportadas</strong> prioriza las publicaciones que necesitan revisión.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div>Si una oferta tiene reportes activos, primero abrí su detalle y leé los motivos. Pausar es una medida preventiva; eliminar es definitivo.</div>
        </div>
    </section>

    {{-- 05. DETALLE OFERTA --}}
    <section class="wn-manual-section" id="admin-oferta">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">05</span>
            <div>
                <h2>Detalle de una oferta reportada</h2>
                <p class="wn-manual-lead">Evaluá el contenido, los reportes y el historial del empleador antes de sancionar.</p>
            </div>
        </div>

        <p>
            El detalle de la oferta muestra una alerta si tiene reportes activos, la cabecera con el estado y un
            enlace para <strong>ver la oferta pública</strong>. También incluye las métricas, la descripción
            completa, los reportes recibidos, la información de la oferta, los datos del empleador y las
            acciones de moderación.
        </p>

        <h3>Qué incluye</h3>
        <ul>
            <li><strong>Alerta de reportes:</strong> cantidad de reportes activos y accesos para verlos o actuar.</li>
            <li><strong>Métricas:</strong> vistas, postulantes, reportes y días publicada.</li>
            <li><strong>Descripción:</strong> el texto completo que ven los candidatos.</li>
            <li><strong>Reportes recibidos:</strong> motivo, usuario, fecha y descripción de cada denuncia.</li>
            <li><strong>Información de la oferta y del empleador:</strong> datos clave y enlace al detalle de la cuenta del empleador.</li>
            <li><strong>Acciones de moderación:</strong> pausar o eliminar la oferta.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/26-admin-oferta.png') }}"
               class="wn-manual-shot"
               data-caption="Detalle de una oferta reportada: alerta, métricas, descripción, reportes recibidos, empleador y acciones.">
                <img src="{{ asset('manual/26-admin-oferta.png') }}"
                     alt="Detalle de una oferta en el panel de administración"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Detalle de la oferta.</strong> Los reportes y el enlace público permiten evaluar el caso con contexto.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>Verificá si la oferta incumple las normas antes de eliminarla. Si el problema es temporal, pausarla puede ser suficiente mientras se investiga.</div>
        </div>
    </section>

    {{-- 06. REPORTES --}}
    <section class="wn-manual-section" id="admin-reportes">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">06</span>
            <div>
                <h2>Reportes y sanciones</h2>
                <p class="wn-manual-lead">Revisá las denuncias, resolvé cada caso y aplicá la sanción proporcional a la cuenta responsable.</p>
            </div>
        </div>

        <p>
            La sección <strong>Reportes</strong> concentra las denuncias enviadas por los usuarios. Arriba ves
            los contadores por estado. Podés buscar por motivo, usuario u oferta; filtrar por estado y motivo; y
            usar las pestañas <strong>Todos</strong>, <strong>Pendientes</strong>,
            <strong>En revisión</strong>, <strong>Resueltos</strong> y <strong>Archivados</strong>.
        </p>

        <h3>Qué muestra cada reporte</h3>
        <ul>
            <li>El usuario que reportó y la fecha.</li>
            <li>La gravedad, el motivo y el estado.</li>
            <li>La descripción del problema.</li>
            <li>La oferta, la empresa y el código del reporte.</li>
            <li>Quién lo resolvió y cuándo, si ya está resuelto.</li>
            <li>La sanción activa, si corresponde.</li>
        </ul>

        <h3>Acciones sobre un reporte</h3>
        <ul>
            <li><strong>Ver oferta:</strong> abre el detalle de la publicación denunciada.</li>
            <li><strong>Marcar en revisión:</strong> indica que el caso está siendo analizado.</li>
            <li><strong>Resolver:</strong> abre el modal de sanción para elegir temporal, permanente o sin sanción. Al confirmar, el reporte queda resuelto y la cuenta de la empresa se suspende si corresponde.</li>
            <li><strong>Desestimar:</strong> archiva el reporte sin aplicar sanción.</li>
            <li><strong>Revertir:</strong> quita la sanción activa, reactiva la cuenta y deja el reporte visible como resuelto.</li>
        </ul>

        <h3>Opciones del modal de sanción</h3>
        <div class="wn-manual-grid-2">
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-clock-history"></i> Suspensión temporal</strong>
                <span>Elegís la cantidad de días (1, 3, 7, 15, 30, 60 o 90). La cuenta se reactiva automáticamente al vencer el plazo.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-ban"></i> Ban permanente</strong>
                <span>La cuenta queda suspendida hasta que un administrador la revierta.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-check-circle"></i> Sin sanción</strong>
                <span>Resuelve el reporte sin suspender la cuenta. Se usa cuando la denuncia no se confirma o no hay una cuenta vinculada.</span>
            </div>
        </div>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/27-admin-reportes.png') }}"
               class="wn-manual-shot"
               data-caption="Reportes de moderación: estadísticas, filtros, pestañas por estado y tarjetas con acciones para resolver o desestimar.">
                <img src="{{ asset('manual/27-admin-reportes.png') }}"
                     alt="Listado de reportes del panel de administración"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Reportes.</strong> Cada tarjeta muestra la gravedad, el motivo y las acciones disponibles.</span>
            </figcaption>
        </figure>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/27b-admin-sancion.png') }}"
               class="wn-manual-shot"
               data-caption="Modal de sanción: suspensión temporal con cantidad de días, ban permanente o sin sanción.">
                <img src="{{ asset('manual/27b-admin-sancion.png') }}"
                     alt="Modal para aplicar una sanción desde un reporte"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Aplicar sanción.</strong> La misma ventana se usa al suspender una cuenta desde el detalle de usuario.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout danger">
            <i class="bi bi-shield-exclamation"></i>
            <div><strong>Proporcionalidad:</strong> elegí la sanción según la gravedad y la reincidencia. Una suspensión temporal es reversible; un ban permanente requiere una revisión más cuidadosa. Si te equivocás, usá <strong>Revertir</strong>.</div>
        </div>
    </section>

    {{-- 07. MENÚ --}}
    <section class="wn-manual-section" id="admin-menu">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">07</span>
            <div>
                <h2>Menú de usuario y ayuda</h2>
                <p class="wn-manual-lead">El acceso a este manual y al cierre de sesión está en la parte inferior del menú lateral.</p>
            </div>
        </div>

        <p>
            En la esquina inferior del menú lateral (o en la barra inferior en el celular) está tu tarjeta de
            usuario con tu nombre y el rol <strong>Admin</strong>. Al hacer clic se abre el menú con tu correo,
            <strong>Configuración</strong>, <strong>Ayuda</strong> y <strong>Cerrar sesión</strong>. La opción <strong>Ayuda</strong> abre este
            manual en la pestaña <strong>Administración</strong>.
        </p>

        <div class="wn-manual-callout info">
            <i class="bi bi-info-circle-fill"></i>
            <div>El manual de candidato y el de empresa también están disponibles en las pestañas superiores, por si necesitás explicar una funcionalidad a un usuario.</div>
        </div>
    </section>

    {{-- 08. FAQ --}}
    <section class="wn-manual-section wn-manual-faq" id="admin-faq">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step"><i class="bi bi-question-lg"></i></span>
            <div>
                <h2>Preguntas frecuentes de administración</h2>
                <p class="wn-manual-lead">Criterios rápidos para las tareas de moderación más habituales.</p>
            </div>
        </div>

        <details>
            <summary>¿Cómo apruebo una cuenta pendiente?</summary>
            <div class="wn-manual-faq-body">
                <p>En <strong>Usuarios</strong>, filtrá por estado <strong>Pendiente</strong> o abrí el detalle de la cuenta. Usá <strong>Aprobar</strong> para activarla o <strong>Rechazar</strong> si no cumple los requisitos. La acción pide confirmación.</p>
            </div>
        </details>

        <details>
            <summary>¿Cómo suspendo una cuenta?</summary>
            <div class="wn-manual-faq-body">
                <p>Desde el listado de usuarios usá el botón <strong>Suspender</strong>, o desde el detalle del usuario elegí la acción correspondiente. Se abre el modal de sanción: seleccioná temporal (con días), permanente o sin sanción, y confirmá.</p>
            </div>
        </details>

        <details>
            <summary>¿Qué diferencia hay entre resolver y desestimar un reporte?</summary>
            <div class="wn-manual-faq-body">
                <p><strong>Resolver</strong> cierra el caso y permite aplicar una sanción a la cuenta de la empresa. <strong>Desestimar</strong> archiva el reporte sin sanción. En ambos casos el reporte deja de estar pendiente.</p>
            </div>
        </details>

        <details>
            <summary>¿Puedo revertir una sanción?</summary>
            <div class="wn-manual-faq-body">
                <p>Sí. En el reporte resuelto usá <strong>Revertir</strong>, o en el detalle del usuario usá <strong>Revertir sanción</strong>. La cuenta vuelve a estado activo y se limpia la sanción. La acción queda registrada.</p>
            </div>
        </details>

        <details>
            <summary>¿Qué pasa si elimino una oferta reportada?</summary>
            <div class="wn-manual-faq-body">
                <p>La oferta se borra de forma permanente y deja de estar disponible para los candidatos. Los reportes asociados pueden quedar sin oferta vinculada. Si solo querés detener las postulaciones mientras investigás, usá <strong>Pausar</strong>.</p>
            </div>
        </details>

        <details>
            <summary>¿Qué ocurre cuando vence una suspensión temporal?</summary>
            <div class="wn-manual-faq-body">
                <p>La cuenta se reactiva automáticamente al vencer el plazo. El sistema revisa las sanciones vencidas al cargar las secciones de usuarios y reportes, y limpia la sanción activa.</p>
            </div>
        </details>
    </section>

</section>
