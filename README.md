# Laravel Webapp

A Laravel online store using the following stack:

- **Backend:** Laravel (PHP)
- **Database:** PostgreSQL
- **Frontend:**
  - Laravel Blade (base templates)
  - Tailwind CSS (utility-first styling)
  - Alpine.js (lightweight interactivity)
  - Livewire (dynamic components)

## Prerequisites

- **PHP 8.4+** and **Composer** — [Install via php.new](https://php.new) or [Laravel Herd](https://herd.laravel.com) (Herd: pick PHP 8.4 in the UI)
- **Node.js** and **npm** — for Vite and frontend assets
- **PostgreSQL** — or use Docker Sail (see below)

## Setup

### Option 1: With Docker (Sail)

1. **Start Docker Desktop** on your machine.

2. **Install Sail and configure PostgreSQL:**
   ```bash
   composer install
   php artisan sail:install --with=pgsql
   ```

3. **Start the containers:**
   ```bash
   ./vendor/bin/sail up
   ```

4. **Run migrations** (in another terminal):
   ```bash
   ./vendor/bin/sail artisan migrate
   ```

5. **Install frontend dependencies and build:**
   ```bash
   ./vendor/bin/sail npm install
   ./vendor/bin/sail npm run build
   ```

6. Visit **http://localhost** (or the URL Sail shows).

### Option 2: Local PHP + PostgreSQL

Use **PHP 8.4+** on your machine (`php -v`). On Windows, install via [php.new](https://php.new), [Laravel Herd](https://herd.laravel.com), or another stack, then ensure `php` is on your `PATH`.

1. **Install dependencies:**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. **Configure PostgreSQL** in `.env`:
   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=laravel
   DB_USERNAME=your_user
   DB_PASSWORD=your_password
   ```

3. **Create the database** and run migrations:
   ```bash
   php artisan migrate
   ```

4. **Install frontend dependencies:**
   ```bash
   npm install
   npm run build
   ```

5. **Start the dev server:**
   ```bash
   composer run dev
   ```
   Or separately: `php artisan serve` and `npm run dev`.

6. Visit **http://localhost:8000**.

## Project Structure

- `app/Livewire/` — Livewire components
- `resources/views/` — Blade templates
- `resources/views/layouts/app.blade.php` — Base layout
- `resources/css/app.css` — Tailwind CSS
- `resources/js/app.js` — Alpine.js entry


## Development

- **Blade:** `resources/views/**/*.blade.php`
- **Livewire:** `app/Livewire/*.php` and `resources/views/livewire/*.blade.php`
- **Tailwind:** Edit `resources/css/app.css` or use classes in Blade
- **Alpine.js:** Use `x-data`, `x-show`, `@click`, etc. in Blade

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
