# Instalación y ejecución

## 1. Requisitos

- PHP 8.2+ (`php -v`)
- Composer 2 (`composer -V`)
- SQLite 3
- Extensiones PHP: `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`

## 2. Puesta en marcha

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

La aplicación queda en <http://127.0.0.1:8000>.

## 3. Datos de ejemplo

El seeder crea:

- 2 usuarios: `admin@torneo.test` y `espectador@torneo.test`, ambos con contraseña `password`.
- 12 peleadores (Goku, Vegeta, Piccolo, Gohan, Krilin, Trunks, Androide 18, Yamcha, Ten Shin Han, Chaoz, Freezer y Majin Buu).
- 10 duelos en distintos estados, cuatro de ellos con resultado.

Para regenerar todo:

```bash
php artisan migrate:fresh --seed
```

## 4. Pruebas automatizadas

```bash
php artisan test
```

## 5. Problemas frecuentes

**`Database file at path ... does not exist`**  
Falta el archivo SQLite: `touch database/database.sqlite`.

**`No application encryption key`**  
Ejecutá `php artisan key:generate`.

**Cambié el CSS y no se ve**  
Los assets se sirven desde `public/` sin compilación; verificá que estés editando `public/css/app.css` y recargá con caché desactivada.
