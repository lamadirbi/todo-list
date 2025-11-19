# Personal Todolist

A simple Laravel application for managing personal tasks.

## First-Time Setup and Launch Steps

1. Clone the repository:
   ```
   git clone https://github.com/lamadirbi/personal-todolist.git
   cd personal-todolist
   ```

2. Install PHP dependencies:
   ```
   composer install
   ```

3. Install Node.js dependencies:
   ```
   npm install
   ```

4. Copy the environment file:
   ```
   cp .env.example .env
   ```

5. Generate application key:
   ```
   php artisan key:generate
   ```

6. Run database migrations:
   ```
   php artisan migrate
   ```

7. Build assets:
   ```
   npm run build
   ```

8. Start the development server:
   ```
   php artisan serve
   ```

9. In another terminal, run the frontend dev server:
   ```
   npm run dev
   ```

The application will be available at http://localhost:8000

## Features

- Create, read, update, delete tasks
- Simple and clean UI built with Laravel and Bootstrap

## Requirements

- PHP 8.1 or higher
- Composer
- Node.js and npm
- MySQL or another database supported by Laravel
