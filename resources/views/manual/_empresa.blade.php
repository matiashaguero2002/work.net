{{-- ============================================================
     MANUAL — ROL EMPRESA
     ============================================================ --}}
<section class="wn-manual-panel"
         data-manual-panel="empleador"
         id="manual-panel-empleador"
         role="tabpanel"
         aria-labelledby="manual-tab-empleador"
         @if($defaultRole !== 'empleador') hidden @endif>

    {{-- 01. PANEL --}}
    <section class="wn-manual-section" id="emp-inicio">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">01</span>
            <div>
                <h2>Panel de empresa</h2>
                <p class="wn-manual-lead">El resumen de tu actividad: ofertas activas, postulaciones pendientes, perfil y próximas entrevistas.</p>
            </div>
        </div>

        <p>
            Al iniciar sesión como empresa llegás a tu <strong>panel de inicio</strong>. Arriba ves un saludo con
            el nombre de tu empresa y un resumen de las <strong>ofertas activas</strong> y las
            <strong>postulaciones pendientes de revisión</strong>. Debajo se muestran las tarjetas de
            estadísticas, tus ofertas recientes, los últimos postulantes y el progreso del perfil de empresa.
        </p>

        <div class="wn-manual-grid-2">
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-bar-chart-line"></i> Resumen de actividad</strong>
                <span>Ofertas activas, postulaciones, entrevistas y vistas en un solo lugar.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-briefcase"></i> Ofertas recientes</strong>
                <span>El estado de tus últimas publicaciones y un acceso rápido a su detalle.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-people"></i> Últimos postulantes</strong>
                <span>Los candidatos que se postularon y su porcentaje de compatibilidad.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-graph-up-arrow"></i> Perfil de empresa</strong>
                <span>La lista de datos que faltan para completar el perfil y mejorar la confianza.</span>
            </div>
        </div>

        <h3>Cómo usar el panel</h3>
        <ol class="wn-manual-steps">
            <li>Revisá el resumen superior para saber cuántas ofertas y postulaciones tenés.</li>
            <li>Entrá a <strong>Mis ofertas</strong> para publicar, editar, pausar o cerrar una búsqueda.</li>
            <li>Revisá los <strong>últimos postulantes</strong> y actualizá el estado de cada postulación.</li>
            <li>Completá el <strong>perfil de empresa</strong> para que los candidatos conozcan mejor tu propuesta.</li>
            <li>Consultá las <strong>entrevistas</strong> próximas y las notificaciones.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/13-empresa-dashboard.png') }}"
               class="wn-manual-shot"
               data-caption="Panel de empresa con estadísticas, ofertas recientes, postulantes y progreso del perfil.">
                <img src="{{ asset('manual/13-empresa-dashboard.png') }}"
                     alt="Panel de inicio de una empresa"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Panel de empresa.</strong> Las tarjetas superiores resumen la actividad y los accesos rápidos llevan a las tareas más frecuentes.</span>
            </figcaption>
        </figure>
    </section>

    {{-- 02. MI EMPRESA --}}
    <section class="wn-manual-section" id="emp-empresa">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">02</span>
            <div>
                <h2>Mi empresa: identidad y sede</h2>
                <p class="wn-manual-lead">La carta de presentación de tu empresa y la ubicación que se usará en las ofertas y entrevistas.</p>
            </div>
        </div>

        <p>
            En <strong>Mi empresa</strong> administrás la información pública de tu empresa. La descripción
            aparece debajo del nombre, junto al logo y al banner. Más abajo están los
            <strong>datos institucionales</strong>, el <strong>contacto</strong> y la
            <strong>ubicación de la sede</strong>. La barra de progreso te indica qué datos faltan para
            completar el perfil.
        </p>

        <h3>Qué podés editar</h3>
        <ul>
            <li><strong>Nombre visible:</strong> el nombre que ven los candidatos.</li>
            <li><strong>RUC, sitio web y ubicación declarada.</strong></li>
            <li><strong>Email de contacto y teléfono.</strong> El email también es el correo de acceso a Work.net.</li>
            <li><strong>Descripción:</strong> se muestra debajo del nombre de la empresa.</li>
            <li><strong>Logo:</strong> imagen cuadrada JPG, PNG o WebP de hasta 2 MB. Se usa en el perfil y en tus ofertas.</li>
            <li><strong>Banner:</strong> imagen panorámica JPG, PNG o WebP de hasta 5 MB. Se usa como fondo del perfil y como imagen de tus ofertas en el mapa.</li>
            <li><strong>Sede:</strong> nombre, teléfono, dirección, ciudad, horario, latitud y longitud, con búsqueda de dirección y marcador arrastrable en el mapa.</li>
        </ul>

        <h3>Cómo cambiar el logo o el banner</h3>
        <ol class="wn-manual-steps">
            <li>Entrá a <strong>Mi empresa</strong> desde el menú lateral.</li>
            <li>Hacé clic en el ícono de cámara del logo o en <strong>Cambiar banner</strong> sobre la portada.</li>
            <li>Elegí una imagen desde tu equipo y confirmá la carga.</li>
            <li>Si querés quitarla, usá <strong>Quitar logo actual</strong> o <strong>Quitar banner actual</strong>.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/21-empresa-perfil.png') }}"
               class="wn-manual-shot"
               data-caption="Perfil de empresa: banner, logo, descripción, datos institucionales, contacto y ubicación de la sede.">
                <img src="{{ asset('manual/21-empresa-perfil.png') }}"
                     alt="Perfil de empresa con banner, logo y datos"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Mi empresa.</strong> El banner y el logo son la primera impresión que reciben los candidatos.</span>
            </figcaption>
        </figure>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/21b-empresa-banner.png') }}"
               class="wn-manual-shot"
               data-caption="Ventana para cargar o reemplazar el banner de la empresa (JPG, PNG o WebP hasta 5 MB).">
                <img src="{{ asset('manual/21b-empresa-banner.png') }}"
                     alt="Modal para cargar el banner de la empresa"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Banner de la empresa.</strong> La imagen se usa como portada del perfil y como imagen de las ofertas en el mapa.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout warning">
            <i class="bi bi-geo-alt-fill"></i>
            <div>
                <strong>Geovalla de Encarnación:</strong> la sede y todas las ofertas deben estar dentro del
                límite de la ciudad. Si el marcador queda fuera, la plataforma muestra una advertencia y no
                permite guardar la ubicación. Las entrevistas presenciales se realizan en esta sede.
            </div>
        </div>
    </section>

    {{-- 03. PUBLICAR OFERTA --}}
    <section class="wn-manual-section" id="emp-publicar">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">03</span>
            <div>
                <h2>Publicar una oferta</h2>
                <p class="wn-manual-lead">Cargá el puesto, las condiciones, los requisitos y los beneficios en un formulario guiado por secciones.</p>
            </div>
        </div>

        <p>
            Para publicar una oferta entrá a <strong>Mis ofertas</strong> y presioná
            <strong>Publicar nueva oferta</strong>. El formulario se divide en cuatro secciones. Los campos
            marcados con asterisco son obligatorios. La ubicación no se carga acá: la oferta usa la sede
            registrada en <strong>Mi empresa</strong>.
        </p>

        <h3>Secciones del formulario</h3>
        <div class="wn-manual-grid-2">
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-briefcase"></i> Información del puesto</strong>
                <span>Título, área laboral, nivel (Junior, Semi-Senior, Senior, Lead) y descripción de al menos 100 caracteres.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-laptop"></i> Modalidad y contratación</strong>
                <span>Presencial, remoto o híbrido; tipo de contrato; jornada; fecha límite y remuneración mínima y máxima.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-list-check"></i> Requisitos y habilidades</strong>
                <span>Experiencia requerida, formación académica, habilidades técnicas separadas por comas y habilidades blandas.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-star"></i> Beneficios adicionales</strong>
                <span>Seguro médico, capacitaciones, horario flexible, almuerzo, transporte, bonos y home office.</span>
            </div>
        </div>

        <h3>Cómo publicar</h3>
        <ol class="wn-manual-steps">
            <li>Completá el título, el área, el nivel y una descripción clara del puesto.</li>
            <li>Elegí la modalidad, el tipo de contrato, la jornada y la fecha límite.</li>
            <li>Si querés, indicá el rango salarial en guaraníes.</li>
            <li>Describí la experiencia y las habilidades que buscás. Separá las habilidades técnicas con comas.</li>
            <li>Marcá los beneficios que aplican. La ubicación se toma automáticamente de tu sede.</li>
            <li>Revisá todo y presioná <strong>Publicar oferta</strong>. La oferta aparece en el mapa y en <strong>Mis ofertas</strong>.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/15-empresa-crear-oferta.png') }}"
               class="wn-manual-shot"
               data-caption="Formulario de publicación de oferta: información del puesto, modalidad, requisitos y beneficios.">
                <img src="{{ asset('manual/15-empresa-crear-oferta.png') }}"
                     alt="Formulario para crear una oferta de empleo"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Nueva oferta.</strong> Las secciones agrupan la información para que el candidato encuentre rápido lo que busca.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div><strong>Una buena oferta se lee rápido:</strong> usá un título específico, una descripción con tareas concretas y un rango salarial realista. Los beneficios marcados se muestran como chips en el detalle.</div>
        </div>
    </section>

    {{-- 04. MIS OFERTAS --}}
    <section class="wn-manual-section" id="emp-ofertas">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">04</span>
            <div>
                <h2>Mis ofertas: estado y acciones</h2>
                <p class="wn-manual-lead">Administrá todas tus publicaciones: activas, pausadas y cerradas.</p>
            </div>
        </div>

        <p>
            <strong>Mis ofertas</strong> muestra todas las búsquedas que publicaste. Arriba ves el total y la
            cantidad por estado. Las pestañas <strong>Todas</strong>, <strong>Activas</strong>,
            <strong>Pausadas</strong> y <strong>Cerradas</strong> filtran la lista; el buscador y el orden te
            ayudan a encontrar una oferta por título, área, postulantes o fecha.
        </p>

        <h3>Qué significa cada estado</h3>
        <div class="wn-manual-grid-2">
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-play-circle"></i> Activa</strong>
                <span>Se muestra en el mapa, recibe postulaciones y permite editar, pausar o cerrar.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-pause-circle"></i> Pausada</strong>
                <span>Deja de aparecer en el mapa y no acepta postulaciones. Podés reactivarla cuando quieras.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-check-circle"></i> Cerrada</strong>
                <span>Finalizó y no vuelve a mostrarse. Podés ver el detalle o duplicarla para crear una nueva oferta.</span>
            </div>
        </div>

        <h3>Acciones disponibles</h3>
        <ul>
            <li><strong>Ver detalle:</strong> abre la oferta completa con sus métricas y postulantes recientes.</li>
            <li><strong>Postulantes:</strong> lleva al listado filtrado por esa oferta.</li>
            <li><strong>Editar:</strong> modifica los datos de la oferta.</li>
            <li><strong>Pausar:</strong> oculta la oferta temporalmente. Pide confirmación.</li>
            <li><strong>Cerrar:</strong> finaliza la búsqueda. Pide confirmación y no se puede deshacer.</li>
            <li><strong>Reactivar:</strong> vuelve a publicar una oferta pausada.</li>
            <li><strong>Duplicar:</strong> crea una copia activa de una oferta cerrada.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/14-empresa-ofertas.png') }}"
               class="wn-manual-shot"
               data-caption="Mis ofertas: pestañas por estado, buscador, orden y tarjetas con postulantes, vistas y días restantes.">
                <img src="{{ asset('manual/14-empresa-ofertas.png') }}"
                     alt="Listado de ofertas de la empresa con estados y acciones"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Mis ofertas.</strong> Cada tarjeta muestra el estado, las métricas y las acciones disponibles.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><strong>Pausar no es lo mismo que cerrar:</strong> si solo necesitás hacer una pausa, usá <strong>Pausar</strong>. Cerrar finaliza la búsqueda y no se puede revertir.</div>
        </div>
    </section>

    {{-- 05. DETALLE DE OFERTA --}}
    <section class="wn-manual-section" id="emp-detalle">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">05</span>
            <div>
                <h2>Detalle de una oferta</h2>
                <p class="wn-manual-lead">Revisá cómo se ve la oferta, sus métricas y los candidatos que ya se postularon.</p>
            </div>
        </div>

        <p>
            Desde <strong>Mis ofertas</strong> podés abrir el detalle de cualquier publicación. La parte
            superior muestra el logo, el título, la empresa, el estado y las acciones para editar, pausar o
            cerrar. El cuerpo incluye la descripción, los requisitos, los beneficios y la ubicación en el mapa.
            En el lateral encontrás las métricas (vistas y postulantes) y los postulantes recientes.
        </p>

        <h3>Qué revisar</h3>
        <ul>
            <li>Que el título, la descripción y los requisitos se lean bien.</li>
            <li>Que la ubicación en el mapa sea la sede correcta.</li>
            <li>La cantidad de vistas frente a la cantidad de postulantes.</li>
            <li>Los candidatos recientes y su porcentaje de compatibilidad.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/16-empresa-detalle-oferta.png') }}"
               class="wn-manual-shot"
               data-caption="Detalle de una oferta de la empresa con acciones, descripción, requisitos, beneficios, ubicación y métricas.">
                <img src="{{ asset('manual/16-empresa-detalle-oferta.png') }}"
                     alt="Detalle de una oferta publicada por la empresa"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Detalle de la oferta.</strong> Sirve para controlar el rendimiento de la publicación y revisar candidatos.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout info">
            <i class="bi bi-info-circle-fill"></i>
            <div>Si una oferta recibe muchas vistas pero pocas postulaciones, probá ajustar el título, el rango salarial o los requisitos. También podés pausarla y publicar una versión mejorada.</div>
        </div>
    </section>

    {{-- 06. POSTULANTES --}}
    <section class="wn-manual-section" id="emp-postulantes">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">06</span>
            <div>
                <h2>Postulantes</h2>
                <p class="wn-manual-lead">Todas las candidaturas recibidas, con su estado, sus habilidades y su compatibilidad con la oferta.</p>
            </div>
        </div>

        <p>
            La sección <strong>Postulantes</strong> reúne las candidaturas de todas tus ofertas. Arriba ves el
            total y la cantidad por estado; las pestañas <strong>Todas</strong>, <strong>Registradas</strong>,
            <strong>En revisión</strong>, <strong>Entrevistas</strong> y <strong>Rechazadas</strong> filtran la
            lista. Podés buscar por nombre, oferta o habilidad y ordenar por fecha, mejor match, nombre u oferta.
        </p>

        <h3>Qué muestra cada tarjeta</h3>
        <ul>
            <li>El nombre del candidato y la oferta a la que se postuló.</li>
            <li>Datos de contacto y experiencia resumida.</li>
            <li>Sus habilidades principales.</li>
            <li>El estado de la postulación y el porcentaje de match.</li>
            <li>Acciones para <strong>Ver perfil</strong> y descargar el <strong>CV</strong> si está cargado.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/17-empresa-postulantes.png') }}"
               class="wn-manual-shot"
               data-caption="Listado de postulantes con pestañas por estado, búsqueda, orden, habilidades y porcentaje de match.">
                <img src="{{ asset('manual/17-empresa-postulantes.png') }}"
                     alt="Listado de postulantes de la empresa"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Postulantes.</strong> El match y las habilidades ayudan a priorizar las candidaturas.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div><strong>Filtrá por oferta:</strong> desde la tarjeta de una oferta en <strong>Mis ofertas</strong>, el botón <strong>Postulantes</strong> abre este listado solo con los candidatos de esa búsqueda.</div>
        </div>
    </section>

    {{-- 07. DETALLE POSTULANTE --}}
    <section class="wn-manual-section" id="emp-postulante">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">07</span>
            <div>
                <h2>Perfil del postulante</h2>
                <p class="wn-manual-lead">Conocé al candidato, descargá su CV y avanzá con las acciones del proceso.</p>
            </div>
        </div>

        <p>
            Al presionar <strong>Ver perfil</strong> se abre el detalle del postulante. Ahí ves su presentación,
            experiencia, formación, habilidades, idiomas y CV. En el lateral aparece el
            <strong>match con la oferta</strong>. Al abrir el perfil, la postulación pasa automáticamente de
            <strong>Registrada</strong> a <strong>En revisión</strong>.
        </p>

        <h3>Cómo gestionar la postulación</h3>
        <ol class="wn-manual-steps">
            <li>Revisá el perfil, la experiencia y el CV del candidato. Al abrirlo, la postulación pasa a <strong>En revisión</strong>.</li>
            <li>Para agendar el encuentro, presioná <strong>Convocar a entrevista</strong>. La postulación pasa a <strong>Entrevista</strong>.</li>
            <li>Si decidís no continuar, presioná <strong>Rechazar</strong> y confirmá. La postulación queda <strong>Rechazada</strong> y el candidato recibe una notificación.</li>
            <li>Una postulación rechazada o retirada queda cerrada y ya no muestra estas acciones.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/18-empresa-postulante.png') }}"
               class="wn-manual-shot"
               data-caption="Detalle del postulante: perfil, experiencia, habilidades, CV y match con la oferta.">
                <img src="{{ asset('manual/18-empresa-postulante.png') }}"
                     alt="Detalle de un postulante con su perfil y match con la oferta"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Perfil del postulante.</strong> Desde acá podés convocar a entrevista o rechazar la postulación; el estado avanza solo con esas acciones.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout info">
            <i class="bi bi-info-circle-fill"></i>
            <div><strong>El estado es automático:</strong> abrir el perfil lo pasa a <strong>En revisión</strong>; convocar a entrevista lo pasa a <strong>Entrevista</strong>; rechazar lo cierra como <strong>Rechazada</strong>. El candidato lo ve en <strong>Mis postulaciones</strong>.</div>
        </div>
    </section>

    {{-- 08. CONVOCAR --}}
    <section class="wn-manual-section" id="emp-convocar">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">08</span>
            <div>
                <h2>Convocar a una entrevista</h2>
                <p class="wn-manual-lead">Agendá el encuentro y enviá al candidato todos los detalles en una sola notificación.</p>
            </div>
        </div>

        <p>
            Desde el perfil de un postulante, presioná <strong>Convocar a entrevista</strong>. El formulario
            muestra primero los datos del candidato y después te pide la fecha, la hora, la duración y la
            modalidad. Si elegís <strong>Videollamada</strong>, tenés que pegar el enlace; si elegís
            <strong>Presencial</strong>, la entrevista se realiza en la sede registrada en
            <strong>Mi empresa</strong>.
        </p>

        <h3>Campos del formulario</h3>
        <ul>
            <li><strong>Fecha:</strong> no se pueden elegir fechas anteriores a hoy.</li>
            <li><strong>Hora de inicio.</strong></li>
            <li><strong>Duración:</strong> 30, 45, 60, 90 o 120 minutos.</li>
            <li><strong>Modalidad:</strong> presencial o videollamada.</li>
            <li><strong>Enlace:</strong> obligatorio si elegís videollamada.</li>
            <li><strong>Mensaje para el candidato:</strong> texto opcional con indicaciones para el encuentro.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/20-empresa-convocar.png') }}"
               class="wn-manual-shot"
               data-caption="Formulario para convocar a una entrevista: fecha, hora, duración, modalidad, enlace y notas.">
                <img src="{{ asset('manual/20-empresa-convocar.png') }}"
                     alt="Formulario de convocatoria a entrevista"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Convocar a entrevista.</strong> Al enviar, el candidato recibe la fecha, la modalidad, la ubicación o el enlace y tus notas.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div>Usá el mensaje para el candidato para indicar con quién será la entrevista, qué documentación llevar o cómo ingresar a la videollamada. El candidato lo verá en su tarjeta de entrevista.</div>
        </div>
    </section>

    {{-- 09. ENTREVISTAS --}}
    <section class="wn-manual-section" id="emp-entrevistas">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">09</span>
            <div>
                <h2>Entrevistas</h2>
                <p class="wn-manual-lead">Seguí las entrevistas pendientes, reprogramá horarios y revisá las realizadas o canceladas.</p>
            </div>
        </div>

        <p>
            La sección <strong>Entrevistas</strong> reúne las convocatorias que agendaste. Arriba ves las
            estadísticas por estado y el resumen por modalidad. Podés buscar por candidato u oferta, filtrar
            por estado, modalidad o fecha, y ordenar la lista. Cada tarjeta muestra el candidato, la oferta, la
            fecha y hora, la modalidad y las acciones disponibles.
        </p>

        <h3>Acciones sobre una entrevista</h3>
        <ul>
            <li><strong>Ver candidato:</strong> abre el perfil del postulante.</li>
            <li><strong>Reprogramar:</strong> abre la ventana para proponer una nueva fecha y hora. La propuesta queda en el historial y el candidato recibe una notificación.</li>
            <li><strong>Cancelar:</strong> cancela la entrevista y notifica al candidato. Pide confirmación.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/19-empresa-entrevistas.png') }}"
               class="wn-manual-shot"
               data-caption="Entrevistas de la empresa: estadísticas, filtros, resumen por modalidad y tarjetas con acciones.">
                <img src="{{ asset('manual/19-empresa-entrevistas.png') }}"
                     alt="Listado de entrevistas de la empresa"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Entrevistas.</strong> Las tarjetas permiten ver al candidato, reprogramar o cancelar.</span>
            </figcaption>
        </figure>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/19b-empresa-reprogramar.png') }}"
               class="wn-manual-shot"
               data-caption="Ventana para reprogramar una entrevista: nueva fecha, hora, mensaje e historial de propuestas.">
                <img src="{{ asset('manual/19b-empresa-reprogramar.png') }}"
                     alt="Modal para reprogramar una entrevista desde la empresa"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Reprogramar entrevista.</strong> La propuesta y las respuestas quedan registradas en el historial.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout info">
            <i class="bi bi-info-circle-fill"></i>
            <div>Si el candidato propone un nuevo horario, vas a ver la propuesta en el historial de la entrevista y recibirás una notificación. Respondé desde la misma ventana para mantener el acuerdo claro.</div>
        </div>
    </section>

    {{-- 10. NOTIFICACIONES --}}
    <section class="wn-manual-section" id="emp-notificaciones">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">10</span>
            <div>
                <h2>Notificaciones</h2>
                <p class="wn-manual-lead">Enterate de las nuevas postulaciones, respuestas de candidatos y cambios en tus entrevistas.</p>
            </div>
        </div>

        <p>
            La campana del menú lateral y la sección <strong>Notificaciones</strong> te avisan cuando un
            candidato se postula, acepta o propone un cambio de horario, o cuando hay una novedad en tus
            ofertas. El número rojo indica las notificaciones sin leer.
        </p>

        <h3>Qué podés hacer</h3>
        <ul>
            <li>Filtrar por <strong>Todas</strong>, <strong>Sin leer</strong>, <strong>Postulaciones</strong>, <strong>Entrevistas</strong> u <strong>Ofertas</strong>.</li>
            <li>Abrir la pantalla relacionada haciendo clic en la notificación.</li>
            <li>Marcar una notificación como leída o usar <strong>Marcar todas como leídas</strong>.</li>
            <li>Eliminar las notificaciones que ya no necesitás.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/21c-empresa-notificaciones.png') }}"
               class="wn-manual-shot"
               data-caption="Notificaciones de la empresa con pestañas, contador de no leídas y acciones de lectura.">
                <img src="{{ asset('manual/21c-empresa-notificaciones.png') }}"
                     alt="Página de notificaciones de la empresa"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Notificaciones.</strong> Mantenete al día con las postulaciones y los cambios de horario.</span>
            </figcaption>
        </figure>
    </section>

    {{-- 11. MENÚ --}}
    <section class="wn-manual-section" id="emp-menu">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">11</span>
            <div>
                <h2>Menú de usuario y ayuda</h2>
                <p class="wn-manual-lead">Tu cuenta, el acceso a Mi empresa y este manual están en la parte inferior del menú lateral.</p>
            </div>
        </div>

        <p>
            En la esquina inferior del menú lateral (o en la barra inferior en el celular) está tu tarjeta de
            usuario con el nombre de la empresa y el rol. Al hacer clic se abre el menú con el nombre y el
            correo de la cuenta, <strong>Mi empresa</strong>, <strong>Configuración</strong>,
            <strong>Ayuda</strong> y <strong>Cerrar sesión</strong>. La opción
            <strong>Ayuda</strong> abre este manual en la pestaña <strong>Empresa</strong>.
        </p>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div>Si cambiás de rol o necesitás consultar el manual de candidato o administración, usá las pestañas superiores del manual.</div>
        </div>
    </section>

    {{-- 12. FAQ --}}
    <section class="wn-manual-section wn-manual-faq" id="emp-faq">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step"><i class="bi bi-question-lg"></i></span>
            <div>
                <h2>Preguntas frecuentes de la empresa</h2>
                <p class="wn-manual-lead">Respuestas rápidas para las dudas más comunes al publicar y gestionar ofertas.</p>
            </div>
        </div>

        <details>
            <summary>¿Por qué no puedo publicar una oferta?</summary>
            <div class="wn-manual-faq-body">
                <p>Revisá que todos los campos obligatorios estén completos, que la descripción tenga al menos 100 caracteres y que la sede esté cargada dentro de Encarnación. Si tu cuenta está pendiente o suspendida, tampoco vas a poder publicar.</p>
            </div>
        </details>

        <details>
            <summary>¿Por qué mi oferta no aparece en el mapa?</summary>
            <div class="wn-manual-faq-body">
                <p>Puede estar pausada o cerrada, o haber alcanzado su fecha límite. También revisá que la sede tenga una ubicación válida dentro de la geovalla de Encarnación. Si está activa, aparece en el mapa con el banner de la empresa como imagen.</p>
            </div>
        </details>

        <details>
            <summary>¿Puedo editar una oferta que ya tiene postulantes?</summary>
            <div class="wn-manual-faq-body">
                <p>Sí. Podés actualizar el título, la descripción, los requisitos, el salario o la fecha límite. Los cambios se reflejan en la oferta que ven los candidatos; las postulaciones recibidas se conservan.</p>
            </div>
        </details>

        <details>
            <summary>¿Qué pasa cuando rechazo a un candidato?</summary>
            <div class="wn-manual-faq-body">
                <p>La postulación cambia a <strong>Rechazada</strong> y el candidato recibe una notificación. El historial queda disponible para vos, pero el proceso de esa candidatura se considera finalizado.</p>
            </div>
        </details>

        <details>
            <summary>¿Dónde se realiza una entrevista presencial?</summary>
            <div class="wn-manual-faq-body">
                <p>Siempre en la sede registrada en <strong>Mi empresa</strong>. Por eso es importante mantener la dirección, la ciudad y el horario actualizados. Para videollamadas, el enlace se envía en la convocatoria.</p>
            </div>
        </details>

        <details>
            <summary>¿Puedo cambiar el horario de una entrevista?</summary>
            <div class="wn-manual-faq-body">
                <p>Sí. Desde <strong>Entrevistas</strong> usá <strong>Reprogramar</strong>, elegí una nueva fecha y hora y enviá la propuesta. El candidato recibe una notificación y la respuesta queda registrada en el historial.</p>
            </div>
        </details>
    </section>

</section>
