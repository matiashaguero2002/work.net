# Work.net

Sistema web de búsqueda y localización inteligente de oportunidades laborales en la ciudad de Encarnación. Centraliza ofertas, permite filtrarlas por área, modalidad y distancia, y las visualiza en un mapa interactivo.

Proyecto desarrollado como Trabajo Final de Grado de la Licenciatura en Análisis de Sistemas Informáticos.

## Stack

- PHP 8.5.13 (el proyecto declara `^8.2` en `composer.json`, restricción que 8.5.13 cumple)
- Laravel 12
- PostgreSQL 18.6 (base de datos `Work_net`)
- Bootstrap 5.3.8
- Leaflet 1.9.4 + OpenStreetMap + Nominatim
- Vite 7
- Blade + JavaScript vanilla

> Tailwind CSS 4 permanece como dependencia del scaffold de Laravel, pero las vistas del sistema utilizan Bootstrap. No se requiere compilar Tailwind para ejecutar la aplicación.

## Requisitos

- PHP 8.5.13 con las extensiones habituales de Laravel (`pdo_pgsql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, `tokenizer`, `xml`).
- Composer 2.
- PostgreSQL 18.6 en ejecución.
- Node.js 20+ y npm (solo para compilar assets con Vite).

## Instalación local

1. Clonar el repositorio y entrar al directorio:

   ```bash
   git clone https://github.com/matiashaguero2002/work.net.git
   cd work.net
   ```

2. Instalar dependencias de PHP y JavaScript:

   ```bash
   composer install
   npm install
   ```

3. Crear el archivo de entorno y generar la clave:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. Crear la base de datos en PostgreSQL:

   ```sql
   CREATE DATABASE "Work_net";
   ```

5. Ajustar en `.env` las credenciales de PostgreSQL (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

6. Ejecutar migraciones y datos de demostración:

   ```bash
   php artisan migrate --seed
   ```

7. Compilar assets y levantar el servidor:

   ```bash
   npm run build
   php artisan serve
   ```

   La aplicación queda disponible en `http://127.0.0.1:8000`.

## Cuentas de demostración

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | `admin@test.com` | `admin123` |
| Candidato | `candidato@test.com` | `candidato123` |
| Empresa | `empresa@test.com` | `empresa123` |

## Roles y módulos

- **Candidato:** perfil laboral, CV, búsqueda y filtros, mapa, postulaciones, ofertas guardadas, notificaciones y entrevistas.
- **Empresa:** perfil institucional, publicación y gestión de ofertas, postulaciones recibidas, entrevistas y reportes.
- **Administrador:** dashboard, usuarios, ofertas, reportes y sanciones.

## Pruebas

El repositorio conserva únicamente los `ExampleTest` generados por el scaffold de Laravel. La validación funcional de la Prueba de Concepto se realizó mediante un plan de caja negra de 20 casos base, documentado en el capítulo 5.4 del TFG. No se declara una suite PHPUnit completa.

## Estructura general

```text
app/
  Http/Controllers/   Controladores por rol (Admin, Auth, Candidate, Common, Employer)
  Models/             Modelos Eloquent
  Services/           Lógica de negocio
database/
  migrations/         Esquema relacional
  seeders/            Catálogos y cuentas de demostración
resources/
  views/              Vistas Blade y prototipos
  js/                 Scripts de mapa, administración y UI
routes/
  web.php             Rutas por rol
```

## Estrategia de ramas

Se utilizó un GitFlow simplificado para un único desarrollador:

- `main`: versión estable entregable.
- `develop`: integración de los incrementos.
- `feature/h-*`: ramas de respaldo por hito, sin Pull Requests.
- Tag `v1.0.0`: versión estable de la Prueba de Concepto.

## Autor

Matías Hernán Agüero
