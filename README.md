# Mini visor de XKCD con Slim

Aplicación sencilla en PHP 8.1 + Slim Framework que consume la API pública de XKCD y muestra una tira con navegación básica.

## Requisitos

- PHP 8.1 o superior
- Composer

## Instalación y uso local

```bash
composer install
php -S localhost:8080 -t public
```

Abre <http://localhost:8080> en el navegador. Usa `?id=614` para ir a un número específico o `?random=1` para que el backend elija uno al azar. El botón "Random" hace lo mismo.

## Endpoints

- `GET /` UI principal con la tira actual o la solicitada por número.
- `GET /api/favorites` Devuelve un listado JSON con ejemplos de favoritos almacenados en SQLite.

## Notas técnicas

- Slim se usa para enrutar la UI y la API interna.
- El servicio `XkcdService` maneja la comunicación con XKCD y registra logs básicos en `logs/app.log`.
- `FavoriteRepository` utiliza PDO con SQLite y consultas preparadas. Se llena con dos ejemplos si la tabla está vacía.
- La vista es un PHP sencillo para mantener todo simple, sin motores extra.
- El manejo de errores muestra mensajes visibles en la interfaz cuando la API falla o se solicita un número fuera de rango.

## Despliegue

Para un despliegue rápido en servicios gratuitos (Railway, Render, etc.), basta con apuntar el servidor web o el proceso de PHP a `public/index.php`. Si se usa un contenedor, un `Dockerfile` básico podría iniciar con `php -S 0.0.0.0:8080 -t public`.

## Logs

Los eventos básicos (errores y peticiones a XKCD) se registran en `logs/app.log`. Asegúrate de que el proceso tenga permisos de escritura.
