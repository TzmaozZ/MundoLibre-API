# Declaración de Uso de Inteligencia Artificial 

Herramienta utilizada: **Gemini** como apoyo al aprendizaje, estructuración del código y documentación del Back-End en Laravel para **MundoLibre**.

## Estimación de uso por componente

| Archivo / Carpeta | Uso estimado de IA | Descripción |
| :--- | :---: | :--- |
| `database/migrations/` | 20% | Apoyo en la sintaxis de migraciones y claves foráneas |
| `app/Models/` | 40% | Definición de propiedades `$fillable` y relaciones Eloquent |
| `app/Http/Controllers/Api/` | 50% | Estructura de controladores CRUD, validaciones y `DB::transaction` |
| `routes/api.php` | 5% | Organización de rutas RESTful de la API |
| `README.md` y `USO_IA.md` | 40% | Redacción y formato de documentación y ejemplos de solicitudes |
| `pruebas/` | 5% | Guía para organizar y nombrar las capturas de Postman |

## Preguntas reflexivas

* **¿En qué aspectos del proyecto utilizaron inteligencia artificial?**
  Para resolver dudas de sintaxis en Laravel, estructurar las migraciones con claves foráneas, implementar reglas de validación, construir la lógica de pedidos con transacciones y redactar la documentación técnica.
* **¿Qué partes del código fueron desarrolladas principalmente por ustedes?**
  La adaptación del proyecto al dominio de librería digital de MundoLibre, la configuración del entorno local, la ejecución de comandos Artisan, las pruebas manuales de cada endpoint en Postman y la revisión/defensa del funcionamiento.
* **¿Qué errores o problemas encontraron en las respuestas generadas por IA?**
  Hubo que adaptar la lógica de inventario físico al contexto de libros digitales, respetar el orden de creación de migraciones con claves foráneas y configurar los encabezados `Accept: application/json` en Postman para recibir respuestas JSON ante errores de validación. Ademas de agregar la regla `distinct` en `PedidoController`, de esta manera evitamos que un mismo libro enviado duplicado en un pedido supere el stock disponible.
* **¿Cómo verificaron que el código sugerido funcionaba correctamente?**
  Ejecutando `php artisan migrate:fresh` y probando cada ruta (`GET`, `POST`, `PUT`, `DELETE`) en Postman, verificando tanto respuestas exitosas (`200`/`201`) y persistencia en la base de datos como errores de validación (`422`/`404`).
* **¿Qué conocimientos adquirieron durante el desarrollo?**
  Cómo implementar una API REST en Laravel con `routes/api.php`, modelar relaciones en Eloquent (`hasMany` y `belongsTo`), validar datos entrantes en el servidor.