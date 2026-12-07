# Task Manager

A task management web app built with Laravel. Users register an account, log in, and manage their own to-do list: create tasks with a due date, edit them, mark them completed or pending, and delete them. Every user can only see and change their own tasks.

Authentication and authorization are built by hand with Laravel's own tools, without a starter kit such as Breeze.

## Features

- Register, log in and log out, with "Remember me" support
- Pages are protected with `guest` and `auth` middleware
- Create, view, edit and delete tasks
- Each task has a title, description, due date and status (pending or completed)
- Mark a task as completed or pending with one click
- Form validation with clear error messages
- Each user sees only their own tasks
- Opening, editing, deleting or changing the status of another user's task is blocked (403 Forbidden) by a policy
- Automated feature tests (Pest)

## Built With

- Laravel 13 (MVC, Eloquent ORM, migrations, form requests, policies)
- Blade templates and a shared layout component
- Tailwind CSS (via Vite)
- MySQL (SQLite also works)
- Pest (testing)

## Requirements

- PHP 8.3 or higher and Composer
- Node.js and npm
- MySQL or SQLite

## Setup

```bash
git clone https://github.com/Mhubzy/managing-task.git
cd managing-task
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Then set up a database.

**SQLite:**

```bash
touch database/database.sqlite
```

Make sure `DB_CONNECTION=sqlite` is set in `.env`.

**MySQL:** create an empty database named `managing_task`, then set these in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=managing_task
DB_USERNAME=root
DB_PASSWORD=
```

Then:

```bash
php artisan migrate
npm run build
```

## Running the App

```bash
php artisan serve
```

Open http://localhost:8000 and register an account to start adding tasks.

While developing, run `npm run dev` in a second terminal so Tailwind styles update as you edit. If you use Laravel Herd, the app is served automatically at `managing-task.test`.

## Running the Tests

```bash
php artisan test
```

The tests use an in-memory SQLite database, so they never touch your real data. They check that:

- guests are redirected to the login page
- an owner can view their own task
- another user gets 403 when viewing, updating, deleting or changing the status of someone else's task, and nothing changes in the database
- each user sees only their own tasks
- creating a task saves the logged-in user's id
- redirects guests to register
- logged-in users end up on the task list.

## Project Structure

| Part | File |
|---|---|
| Models | `app/Models/Task.php`, `app/Models/User.php` |
| Controllers | `app/Http/Controllers/TaskController.php`, `RegisterController.php`, `LoginController.php` |
| Form requests | `app/Http/Requests/TaskRequest.php`, `RegisterRequest.php` |
| Policy | `app/Policies/TaskPolicy.php` |
| Routes | `routes/web.php` |
| Views | `resources/views/tasks/`, `resources/views/auth/` |
| Layout | `resources/views/components/layout.blade.php` |
| Tests | `tests/Feature/TaskAuthorizationTest.php` |

## How Task Privacy Works

Each task stores the id of the user who owns it in a `user_id` column, linked to the `users` table. The task list loads only the logged-in user's tasks through `Auth::user()->tasks()`, and new tasks are created through the same relationship, so the owner can't be faked from the form.

For a single task, the controller calls `Gate::authorize()` before it shows, edits, deletes or changes the status of a task. `TaskPolicy` allows the action only when the task's `user_id` matches the logged-in user's id. Otherwise Laravel stops the request with a 403 Forbidden error.

## Author

Adeshina Mubarak (Mhubzy)
