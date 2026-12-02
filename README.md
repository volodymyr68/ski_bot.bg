<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Docker

The Docker image contains PHP 8.6, Apache, Composer dependencies, and the built frontend assets. Docker Compose starts two containers locally:

- `app` serves Laravel on `http://localhost:8000`.
- `scheduler` runs Laravel's scheduler continuously. It shares the persistent `storage` volume with `app`, so the MadelineProto session survives container restarts.

### Run locally

1. Make sure `.env` exists and has `APP_KEY`, `TELEGRAM_BOT_KEY`, and `TELEGRAM_CHANNEL_ID` set. Generate an application key with `php artisan key:generate` if needed.
2. Start both containers:

   ```sh
   docker compose up --build -d
   ```

3. Check scheduler logs:

   ```sh
   docker compose logs -f scheduler
   ```

The weather post is scheduled for 09:00 in `Europe/Sofia`, as configured in `routes/console.php`.

### Deploy to Render

Create a **Web Service**, connect the repository, and select **Docker** as the runtime. Render uses the root `Dockerfile`; its default command starts Apache and Laravel's scheduler under Supervisor. Configure `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, `TELEGRAM_BOT_KEY`, and `TELEGRAM_CHANNEL_ID` as Render environment variables. The bot does not need a database for sessions, cache, or queues.

Attach a persistent disk mounted at `/var/www/html/storage` and keep the service at one instance. This disk preserves the MadelineProto session. Render's free web instances do not provide persistent disks and can spin down, so they cannot reliably run this scheduled bot. A persistent disk requires a paid service plan. See Render's [Docker guide](https://render.com/docs/docker), [persistent disk documentation](https://render.com/docs/disks), and [free instance limitations](https://render.com/docs/free).
