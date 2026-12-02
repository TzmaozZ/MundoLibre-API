# MundoLibre API — Back-End (Evaluación Regular 2)

API REST desarrollada con **PHP** y **Laravel** para gestionar categorías, libros digitales y pedidos de **MundoLibre**, dando continuidad al proyecto iniciado en React.

## Tecnologías utilizadas
* PHP 8.2+ y Laravel
* Eloquent ORM
* Base de datos (SQLite / MySQL)
* Composer y Artisan
* Postman para pruebas de endpoints

## Modelos y relaciones
* **Categoria** (`id`, `nombre`, `descripcion`): relación `hasMany` con `Libro`.
* **Libro** (`id`, `categoria_id`, `titulo`, `autor`, `descripcion`, `imagen`, `precio`, `stock`): relación `belongsTo` con `Categoria` y `hasMany` con `DetallePedido`.
* **Pedido** (`id`, `nombre_cliente`, `email_cliente`, `total`, `estado`): relación `hasMany` con `DetallePedido`.
* **DetallePedido** (`id`, `pedido_id`, `libro_id`, `cantidad`, `precio_unitario`): relación `belongsTo` con `Pedido` y `belongsTo` con `Libro`.

## Pruebas en POSTMAN
* Todas las peticiones utilizan los encabezados Accept: application/json y Content-Type: application/json.
* Las pruebas realizadas en POSTMAN se encuentran en la carpeta /mundolibre-api/pruebas

## Instalación y ejecución local

```bash
git clone https://github.com/TzmaozZ/MundoLibre-API
cd mundolibre-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve