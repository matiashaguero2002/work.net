@extends('layouts.guest')

@section('title', 'Términos y Condiciones')

@section('content')
<div class="wn-view active">
    <div class="wn-legal-wrap">
        <article class="wn-card wn-legal-card">
            <a href="{{ route('auth.role') }}" class="wn-back-btn wn-legal-back">
                <i class="bi bi-arrow-left"></i> Volver
            </a>

            <header class="wn-legal-header">
                <span class="wn-legal-eyebrow"><i class="bi bi-shield-check"></i> Documento legal</span>
                <h1>Términos y Condiciones de Uso y Política de Privacidad</h1>
                <p class="wn-legal-meta">
                    Work.net · Última actualización: diciembre de 2026 ·
                    Ciudad de Encarnación, Paraguay
                </p>
            </header>

            <p>
                Los presentes Términos y Condiciones de Uso y Política de Privacidad (en adelante, los
                «Términos») regulan el acceso y la utilización de la plataforma Work.net, disponible para
                la búsqueda y localización de oportunidades laborales en la ciudad de Encarnación. Al
                registrarse, marcar la casilla de aceptación y utilizar la plataforma, la persona usuaria
                declara haber leído, comprendido y aceptado íntegramente estos Términos.
            </p>

            <h2>1. Objeto y aceptación</h2>
            <p>
                Work.net es una plataforma web orientada a centralizar ofertas laborales y facilitar su
                consulta mediante herramientas de búsqueda, filtrado y geolocalización. La aceptación de
                estos Términos es obligatoria para crear una cuenta y es requisito para el uso de las
                funcionalidades reservadas a usuarios registrados. Si la persona usuaria no está de
                acuerdo con estos Términos, debe abstenerse de registrarse y de utilizar el servicio.
            </p>

            <h2>2. Descripción del servicio</h2>
            <p>
                Work.net actúa exclusivamente como intermediaria tecnológica entre candidatos y
                empleadores. La plataforma no participa en la selección, contratación, remuneración ni en
                la relación laboral que pudiera generarse entre las partes. Las ofertas son publicadas y
                administradas por los empleadores, quienes son responsables de su contenido, veracidad y
                vigencia. La plataforma tampoco garantiza la existencia, exactitud, legalidad o
                continuidad de las ofertas publicadas, ni la obtención de un empleo.
            </p>

            <h2>3. Registro y cuentas de usuario</h2>
            <ul class="wn-legal-list">
                <li>La persona usuaria se compromete a proporcionar información veraz, exacta y actualizada al momento del registro y a mantenerla actualizada.</li>
                <li>Las credenciales de acceso son personales e intransferibles. Cada persona o empresa es responsable de la confidencialidad de su contraseña y de toda actividad realizada con su cuenta.</li>
                <li>No se permite la creación de cuentas suplantando la identidad de terceros ni el uso de datos falsos.</li>
                <li>La administración de Work.net podrá suspender o dar de baja una cuenta ante el incumplimiento de estos Términos, sin perjuicio de las acciones legales que correspondan.</li>
            </ul>

            <h2>4. Ubicación y geolocalización</h2>
            <p>
                Para ofrecer la visualización de ofertas cercanas y el filtrado por distancia, la
                plataforma puede solicitar al navegador la ubicación geográfica de la persona usuaria. Esta
                solicitud es opcional: la persona puede rechazarla o revocarla en cualquier momento desde
                la configuración de su navegador. La ubicación se utiliza únicamente para las
                funcionalidades de búsqueda y visualización solicitadas y no se emplea para un seguimiento
                continuo que exceda la autorización otorgada.
            </p>
            <p>
                Las direcciones de las ofertas y de las sedes de entrevista son convertidas en coordenadas
                geográficas mediante el servicio Nominatim de OpenStreetMap y se muestran en el mapa
                interactivo. La ubicación registrada por la empresa es responsabilidad de quien la publica.
            </p>

            <h2 id="privacidad">5. Datos personales y privacidad</h2>
            <p>
                Work.net recopila los datos necesarios para la gestión de la cuenta y la prestación del
                servicio, entre ellos: nombre o razón social, correo electrónico, teléfono, ubicación,
                datos del perfil profesional, currículum y historial de postulaciones y entrevistas. La
                contraseña se almacena de forma cifrada y no es accesible para la administración.
            </p>
            <p>
                Los datos se utilizan para: (i) crear y administrar la cuenta; (ii) permitir la búsqueda,
                el filtrado y la postulación a ofertas; (iii) enviar notificaciones relacionadas con
                postulaciones y entrevistas; (iv) prevenir fraudes y garantizar la seguridad del servicio;
                y (v) elaborar información estadística agregada. Los datos no se venden ni se ceden a
                terceros ajenos a la prestación del servicio.
            </p>
            <p>
                La persona usuaria puede ejercer sus derechos de acceso, rectificación, actualización y
                eliminación de sus datos a través de las funciones de su perfil o de los canales
                habilitados en la plataforma. Work.net adopta medidas técnicas y organizativas razonables
                para proteger la información contra accesos no autorizados, pérdida o alteración.
            </p>

            <h2 id="deslinde">6. Deslinde de responsabilidad</h2>
            <p>
                La plataforma Work.net actúa exclusivamente como intermediaria tecnológica entre
                candidatos y empleadores. Una vez que el candidato acepta una convocatoria de entrevista,
                la plataforma queda deslindada de toda responsabilidad sobre:
            </p>
            <ul class="wn-legal-list">
                <li>La asistencia efectiva del candidato o del empleador.</li>
                <li>La puntualidad de cualquiera de las partes.</li>
                <li>La veracidad de la información proporcionada por el empleador en la oferta.</li>
                <li>Las condiciones del lugar de la entrevista.</li>
                <li>La seguridad del candidato durante el proceso.</li>
                <li>Cualquier acuerdo laboral que se genere posteriormente.</li>
            </ul>
            <p>
                El candidato acepta estas condiciones de manera explícita al momento de aceptar la
                convocatoria a través de la plataforma. Work.net no interviene en la coordinación,
                realización ni resultado de las entrevistas y no responde por daños o perjuicios derivados
                de la relación entre candidatos y empleadores.
            </p>

            <h2>7. Obligaciones y uso aceptable</h2>
            <ul class="wn-legal-list">
                <li>Utilizar la plataforma conforme a la legislación vigente y a la buena fe.</li>
                <li>Publicar ofertas laborales lícitas, veraces y no discriminatorias.</li>
                <li>No realizar envíos masivos no solicitados, suplantación de identidad, acceso no autorizado ni extracción automatizada de datos.</li>
                <li>No utilizar la plataforma para fines distintos de la búsqueda o publicación de oportunidades laborales.</li>
            </ul>

            <h2>8. Propiedad intelectual</h2>
            <p>
                La marca, el código fuente, el diseño y los contenidos propios de Work.net pertenecen a sus
                autores. Las personas usuarias conservan los derechos sobre la información y los archivos
                que publican, y otorgan a la plataforma una autorización limitada para mostrarlos y
                procesarlos con la finalidad de prestar el servicio.
            </p>

            <h2>9. Modificaciones</h2>
            <p>
                Work.net podrá actualizar estos Términos para reflejar cambios normativos o funcionales.
                Las modificaciones se comunicarán a través de la plataforma y entrarán en vigencia desde su
                publicación. El uso continuado del servicio implicará la aceptación de la versión vigente.
            </p>

            <h2>10. Legislación aplicable y jurisdicción</h2>
            <p>
                Estos Términos se rigen por las leyes de la República del Paraguay. Para cualquier
                controversia derivada de su interpretación o aplicación, las partes se someten a la
                jurisdicción de los tribunales competentes de la ciudad de Encarnación.
            </p>

            <h2>11. Contacto</h2>
            <p>
                Para consultas relacionadas con estos Términos, el tratamiento de datos personales o el
                ejercicio de los derechos reconocidos, la persona usuaria puede comunicarse a través de la
                sección de ayuda de la plataforma.
            </p>

            <footer class="wn-legal-footer">
                <a href="{{ route('auth.role') }}" class="btn-wn-primary">
                    <i class="bi bi-check2-circle"></i> Entendido, volver
                </a>
            </footer>
        </article>
    </div>
</div>
@endsection
