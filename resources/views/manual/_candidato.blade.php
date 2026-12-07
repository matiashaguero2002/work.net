{{-- ============================================================
     MANUAL — ROL CANDIDATO
     ============================================================ --}}
<section class="wn-manual-panel"
         data-manual-panel="candidato"
         id="manual-panel-candidato"
         role="tabpanel"
         aria-labelledby="manual-tab-candidato"
         @if($defaultRole !== 'candidato') hidden @endif>

    {{-- 01. PANEL DE INICIO --}}
    <section class="wn-manual-section" id="cand-inicio">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">01</span>
            <div>
                <h2>Tu panel de inicio</h2>
                <p class="wn-manual-lead">El resumen diario de tu búsqueda laboral: novedades, ofertas recomendadas, postulaciones y entrevistas.</p>
            </div>
        </div>

        <p>
            Al iniciar sesión como candidato llegás a tu <strong>panel de inicio</strong>. Es la pantalla que
            concentra lo más importante de tu actividad para que no tengas que buscar cada cosa por separado.
            Arriba vas a ver un saludo con la cantidad de <strong>ofertas nuevas</strong> y
            <strong>entrevistas programadas</strong>; debajo, las tarjetas de estadísticas, las ofertas
            recomendadas según tu perfil y el estado de tus postulaciones.
        </p>

        <div class="wn-manual-grid-2">
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-bar-chart-line"></i> Resumen de actividad</strong>
                <span>Postulaciones enviadas, en revisión, entrevistas y ofertas guardadas en un solo vistazo.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-stars"></i> Ofertas recomendadas</strong>
                <span>Ofertas ordenadas por afinidad con tu perfil, con los motivos del match explicados.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-send-check"></i> Postulaciones recientes</strong>
                <span>El estado actualizado de las últimas ofertas a las que te postulaste.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-calendar-check"></i> Perfil y entrevistas</strong>
                <span>El progreso de tu perfil y los próximos encuentros con las empresas.</span>
            </div>
        </div>

        <h3>Cómo usar el panel</h3>
        <ol class="wn-manual-steps">
            <li>Revisá el saludo superior para saber cuántas ofertas nuevas y entrevistas tenés.</li>
            <li>Usá las tarjetas de estadísticas para entrar rápido a <strong>Postulaciones</strong>, <strong>Entrevistas</strong> o <strong>Guardadas</strong>.</li>
            <li>Recorré las <strong>ofertas recomendadas</strong>: el porcentaje de afinidad y los motivos te ayudan a decidir dónde postularte.</li>
            <li>Si tu perfil está incompleto, seguí la lista de progreso y completá los datos que faltan.</li>
            <li>Hacé clic en una oferta o en una postulación para abrir su detalle.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/04-candidato-dashboard.png') }}"
               class="wn-manual-shot"
               data-caption="Panel de inicio del candidato: resumen, estadísticas, ofertas recomendadas y postulaciones recientes.">
                <img src="{{ asset('manual/04-candidato-dashboard.png') }}"
                     alt="Panel de inicio del candidato con estadísticas y ofertas recomendadas"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Panel de inicio.</strong> Las tarjetas superiores resumen tu actividad y las ofertas recomendadas muestran la afinidad con tu perfil.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div><strong>Consejo:</strong> cuanto más completo esté tu perfil, mejores serán las ofertas recomendadas y el porcentaje de afinidad que veas.</div>
        </div>
    </section>

    {{-- 02. MAPA --}}
    <section class="wn-manual-section" id="cand-mapa">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">02</span>
            <div>
                <h2>Buscar ofertas en el mapa</h2>
                <p class="wn-manual-lead">Explorá las ofertas activas de Encarnación, filtrá por lo que buscás y abrí cada publicación desde el mapa.</p>
            </div>
        </div>

        <p>
            La sección <strong>Buscar ofertas</strong> muestra un mapa interactivo de Encarnación con las
            empresas que tienen ofertas activas. Cada marcador representa una empresa y, si tiene varias
            ofertas, muestra un número. Al hacer clic en un marcador aparece un resumen de la oferta con dos
            acciones: <strong>Ver más</strong> para abrir el detalle completo y <strong>Postularme</strong>
            para enviar tu candidatura.
        </p>

        <h3>Filtros disponibles</h3>
        <ul>
            <li><strong>Buscar:</strong> cargo, empresa o palabra clave.</li>
            <li><strong>Modalidad:</strong> presencial, remoto o híbrido.</li>
            <li><strong>Tipo de contrato:</strong> tiempo completo, medio tiempo, pasantía, temporal.</li>
            <li><strong>Salario mínimo:</strong> oculta las ofertas por debajo del monto que indiques.</li>
            <li><strong>Distancia máxima:</strong> usa tu ubicación para limitar los resultados. El radio se ajusta entre 0,5 km y 10 km, pensado para el ejido de Encarnación.</li>
        </ul>

        <h3>Cómo buscar y postularte desde el mapa</h3>
        <ol class="wn-manual-steps">
            <li>Entrá a <strong>Buscar ofertas</strong> desde el menú lateral.</li>
            <li>Abrí el panel de <strong>Filtros</strong> y elegí modalidad, contrato, salario o distancia.</li>
            <li>Presioná <strong>Aplicar filtros</strong>. El contador superior se actualiza con las ofertas que coinciden.</li>
            <li>Hacé clic en un marcador para ver el resumen de la empresa y la oferta.</li>
            <li>Elegí <strong>Ver más</strong> para leer todos los detalles o <strong>Postularme</strong> para enviar tu candidatura.</li>
            <li>Usá <strong>Limpiar</strong> para borrar los filtros y volver a ver todas las ofertas.</li>
        </ol>

        <h3>Si tu equipo no tiene GPS</h3>
        <p>
            Al lado del panel de filtros tenés el botón de <strong>ubicación manual</strong>, con el ícono de
            flecha. Presionalo y después hacé clic en el punto del mapa donde estás. El marcador azul de tu
            ubicación se coloca ahí y podés arrastrarlo para ajustarlo. Así el filtro de distancia funciona
            aunque la computadora o el teléfono no tengan GPS o el navegador no te dé permiso de ubicación.
        </p>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/05-candidato-mapa.png') }}"
               class="wn-manual-shot"
               data-caption="Mapa de ofertas de Encarnación con filtros laterales, el botón de ubicación manual y marcadores por empresa.">
                <img src="{{ asset('manual/05-candidato-mapa.png') }}"
                     alt="Mapa interactivo de ofertas de Encarnación con filtros y botón de ubicación manual"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Mapa de ofertas.</strong> El panel de filtros se puede plegar, el botón con flecha coloca tu ubicación sin GPS y los marcadores muestran las empresas con ofertas activas.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout warning">
            <i class="bi bi-geo-alt-fill"></i>
            <div>
                <strong>Ubicación y geovalla:</strong> el mapa está limitado estrictamente al ejido de Encarnación.
                Si rechazás el permiso de ubicación o tu equipo no tiene GPS, usá el botón de ubicación manual para
                colocar el marcador en el mapa. Las ofertas siempre se publican en la sede declarada por la empresa.
            </div>
        </div>
    </section>

    {{-- 03. DETALLE DE OFERTA --}}
    <section class="wn-manual-section" id="cand-oferta">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">03</span>
            <div>
                <h2>Detalle de una oferta</h2>
                <p class="wn-manual-lead">Toda la información del puesto, la empresa y los beneficios antes de decidir tu postulación.</p>
            </div>
        </div>

        <p>
            El detalle de la oferta se abre como una ventana sobre el mapa. Arriba aparece la imagen de portada
            (el banner de la empresa), el logo, el nombre de la empresa, el título del puesto y las etiquetas de
            ubicación, modalidad y contrato. Más abajo encontrás la descripción, los requisitos, los datos
            clave y los beneficios.
        </p>

        <h3>Qué podés hacer desde el detalle</h3>
        <ul>
            <li><strong>Reportar:</strong> avisar a la administración si la oferta parece sospechosa o inapropiada.</li>
            <li><strong>Guardar:</strong> marcarla para revisarla después. El botón cambia a <strong>Guardada</strong>.</li>
            <li><strong>Navegar entre ofertas:</strong> las flechas laterales te permiten pasar a otras ofertas de la misma empresa.</li>
            <li><strong>Postularte:</strong> enviar tu perfil y CV a la empresa con un solo clic.</li>
            <li><strong>Cerrar:</strong> volver al mapa sin perder los filtros aplicados.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/06-candidato-oferta.png') }}"
               class="wn-manual-shot"
               data-caption="Detalle completo de una oferta: portada, empresa, descripción, requisitos, información y botones de acción.">
                <img src="{{ asset('manual/06-candidato-oferta.png') }}"
                     alt="Ventana de detalle de una oferta con descripción y requisitos"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Detalle de la oferta.</strong> Desde aquí podés reportar, guardar, recorrer otras ofertas de la empresa o postularte.</span>
            </figcaption>
        </figure>

        <h3>Cómo reportar una oferta</h3>
        <ol class="wn-manual-steps">
            <li>Abrí el detalle de la oferta y presioná el botón de <strong>reporte</strong> (el ícono de bandera).</li>
            <li>Elegí el <strong>tipo de reporte</strong> que mejor describa el problema.</li>
            <li>Escribí el <strong>motivo</strong> con la mayor cantidad de detalles posible: qué viste, por qué te parece sospechoso o inapropiado.</li>
            <li>Presioná <strong>Enviar reporte</strong>. La administración recibe la denuncia y la revisa.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/06b-candidato-reportar.png') }}"
               class="wn-manual-shot"
               data-caption="Ventana para reportar una oferta: tipo de reporte, motivo y aviso de confidencialidad para el empleador.">
                <img src="{{ asset('manual/06b-candidato-reportar.png') }}"
                     alt="Modal para reportar una oferta con tipo de reporte y motivo"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Reportar una oferta.</strong> Tu identidad queda oculta para el empleador; la administración es quien evalúa el caso.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout info">
            <i class="bi bi-info-circle-fill"></i>
            <div><strong>Importante:</strong> la ubicación de la oferta es la sede registrada por la empresa. No es una dirección que el candidato pueda cambiar; si tenés dudas, consultá con la empresa durante la entrevista.</div>
        </div>
    </section>

    {{-- 04. GUARDADAS --}}
    <section class="wn-manual-section" id="cand-guardadas">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">04</span>
            <div>
                <h2>Guardar ofertas para después</h2>
                <p class="wn-manual-lead">Armá tu lista de favoritas y compará con calma antes de postularte.</p>
            </div>
        </div>

        <p>
            Guardar una oferta es una forma de marcarla sin postularte todavía. Podés hacerlo desde el resumen
            del mapa o desde el detalle de la oferta con el botón <strong>Guardar</strong>. Cuando la guardás,
            el botón cambia a <strong>Guardada</strong> y la oferta aparece en la sección
            <strong>Guardadas</strong> del menú lateral.
        </p>

        <h3>Qué encontrás en Guardadas</h3>
        <ul>
            <li>El total de ofertas guardadas y la fecha en que las guardaste.</li>
            <li>Un buscador para filtrar por cargo, empresa o palabra clave.</li>
            <li>Orden por más recientes, más antiguas, mejor salario o empresa de la A a la Z.</li>
            <li>Acciones para ver la oferta en el mapa, postularte, retirar la postulación o quitar la oferta de la lista.</li>
        </ul>

        <h3>Cómo guardar y quitar una oferta</h3>
        <ol class="wn-manual-steps">
            <li>Abrí una oferta desde el mapa.</li>
            <li>Presioná <strong>Guardar</strong>. Vas a ver el cambio a <strong>Guardada</strong>.</li>
            <li>Entrá a <strong>Guardadas</strong> desde el menú lateral para ver tu lista.</li>
            <li>Para quitarla, usá el botón de la equis en la tarjeta y confirmá la acción.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/07-candidato-guardadas.png') }}"
               class="wn-manual-shot"
               data-caption="Lista de ofertas guardadas con buscador, orden y acciones para postularse o quitar la oferta.">
                <img src="{{ asset('manual/07-candidato-guardadas.png') }}"
                     alt="Página de ofertas guardadas con una oferta y acciones"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Ofertas guardadas.</strong> Podés buscar, ordenar y postularte sin volver al mapa.</span>
            </figcaption>
        </figure>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/07b-candidato-guardadas-vacio.png') }}"
               class="wn-manual-shot"
               data-caption="Estado vacío de Guardadas: invita a explorar el mapa cuando todavía no hay ofertas guardadas.">
                <img src="{{ asset('manual/07b-candidato-guardadas-vacio.png') }}"
                     alt="Estado vacío de la página de ofertas guardadas"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Sin ofertas guardadas.</strong> La pantalla te invita a explorar el mapa para empezar tu lista.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div><strong>Guardar no es postularse.</strong> La empresa no recibe tu candidatura hasta que uses el botón <strong>Postularme</strong>.</div>
        </div>
    </section>

    {{-- 05. POSTULACIONES --}}
    <section class="wn-manual-section" id="cand-postulaciones">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">05</span>
            <div>
                <h2>Postularte y seguir tus postulaciones</h2>
                <p class="wn-manual-lead">Enviá tu candidatura y consultá en todo momento en qué estado está.</p>
            </div>
        </div>

        <p>
            Postularte significa enviar tu perfil y tu CV a una empresa para un puesto concreto. Podés hacerlo
            desde el resumen del mapa, desde el detalle de la oferta o desde una oferta guardada. La plataforma
            registra la postulación y la empresa puede verla en su sección de <strong>Postulantes</strong>.
        </p>

        <h3>Antes de postularte</h3>
        <ul>
            <li>Revisá que tu <strong>perfil</strong> y tu <strong>CV</strong> estén completos y actualizados.</li>
            <li>Leé la descripción y los requisitos para confirmar que el puesto coincide con tu experiencia.</li>
            <li>Verificá la modalidad, el horario y el rango salarial.</li>
            <li>Recordá que podés postularte una sola vez a la misma oferta.</li>
        </ul>

        <h3>Cómo postularte</h3>
        <ol class="wn-manual-steps">
            <li>Abrí la oferta que te interesa.</li>
            <li>Presioná <strong>Postularme</strong>.</li>
            <li>Confirmá la acción. El botón cambia a <strong>Postulado</strong> y la postulación aparece en tu lista.</li>
            <li>Entrá a <strong>Mis postulaciones</strong> para seguir el estado.</li>
        </ol>

        <h3>Estados de una postulación</h3>
        <div class="wn-manual-grid-2">
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-send"></i> Registrada</strong>
                <span>La empresa recibió tu candidatura. Queda así hasta que abra tu perfil.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-hourglass-split"></i> En revisión</strong>
                <span>La empresa abrió tu perfil y está evaluando tu candidatura. Este cambio es automático.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-calendar-event"></i> Entrevista</strong>
                <span>Es uno de los dos resultados finales. La empresa te convocó y ves el encuentro en la sección Entrevistas.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-x-circle"></i> Rechazada</strong>
                <span>Es el otro resultado final. La empresa decidió no continuar; podés seguir buscando otras ofertas.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-box-arrow-right"></i> Retirada</strong>
                <span>Vos retiraste la postulación. Queda en el historial de Todas, pero ya no se puede reactivar.</span>
            </div>
        </div>

        <p>
            La barra de progreso termina en <strong>Entrevista</strong> o en <strong>Rechazada</strong>:
            son los dos únicos resultados finales del proceso.
        </p>

        <p>
            En la página <strong>Mis postulaciones</strong> ves el total y la cantidad por estado, las pestañas
            para filtrar y una tarjeta por cada postulación con la empresa, el puesto, la fecha, una línea de
            tiempo y las acciones disponibles: <strong>Ver oferta</strong>, <strong>Ver empresa</strong>,
            <strong>Ver entrevista</strong> y <strong>Retirar postulación</strong>.
        </p>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/08-candidato-postulaciones.png') }}"
               class="wn-manual-shot"
               data-caption="Mis postulaciones: estadísticas, pestañas por estado y tarjetas con la línea de tiempo de cada candidatura.">
                <img src="{{ asset('manual/08-candidato-postulaciones.png') }}"
                     alt="Página de mis postulaciones con estados y línea de tiempo"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Mis postulaciones.</strong> Cada tarjeta muestra el estado actual y las acciones que podés realizar.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><strong>Retirar una postulación</strong> es definitivo para esa oferta. Si la empresa ya te contactó o agendó una entrevista, avisale antes de retirarte.</div>
        </div>
    </section>

    {{-- 06. ENTREVISTAS --}}
    <section class="wn-manual-section" id="cand-entrevistas">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">06</span>
            <div>
                <h2>Entrevistas: próximas, realizadas y canceladas</h2>
                <p class="wn-manual-lead">Revisá tus encuentros, cancelá si no podés asistir y proponé un nuevo horario.</p>
            </div>
        </div>

        <p>
            La sección <strong>Entrevistas</strong> reúne las convocatorias que las empresas agendaron a partir
            de tus postulaciones. Arriba ves cuántas tenés próximas y cuántas ya se realizaron. Las pestañas
            <strong>Próximas</strong>, <strong>Realizadas</strong> y <strong>Canceladas</strong> filtran la lista.
        </p>

        <h3>Qué muestra cada tarjeta</h3>
        <ul>
            <li>La fecha y la hora del encuentro.</li>
            <li>El puesto y la empresa que te convoca.</li>
            <li>La modalidad (presencial o videollamada), el nombre del entrevistador y la duración.</li>
            <li>Notas o indicaciones de la empresa.</li>
            <li>Un mini mapa con la ubicación cuando la entrevista es presencial.</li>
            <li>Las acciones <strong>Cancelar</strong> y <strong>Negociar horario</strong> para las entrevistas próximas.</li>
        </ul>

        <h3>Cómo negociar un nuevo horario</h3>
        <ol class="wn-manual-steps">
            <li>En una entrevista próxima, presioná <strong>Negociar horario</strong>.</li>
            <li>Elegí una nueva fecha y hora que te vengan bien.</li>
            <li>Escribí un mensaje breve para explicar el cambio (por ejemplo, un compromiso laboral o académico).</li>
            <li>Enviá la propuesta. La empresa recibe una notificación y puede aceptarla o responder con otro horario.</li>
            <li>Revisá el <strong>historial de la entrevista</strong> para ver las propuestas y respuestas.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/09-candidato-entrevistas.png') }}"
               class="wn-manual-shot"
               data-caption="Entrevistas próximas: fecha, empresa, modalidad, entrevistador, notas y acciones para cancelar o negociar.">
                <img src="{{ asset('manual/09-candidato-entrevistas.png') }}"
                     alt="Listado de entrevistas próximas del candidato"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Entrevistas próximas.</strong> Cada tarjeta concentra los datos del encuentro y las acciones disponibles.</span>
            </figcaption>
        </figure>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/09b-candidato-negociar.png') }}"
               class="wn-manual-shot"
               data-caption="Ventana para negociar el horario de una entrevista: nueva fecha, hora, mensaje e historial de propuestas.">
                <img src="{{ asset('manual/09b-candidato-negociar.png') }}"
                     alt="Modal para negociar el horario de una entrevista"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Negociar horario.</strong> La propuesta queda registrada y la empresa recibe una notificación.</span>
            </figcaption>
        </figure>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/09c-candidato-entrevistas-realizadas.png') }}"
               class="wn-manual-shot"
               data-caption="Pestaña Realizadas: historial de entrevistas que ya ocurrieron.">
                <img src="{{ asset('manual/09c-candidato-entrevistas-realizadas.png') }}"
                     alt="Pestaña de entrevistas realizadas"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Entrevistas realizadas.</strong> Usá las pestañas para separar las próximas, las pasadas y las canceladas.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div><strong>Antes de la entrevista:</strong> revisá las notas de la tarjeta. Si es por videollamada, el enlace suele estar ahí; si es presencial, usá el mini mapa para ubicar la sede.</div>
        </div>
    </section>

    {{-- 07. PERFIL --}}
    <section class="wn-manual-section" id="cand-perfil">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">07</span>
            <div>
                <h2>Tu perfil y tu CV</h2>
                <p class="wn-manual-lead">La base de tu búsqueda: datos personales, experiencia, formación, habilidades, idiomas y currículum.</p>
            </div>
        </div>

        <p>
            El perfil es lo que ven las empresas cuando te postulás. Se divide en bloques que podés editar por
            separado: <strong>datos personales</strong>, <strong>sobre mí</strong>,
            <strong>situación laboral</strong>, <strong>experiencia</strong>, <strong>formación</strong>,
            <strong>habilidades</strong>, <strong>idiomas</strong> y <strong>CV</strong>. La barra de progreso
            indica qué porcentaje del perfil está completo y qué datos faltan.
        </p>

        <h3>Qué podés cargar</h3>
        <div class="wn-manual-grid-2">
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-person-vcard"></i> Datos personales</strong>
                <span>Nombre, correo, teléfono, fecha de nacimiento, género y nacionalidad.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-chat-left-text"></i> Sobre mí</strong>
                <span>Una presentación breve con tu perfil profesional y lo que buscás.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-briefcase"></i> Experiencia y formación</strong>
                <span>Puestos anteriores, empresas, fechas, tareas, títulos e instituciones.</span>
            </div>
            <div class="wn-manual-mini-card">
                <strong><i class="bi bi-lightning-charge"></i> Habilidades e idiomas</strong>
                <span>Habilidades con su nivel de dominio e idiomas con su nivel.</span>
            </div>
        </div>

        <h3>Cómo editar tu perfil</h3>
        <ol class="wn-manual-steps">
            <li>Entrá a <strong>Mi perfil</strong> desde el menú lateral.</li>
            <li>Usá <strong>Editar</strong> en cada bloque para abrir el formulario correspondiente.</li>
            <li>Completá o actualizá los datos y guardá. La ventana mantiene la posición de la página al cerrarse.</li>
            <li>Para experiencia, formación, habilidades e idiomas, usá <strong>Agregar</strong> y luego editá o eliminá cada elemento desde su tarjeta o chip.</li>
            <li>Subí tu CV en formato PDF, DOC o DOCX. También podés reemplazarlo o eliminarlo.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/10-candidato-perfil.png') }}"
               class="wn-manual-shot"
               data-caption="Perfil del candidato: encabezado, progreso, datos personales, experiencia, formación, habilidades, idiomas y CV.">
                <img src="{{ asset('manual/10-candidato-perfil.png') }}"
                     alt="Perfil completo de un candidato"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Mi perfil.</strong> Cada bloque se edita por separado y la barra superior muestra el progreso.</span>
            </figcaption>
        </figure>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/10b-candidato-perfil-editar.png') }}"
               class="wn-manual-shot"
               data-caption="Formulario de datos personales del perfil, abierto en una ventana modal.">
                <img src="{{ asset('manual/10b-candidato-perfil-editar.png') }}"
                     alt="Modal de edición de datos personales del candidato"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Edición de datos personales.</strong> Al guardar, la página vuelve a la misma posición y muestra un aviso de confirmación.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div><strong>Un perfil completo abre más puertas:</strong> las empresas ven tu experiencia, tus habilidades y tu CV en el mismo lugar. Mantenelo actualizado aunque ya estés postulándote.</div>
        </div>
    </section>

    {{-- 08. NOTIFICACIONES --}}
    <section class="wn-manual-section" id="cand-notificaciones">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">08</span>
            <div>
                <h2>Notificaciones</h2>
                <p class="wn-manual-lead">Enterate de las novedades de tus postulaciones, entrevistas y ofertas sin revisar todo manualmente.</p>
            </div>
        </div>

        <p>
            La campana del menú lateral y la sección <strong>Notificaciones</strong> te avisan cuando una empresa
            revisa tu postulación, te convoca a una entrevista, responde una propuesta de horario o cuando hay
            una oferta nueva. El número rojo indica cuántas notificaciones sin leer tenés.
        </p>

        <h3>Qué podés hacer</h3>
        <ul>
            <li>Filtrar por <strong>Todas</strong>, <strong>Sin leer</strong>, <strong>Postulaciones</strong>, <strong>Entrevistas</strong> u <strong>Ofertas</strong>.</li>
            <li>Hacer clic en una notificación para abrir la pantalla relacionada.</li>
            <li>Marcar una notificación como leída o usar <strong>Marcar todas como leídas</strong>.</li>
            <li>Eliminar notificaciones que ya no necesitás.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/11-candidato-notificaciones.png') }}"
               class="wn-manual-shot"
               data-caption="Notificaciones del candidato con pestañas, contador de no leídas y acciones para marcar como leídas.">
                <img src="{{ asset('manual/11-candidato-notificaciones.png') }}"
                     alt="Página de notificaciones del candidato"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Notificaciones.</strong> Las pestañas separan los avisos por tipo y el botón superior marca todo como leído.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout info">
            <i class="bi bi-info-circle-fill"></i>
            <div>El contador de la campana se actualiza automáticamente. Si ves un número pero no encontrás la notificación, revisá la pestaña <strong>Sin leer</strong>.</div>
        </div>
    </section>

    {{-- 09. EMPRESA --}}
    <section class="wn-manual-section" id="cand-empresa">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">09</span>
            <div>
                <h2>Conocer una empresa</h2>
                <p class="wn-manual-lead">Investigá quién publica la oferta antes de postularte: datos, contacto, ubicación y otras búsquedas activas.</p>
            </div>
        </div>

        <p>
            Desde una postulación podés abrir el perfil público de la empresa. Ahí vas a encontrar su
            descripción, sus datos de contacto, su ciudad y todas las ofertas activas que tiene publicadas.
            Es una buena forma de confirmar que la empresa y el puesto son lo que buscás.
        </p>

        <h3>Qué incluye el perfil de la empresa</h3>
        <ul>
            <li>Nombre, iniciales y descripción de la empresa.</li>
            <li>Sitio web, teléfono y ciudad.</li>
            <li>Cantidad de ofertas activas.</li>
            <li>Listado de ofertas activas con acceso al mapa para ver cada publicación.</li>
        </ul>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/12-candidato-empresa.png') }}"
               class="wn-manual-shot"
               data-caption="Perfil público de una empresa visto por el candidato: descripción, contacto, ciudad y ofertas activas.">
                <img src="{{ asset('manual/12-candidato-empresa.png') }}"
                     alt="Perfil público de una empresa con ofertas activas"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Perfil de la empresa.</strong> Te ayuda a conocer mejor dónde te estás postulando.</span>
            </figcaption>
        </figure>
    </section>

    {{-- 10. MENÚ Y AYUDA --}}
    <section class="wn-manual-section" id="cand-menu">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step">10</span>
            <div>
                <h2>Menú de usuario y acceso a la ayuda</h2>
                <p class="wn-manual-lead">Desde tu nombre, en la parte inferior del menú lateral, accedés a tu cuenta y a este manual.</p>
            </div>
        </div>

        <p>
            En la esquina inferior del menú lateral (o en la barra inferior en el celular) está tu tarjeta de
            usuario con tu nombre y tu rol. Al hacer clic se abre un menú con tu nombre y correo,
            <strong>Mi empresa</strong> (solo para cuentas de empresa), <strong>Configuración</strong>,
            <strong>Ayuda</strong> y <strong>Cerrar sesión</strong>.
            La opción <strong>Ayuda</strong> abre este manual en la pestaña que corresponde a tu rol.
        </p>

        <h3>Cómo volver al manual</h3>
        <ol class="wn-manual-steps">
            <li>Hacé clic en tu nombre, abajo a la izquierda.</li>
            <li>Elegí <strong>Ayuda</strong>.</li>
            <li>El manual se abre con tu rol activo: Candidato, Empresa o Administración.</li>
            <li>Usá las pestañas superiores si querés consultar el manual de otro rol.</li>
        </ol>

        <figure class="wn-manual-figure">
            <a href="{{ asset('manual/03b-menu-usuario.png') }}"
               class="wn-manual-shot"
               data-caption="Menú de usuario abierto desde la parte inferior del navbar, con la opción Ayuda.">
                <img src="{{ asset('manual/03b-menu-usuario.png') }}"
                     alt="Menú de usuario con la opción Ayuda"
                     loading="lazy" decoding="async">
                <span class="wn-manual-zoom"><i class="bi bi-arrows-fullscreen"></i> Ampliar</span>
            </a>
            <figcaption>
                <i class="bi bi-image"></i>
                <span><strong>Menú de usuario.</strong> La opción <strong>Ayuda</strong> abre este manual en el rol de tu cuenta.</span>
            </figcaption>
        </figure>

        <div class="wn-manual-callout tip">
            <i class="bi bi-lightbulb-fill"></i>
            <div>También podés plegar el menú lateral con la flecha de la parte superior para ganar espacio de lectura. El manual se adapta al ancho disponible.</div>
        </div>
    </section>

    {{-- 11. FAQ --}}
    <section class="wn-manual-section wn-manual-faq" id="cand-faq">
        <div class="wn-manual-section-head">
            <span class="wn-manual-step"><i class="bi bi-question-lg"></i></span>
            <div>
                <h2>Preguntas frecuentes del candidato</h2>
                <p class="wn-manual-lead">Respuestas rápidas a las dudas más comunes.</p>
            </div>
        </div>

        <details>
            <summary>¿Por qué no puedo postularme a una oferta?</summary>
            <div class="wn-manual-faq-body">
                <p>Las razones más comunes son: ya te postulaste antes a esa oferta, la oferta está pausada o cerrada, o tu cuenta se encuentra suspendida. Revisá el estado de la oferta y tus notificaciones.</p>
            </div>
        </details>

        <details>
            <summary>¿Por qué no veo ofertas en el mapa?</summary>
            <div class="wn-manual-faq-body">
                <p>Puede que los filtros estén demasiado restrictivos. Probá con <strong>Limpiar</strong> y volvé a aplicar modalidad o salario. Si usaste el filtro de distancia y rechazaste la ubicación, colocá tu posición con el botón de ubicación manual para que el mapa pueda calcular los kilómetros.</p>
            </div>
        </details>

        <details>
            <summary>¿Cómo sé si la empresa aceptó mi postulación?</summary>
            <div class="wn-manual-faq-body">
                <p>El estado cambia automáticamente en <strong>Mis postulaciones</strong>: cuando la empresa abre tu perfil pasa a <strong>En revisión</strong>, y cuando te convoca o te rechaza queda en <strong>Entrevista</strong> o <strong>Rechazada</strong>. Las acciones importantes te llegan por notificación.</p>
            </div>
        </details>

        <details>
            <summary>¿Puedo cambiar el horario de una entrevista?</summary>
            <div class="wn-manual-faq-body">
                <p>Sí. En una entrevista próxima usá <strong>Negociar horario</strong>, proponé una nueva fecha y hora y escribí un mensaje. La empresa recibe la propuesta y puede aceptarla o responder con otro horario.</p>
            </div>
        </details>

        <details>
            <summary>¿Mi reporte es anónimo?</summary>
            <div class="wn-manual-faq-body">
                <p>El reporte se envía a la administración para su revisión. La empresa no ve tu identidad en el reporte; la administración es quien evalúa el caso y aplica una sanción si corresponde.</p>
            </div>
        </details>

        <details>
            <summary>¿Qué pasa si mi cuenta está suspendida?</summary>
            <div class="wn-manual-faq-body">
                <p>No vas a poder iniciar sesión ni realizar acciones hasta que la suspensión termine o la administración la revierta. Si creés que fue un error, contactá al equipo de soporte de Work.net.</p>
            </div>
        </details>
    </section>

</section>
