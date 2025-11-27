# Ticket workflow (Laravel + Sail)

Laravel 12 application to coordinate users and agents in a ticket workflow with authentication, document uploads, requests, and basic notifications.

## Requirements

- Docker Desktop (Sail uses containers for PHP/MySQL)
- Node 18+ (only needed to compile Breeze assets if you edit the frontend)

## Setup

```
cp .env.example .env
./vendor/bin/sail up -d        # starts PHP + MySQL
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
```

The app is available at `http://localhost` (port 80 by default within Sail). If you need another port, adjust `APP_PORT` before starting the containers.

## Seed Credentials

- User: `user@example.com` / `user123`
- Agent: `agent@example.com` / `agent123`
- You can also register from `/register` and choose a role (user/agent).

## Features

- Login/registration with differentiated roles using Laravel Breeze.
- Users create tickets with type (1/2/3), transport mode (air/land/sea), product, and countries.
- Status flow `new → in_progress → completed`, controlled by the assigned agent.
- Agents take tickets, request additional documentation, and mark requests as complete when users upload files.
- Users upload documents (10 MB max) linked to specific requests or as general attachments.
- Persistent notifications for users/agents on key changes (ticket created, assigned, documentation uploaded, etc.).

## Key Routes

- `/dashboard`: main view with tickets and recent notifications.
- `/tickets`: complete listing (agents see all, users only see their own).
- `/tickets/{ticket}`: ticket details with actions according to role.

## Notes

- Files are saved in `storage/app/public/tickets/{ticket_id}`. Run `storage:link` to serve them from `/storage`.
- The stack uses MySQL within Sail; if you prefer another engine, run `php artisan sail:install` again with the services you need.
- Run `./vendor/bin/sail npm run dev` if you want to recompile frontend assets after CSS/JS changes.
