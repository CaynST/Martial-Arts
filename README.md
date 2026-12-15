# Tenkaichi · Sistema de Torneos de Artes Marciales

Aplicación web para administrar un torneo de artes marciales inspirado en el universo de Dragon Ball. Permite registrar peleadores, programar duelos, consultar la cartelera y registrar los resultados de cada combate.

Construida con **Laravel 12**, **Blade**, **CSS propio** y **SQLite**. Sin frameworks de frontend y sin librerías de JavaScript: sólo Blade, CSS propio y un script de validación de campos.

## Contenido

- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Cuentas de demostración](#cuentas-de-demostración)
- [Módulos](#módulos)
- [Reglas del torneo](#reglas-del-torneo)
- [Modelo de datos](#modelo-de-datos)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Decisiones de diseño](#decisiones-de-diseño)
- [Pruebas](#pruebas)
- [Capturas](#capturas)

## Requisitos

- PHP 8.2 o superior con las extensiones `pdo_sqlite`, `mbstring`, `openssl` y `fileinfo`.
- Composer 2.
- No hace falta Node.js: la interfaz no usa Vite ni ningún compilador de assets.

## Instalación

```bash
# 1. Dependencias de PHP
composer install

# 2. Configuración
cp .env.example .env
php artisan key:generate

# 3. Base de datos SQLite
touch database/database.sqlite
php artisan migrate --seed

# 4. Servidor local
php artisan serve
```

Abrí `http://127.0.0.1:8000`.

El archivo `.env` ya viene preparado para SQLite (`DB_CONNECTION=sqlite`) y español (`APP_LOCALE=es`). Si la base ya existía y querés volver a los datos de ejemplo:

```bash
php artisan migrate:fresh --seed
```

## Cuentas de demostración

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administración | `admin@torneo.test` | `password` |
| Espectador | `espectador@torneo.test` | `password` |

También podés crear una cuenta nueva desde **Registro**: siempre se crea con rol espectador. El rol administrador se asigna en la base de datos o desde un seeder.

## Módulos

### 1. Acceso

- Registro con nombre, correo y contraseña (mínimo 8 caracteres, confirmación obligatoria).
- Inicio y cierre de sesión con regeneración de sesión y protección contra fuerza bruta (`throttle`).
- Rutas de administración protegidas por el middleware `auth` + `admin`; un espectador recibe `403`.

### 2. Peleadores

- Listado público con búsqueda por nombre, alias, universo o raza, y filtros por categoría, nivel y estado.
- Ficha con datos completos, historial de combates y victorias.
- Alta, edición, baja y eliminación (solo administración).
- Si el peleador tiene duelos registrados, la eliminación lo pasa a **inactivo** para no romper el historial.

### 3. Duelos

- Cartelera pública ordenada: primero lo programado y en curso, después lo concluido.
- Filtros por estado, ronda, arena y búsqueda por peleador.
- Ficha del duelo con contendientes, fecha, hora, arena, ronda, estado y resultado.
- Programación y edición de duelos (solo administración).
- Acciones de estado: **iniciar** un combate y **cancelar** un duelo sin resultado.

### 4. Resultados

- Registro del resultado de un duelo: ganador, tipo de victoria, duración y observaciones.
- El ganador se valida contra los dos contendientes; el servidor rechaza cualquier otro peleador.
- Un duelo cancelado no admite resultados y un duelo ya resuelto no acepta un segundo resultado.
- Al guardar, el duelo pasa a **finalizado**. El resultado se puede corregir o eliminar; al eliminarlo, el duelo vuelve a **programado**.

## Reglas del torneo

| Regla | Dónde se aplica |
| --- | --- |
| Dos peleadores distintos por duelo | `DueloRequest` y validación del cliente |
| El ganador debe ser contendiente | `ResultadoRequest::withValidator()` |
| Sin resultados en duelos cancelados | Controlador y `ResultadoRequest` |
| Un resultado por duelo | Índice único + validación |
| No cambiar contendientes con resultado | `DueloController@update` |
| Rutas de administración | Middleware `EnsureUserIsAdmin` |

Las validaciones se aplican en el servidor (Form Requests) y también en los campos del formulario: `required`, `minlength`, `maxlength`, `min`, `max`, `type="email"` y un script propio que marca el campo inválido y muestra el mensaje en español.

## Modelo de datos

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string rol "admin | espectador"
        string password
    }
    PELEADORES {
        bigint id PK
        string nombre
        string alias
        string universo
        string raza
        smallint edad
        string categoria
        string nivel "basico | intermedio | avanzado | maestro"
        string estado "activo | inactivo"
    }
    DUELOS {
        bigint id PK
        bigint peleador_1_id FK
        bigint peleador_2_id FK
        date fecha
        time hora
        string arena
        string ronda
        string estado "programado | en_curso | finalizado | cancelado"
    }
    RESULTADOS {
        bigint id PK
        bigint duelo_id FK,UK
        bigint ganador_id FK
        string tipo_victoria "rendicion | nocaut | decision"
        smallint duracion_minutos
        text observaciones
    }

    PELEADORES ||--o{ DUELOS : "peleador 1"
    PELEADORES ||--o{ DUELOS : "peleador 2"
    DUELOS ||--o| RESULTADOS : "tiene"
    PELEADORES ||--o{ RESULTADOS : "gana"
```

> El usuario que inicia sesión y el peleador son entidades distintas: un usuario administra el sistema, un peleador compite. El resultado se relaciona con un duelo y su ganador debe ser uno de los dos contendientes.

Diagrama también disponible en [`docs/modelo-er.md`](docs/modelo-er.md).

## Estructura del proyecto

```
app/
  Http/
    Controllers/      Auth, Panel, Cartelera, Peleador, Duelo, Resultado
    Middleware/       EnsureUserIsAdmin
    Requests/         PeleadorRequest, DueloRequest, ResultadoRequest
  Models/             User, Peleador, Duelo, Resultado
database/
  migrations/         users + rol, peleadores, duelos, resultados
  seeders/            usuarios, 12 peleadores y 10 duelos de ejemplo
lang/es/              validación y autenticación en español
public/
  css/app.css         hoja de estilos completa
  js/app.js           validación de campos y confirmaciones
  fonts/              Shippori Mincho y Zen Kaku Gothic New autoalojadas
resources/views/      Blade: layouts, componentes, auth, panel, peleadores, duelos, resultados
routes/web.php        rutas públicas y grupo de administración
tests/Feature/        acceso, peleadores, duelos y resultados
```

## Decisiones de diseño

El sistema visual completo —tokens, tipografía, componentes y reglas— está documentado en [`DESIGN.md`](DESIGN.md).

La interfaz parte de una idea: **el torneo se lleva como un certificado de grado**. Papel, tinta y un sello para cada estado; la escala de cinturones representa el nivel de experiencia. Eso se traduce en:

- Tipografía Mincho para títulos y nombres de peleadores; gótica japonesa para la interfaz.
- Estado del duelo como sello hanko (programado, en curso, finalizado, cancelado), legible también sin color.
- Tablas densas, reglas finas y formularios con etiquetas claras; ninguna tarjeta decorativa.
- Accesibilidad: foco visible, etiquetas asociadas, contraste AA, navegación por teclado y mensajes de error junto al campo.

## Pruebas

```bash
php artisan test
```

Cubren registro e inicio de sesión, bloqueo de rutas de administración, alta y baja de peleadores, validación de duelos y las reglas de resultados (ganador contendiente, duelo cancelado, resultado duplicado).

## Capturas

| Módulo | Captura |
| --- | --- |
| Cartelera pública | ![Cartelera](docs/capturas/00-cartelera.png) |
| Panel de administración | ![Panel](docs/capturas/01-panel.png) |
| Peleadores | ![Peleadores](docs/capturas/02-peleadores.png) |
| Ficha del peleador | ![Ficha](docs/capturas/03-peleador-ficha.png) |
| Duelos | ![Duelos](docs/capturas/04-duelos.png) |
| Ficha del duelo | ![Duelo](docs/capturas/05-duelo.png) |
| Registrar resultado | ![Resultado](docs/capturas/06-registrar-resultado.png) |
| Resultados | ![Resultados](docs/capturas/07-resultados.png) |
| Formularios | ![Inscribir peleador](docs/capturas/08-inscribir-peleador.png) |
| Acceso | ![Ingresar](docs/capturas/11-login.png) |
| Vista móvil | ![Panel móvil](docs/capturas/10-panel-movil.png) |

Todas las capturas están en [`docs/capturas/`](docs/capturas/) y se tomaron con el seed de demostración a 1440×900 y 390×844.

## Documentación adicional

- [Instalación y ejecución](docs/instalacion.md)
- [Modelo entidad-relación](docs/modelo-er.md)
