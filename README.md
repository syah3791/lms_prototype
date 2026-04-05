# LMS Prototype

This project is a simple Learning Management System (LMS) prototype built using Laravel and Vue.js.

## How to Run the Project

Follow the steps below to run the project in your local environment:

1. **Clone the Repository**

    ```bash
    git clone <repository-url>
    cd lms_prototype
    ```

2. **Install Backend Dependencies**
   Ensure you have PHP (>= 8.3) and Composer installed.

    ```bash
    composer install
    ```

3. **Install Frontend Dependencies**
   Ensure you have Node.js and NPM installed.

    ```bash
    npm install
    ```

4. **Environment Configuration**
   Copy the `.env.example` file to `.env` and adjust your database configuration.

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5. **Database Migration & Seeding**
   Run migrations to create tables and seed initial data (materials & quizzes).

    ```bash
    php artisan migrate --seed
    ```

6. **Run the Application**
   You can run both the backend and frontend servers simultaneously using:
    ```bash
    composer run dev
    ```
    Or run them separately:
    ```bash
    php artisan serve
    # And in another terminal:
    npm run dev
    ```

## Technologies Used

- **Backend:** [Laravel 13](https://laravel.com) (PHP 8.3+)
- **Frontend:** [Vue 3](https://vuejs.org) with [Inertia.js](https://inertiajs.com)
- **Styling:** [Tailwind CSS](https://tailwindcss.com)
- **Build Tool:** [Vite](https://vitejs.dev)
- **Authentication:** Laravel Breeze & Sanctum
- **Database:** MySQL/PostgreSQL/SQLite

## Project Structure (Optional)

Here is a brief overview of the main folder structure:

- `app/Http/Controllers`: Contains backend logic for Materials, Quizzes, and Admin.
- `app/Models`: Database model definitions (User, Material, Quiz, Question, etc.).
- `database/migrations`: Database table schema definitions.
- `resources/js/Pages`: Vue components serving as application pages.
- `resources/js/Components`: Reusable UI components (Navbar, Button, etc.).
- `routes/web.php`: Application route definitions.
- `tests/`: Contains unit and feature tests.
