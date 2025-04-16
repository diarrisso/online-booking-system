# Laravel + Vue.js with Inertia.js Project

This project is built using Laravel as the backend framework, Vue.js for the frontend, and Inertia.js to connect them
without requiring a traditional API.

Follow these steps to set up the project on your local machine:

## Prerequisites

- PHP 8.0 or higher
- Composer
- Node.js and NPM
- MySQL or another supported database
- Understanding of Laravel, Vue.js, and Inertia.js

## Installation

### 1. Install PHP Dependencies

```
composer install
```

### 2. Install JavaScript Dependencies

```
npm install
```

### 3. Configure Environment Variables

Copy the example environment file and configure it with your settings:

```
cp .env.example .env
```

Edit the `.env` file to set up your database connection, application key, and other environment variables.

### 4. Generate Application Key

```
php artisan key:generate
```

### 5. Set Up Database

Run migrations and seed the database:

```
php artisan migrate --seed
```

### 6. Start Development Server

Run these commands in separate terminal windows:

```
composer run dev
```

The application will be accessible at [http://localhost:8000](http://localhost:8000).

## Technology Stack

This project uses:

- **Laravel**: Backend PHP framework
- **Vue.js**: Frontend JavaScript framework
- **Inertia.js**: The glue that connects Laravel 12 and Vue without requiring a traditional API
- **Tailwind CSS**: Utility-first CSS framework for styling

## Working with Inertia.js

Inertia.js allows you to create single-page applications using classic server-side routing and controllers. When working
with this project:

- Backend routes are defined in Laravel's `routes/web.php`
- Controllers return Inertia responses that render Vue components
- Vue components are located in the `resources/js/Pages` directory
- No API endpoints needed for basic CRUD operations

## Troubleshooting

If you encounter any issues during installation, please check the Laravel, Vue.js, or Inertia.js documentation or open
an issue in this repository.
