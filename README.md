# My Laravel Project

This is a Laravel project for managing pizzas. It allows users to create, view, and manage pizza entries.

## Features

-   Create new pizzas
-   View list of pizzas
-   See pizza details
-   Blade templates for the frontend

## Installation

1. Clone the repository:

```bash
git clone https://github.com/renzjohncuizon/my-laravel-project.git
```

2. Navigate to the project folder:

```bash
cd my-laravel-project
```

3. Install PHP dependencies via Composer:

```bash
composer install
```

4. Install Node.js dependencies (optional, if using frontend build tools):

```bash
npm install
```

5. Copy the .env file and set your environment variables:

```bash
cp .env.example .env
```

6. Generate application key:

```bash
php artisan key:generate
```

7. Run database migrations:

```bash
php artisan migrate
```

8. Serve the application:

```bash
php artisan serve
```

Visit http://127.0.0.1:8000 in your browser to see the project running.

License

This project is open-source and free to use.
