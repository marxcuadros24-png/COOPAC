# COOPAC Ancascocha (COOPANCAS) — Portal Web Institucional

Portal web institucional de la **Cooperativa de Ahorro y Crédito Ancascocha (COOPANCAS)**, ubicada en Jr. Comercio 512, Coracora, Parinacochas, Ayacucho (Registro SBS N.° 000150-2019-REG.COOPAC-SBS · Nivel Operativo 2A · Ley N.° 30822).

## Stack Tecnológico

- **Backend:** PHP `^8.3`, Laravel `^13.17`
- **Frontend:** Blade Templates, CSS modular (`@layer`), JavaScript nativo (ES Modules)
- **Tipografía:** Playfair Display (editorial/encabezados), Plus Jakarta Sans (UI) e Inter (cuerpo y cifras `tabular-nums`)
- **Base de datos:** SQLite / MySQL (compatible vía Eloquent y migraciones)
- **Pruebas:** PHPUnit `^12.5`

## Funcionalidades Principales

- **Inicio y Carrusel de Campañas (`/`):** Portada editorial, carrusel interactivo de campañas, comunicados y convocatorias, acceso rápido a servicios y solicitud de contacto con analista (`POST /solicitar-analista`).
- **Secciones Institucionales y Órganos de Gobierno:** Nuestra Historia, ¿Quiénes somos?, Estatuto, Asamblea de Delegados, Consejo de Administración, Consejo de Vigilancia, Comité de Educación, Comité Electoral y Gerencia.
- **Productos y Servicios:** Aportes (`/aportes`), Ahorros (`/ahorros`), Créditos con simulador interactivo (`/creditos`) y afiliación (`/hazte-socio`).
- **Actualidad y Convocatorias:** Noticias y comunicados (`/noticias`) y convocatorias con descarga de bases en PDF (`/convocatorias`).
- **Agencias y Mapa Interactivo (`/agencias`):** Datos de atención de la sede principal en Jr. Comercio 512, mapa interactivo de Google Maps (`-15.017391, -73.778519`) y enlace directo a indicaciones.
- **Libro de Reclamaciones Virtual (`/libro-de-reclamaciones`):** Registro conforme a la Ley N.° 29571 (Indecopi), persistencia en base de datos, generación de código de reclamo y carga segura de evidencias (imágenes, PDF o video).
- **Panel Administrativo (`/admin`):** Autenticación con limitación de intentos (`throttle`) y gestión de comunicados del carrusel y convocatorias PDF.
- **Canales y Respaldo:** Enlace oficial al portal de la SBS (`https://www.sbs.gob.pe/`), Facebook oficial (`https://www.facebook.com/coopancas`) y botón de contacto por WhatsApp.

## Instalación Local

### Requisitos previos
- PHP 8.3 o superior (con extensiones `pdo_sqlite` / `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`)
- Composer 2.x

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/marxcuadros24-png/COOPAC.git
cd COOPAC

# 2. Instalar dependencias de PHP
composer install

# 3. Configurar variables de entorno
cp .env.example .env
php artisan key:generate

# 4. Ejecutar migraciones y enlace simbólico de almacenamiento
php artisan migrate
php artisan storage:link

# 5. Iniciar el servidor de desarrollo
php artisan serve
```

La aplicación estará disponible en `http://127.0.0.1:8000`.

## Pruebas

```bash
php artisan test
```

## Convenciones de Git

Este repositorio sigue **Conventional Commits** y **Semantic Versioning (SemVer)**:

- **Formato de commits:** `<type>(<scope>): <descripción corta en imperativo y minúsculas>`
  - `feat`: nueva funcionalidad
  - `fix`: corrección de errores
  - `docs`: cambios solo en documentación
  - `refactor`: refactorización sin cambio funcional
  - `perf`: mejoras de rendimiento
  - `test`: adición o ajuste de pruebas
  - `chore`: mantenimiento, configuración o dependencias
- **Nomenclatura de ramas:** `feat/<descripcion>`, `fix/<descripcion>`, `chore/<descripcion>`, `release/<version>`.
- **Reglas:** Commits atómicos, nunca subir archivos `.env`, credenciales, `vendor/` ni artefactos generados.

## Licencia

Uso institucional para **COOPAC Ancascocha (COOPANCAS)**.
