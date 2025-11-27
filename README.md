# Ticket workflow (Laravel + Sail)

Aplicación Laravel 12 para coordinar usuarios y agentes en un flujo de tickets con autenticación, carga de documentos, solicitudes y notificaciones básicas.

## Requisitos

- Docker Desktop (Sail usa contenedores para PHP/MySQL)
- Node 18+ (solo para compilar los assets de Breeze si editas el frontend)

## Puesta en marcha

```
cp .env.example .env
./vendor/bin/sail up -d        # inicia PHP + MySQL
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
```

La app queda disponible en `http://localhost` (puerto 80 por defecto dentro de Sail). Si necesitas otro puerto, ajusta `APP_PORT` antes de levantar los contenedores.

## Credenciales seed

- Usuario: `user@example.com` / `user123`
- Agente: `agent@example.com` / `agent123`
- También puedes registrarte desde `/register` y elegir rol (usuario/agente).

## Funcionalidades

- Inicio de sesión/registro con roles diferenciados mediante Laravel Breeze.
- Usuarios crean tickets con tipo (1/2/3), modo de transporte (air/land/sea), producto y países.
- Flujo de estados `new → in_progress → completed`, controlado por el agente asignado.
- Agentes toman tickets, solicitan documentación adicional y marcan solicitudes como completas cuando el usuario sube archivos.
- Usuarios cargan documentos (10 MB máx.) vinculados a solicitudes específicas o como adjuntos generales.
- Notificaciones persistentes para usuarios/agentes ante cambios clave (ticket creado, asignado, documentación cargada, etc.).

## Rutas clave

- `/dashboard`: vista principal con tickets y notificaciones recientes.
- `/tickets`: listado completo (los agentes ven todos, los usuarios solo los propios).
- `/tickets/{ticket}`: detalle del ticket con acciones según el rol.

## Notas

- Los archivos se guardan en `storage/app/public/tickets/{ticket_id}`. Ejecuta `storage:link` para servirlos desde `/storage`.
- El stack usa MySQL dentro de Sail; si prefieres otro motor, ejecuta `php artisan sail:install` nuevamente con los servicios que necesites.
- Ejecuta `./vendor/bin/sail npm run dev` si quieres recompilar los assets del frontend tras cambios en CSS/JS.
