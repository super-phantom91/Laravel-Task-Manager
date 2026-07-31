# Task Manager

A simple Laravel task management web app with project filtering and drag-and-drop priority ordering.

## Requirements

- PHP **8.3+** with extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- Composer 2
- Node.js 18+ and npm
- MySQL 8.0+ (or MariaDB 10.6+)

This project targets **Laravel 11+** (currently Laravel 13) and PHP 8.3+.

## Features

- Create, edit, and delete tasks (name, priority, timestamps)
- Assign tasks to projects
- Filter the task list by project (dropdown)
- Drag and drop to reorder tasks; priority updates automatically (`#1` at the top)
- Data stored in MySQL

## Setup

### 1. Install PHP dependencies

```bash
cd temp-laravel
composer install
```

### 2. Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and point Laravel at your MySQL database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database if it does not exist:

```sql
CREATE DATABASE task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Migrate (and optionally seed sample data)

```bash
php artisan migrate
php artisan db:seed
```

### 4. Front-end assets

```bash
npm install
npm run build
```

For local development with hot reload:

```bash
npm run dev
```

### 5. Run the app

```bash
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

Or run server + Vite together:

```bash
composer run dev
```

## Usage

1. Create a project with the **New project** form (or use seeded projects).
2. Select a project from the dropdown to view only that project's tasks.
3. Add tasks with **Create task**.
4. Drag the `⋮⋮` handle to reorder; priorities renumber from `#1` at the top.
5. Use **Edit** / **Delete** on each row as needed.

## Deploying

Typical production steps on a Linux VPS or shared host with PHP-FPM + Nginx/Apache:

1. Clone or upload the project (exclude `node_modules` and `vendor` if you install on the server).
2. Set `APP_ENV=production`, `APP_DEBUG=false`, and a real `APP_URL`.
3. Configure MySQL credentials in `.env`.
4. Run:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5. Point the web server document root at `public/`.
6. Ensure `storage/` and `bootstrap/cache/` are writable by the web server user.

Example Nginx `root`:

```nginx
root /var/www/task-manager/public;
```

## Project structure (app code)

| Path | Purpose |
|------|---------|
| `app/Models/Project.php`, `Task.php` | Eloquent models & relationships |
| `app/Http/Controllers/` | HTTP actions |
| `app/Http/Requests/` | Form validation |
| `database/migrations/` | MySQL schema |
| `resources/views/tasks/` | Blade UI |
| `resources/js/app.js` | SortableJS drag-and-drop |

## License

MIT
