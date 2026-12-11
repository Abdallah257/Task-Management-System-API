# Task Management System API

A production-structured RESTful API built with **Laravel 12** and **PHP 8.2+** for managing user projects, tasks, dashboard analytics, and automated overdue task notifications. Designed around **Clean Architecture**, **Invokable Single-Action Controllers**, a decoupled **Service Layer**, **Laravel Sanctum** authentication, and **PHPUnit Feature Tests**.

---

## Key Features

- **Token Authentication (`Laravel Sanctum`):** User registration, login, and token revocation via Bearer tokens.
- **Dynamic Versioned Routing:** Automatic recursive route loading under `routes/api/v1/` with directory-based URL prefixing.
- **Project & Task Management:** Full CRUD endpoints with user ownership enforcement, soft deletes, pagination, and task filtering (`project_id`, `status`, `priority`, `search`/`title`).
- **Dashboard Analytics:** Aggregated project and task metrics (`total_projects`, `active_projects`, `total_tasks`, `completed_tasks`, `pending_tasks`, `overdue_tasks`).
- **Automated Overdue Notifications:** Queued `CheckOverdueTasksJob` dispatched hourly via Laravel's Scheduler (and manually via `php artisan tasks:check-overdue`) storing database notifications (`TaskOverdueNotification`).
- **Localization Middleware:** `SetApiLanguage` middleware resolving `Accept-Language` headers (`en`, `ar`).
- **Automated Feature Test Suite:** PHPUnit 11 feature tests covering authentication, projects, tasks, dashboard stats, and overdue task jobs.

---

## Technology Stack

- **Runtime & Framework:** PHP `^8.2`, Laravel `^12.0`
- **Authentication:** Laravel Sanctum `^4.0`
- **Database:** SQLite / MySQL (Eloquent ORM + Migrations + Factories)
- **Queues & Scheduling:** Laravel Queues (`database` driver by default) & Task Scheduler
- **Testing & API Tooling:** PHPUnit `^11.5`, Mockery, Faker, Postman Collection

---

## Architecture Overview

```text
Request -> SetApiLanguage / auth:sanctum -> Form Request -> Invokable Controller -> Service Layer -> Eloquent Model -> API Resource + ApiResponse Trait
```

```text
├── app/
│   ├── Helpers/ApiResponder.php
│   ├── Http/
│   │   ├── Controllers/Api/V1/
│   │   │   ├── Auth/           # Register, Login, Logout
│   │   │   ├── Projects/       # List, Show, Store, Update, Delete
│   │   │   ├── Tasks/          # List, Show, Store, Update, Delete
│   │   │   ├── Notifications/  # List, MarkNotificationRead
│   │   │   └── Dashboard/      # GetDashboardStats
│   │   ├── Middleware/SetApiLanguage.php
│   │   ├── Requests/Api/V1/    # Auth, Projects, Tasks validation
│   │   └── Resources/Api/V1/   # Auth, Projects, Tasks, Notifications, Dashboard
│   ├── Jobs/CheckOverdueTasksJob.php
│   ├── Models/                 # User, Project, Task
│   ├── Notifications/TaskOverdueNotification.php
│   ├── Services/               # Auth, Projects, Tasks, Notifications, Dashboard
│   └── Traits/ApiResponse.php
├── database/
│   ├── factories/              # ProjectFactory, TaskFactory, UserFactory
│   ├── migrations/             # users, cache, jobs, projects, tasks, tokens, notifications
│   └── seeders/DatabaseSeeder.php
├── routes/
│   ├── api.php                 # Dynamic v1 recursive route autoloader
│   ├── api/v1/                 # auth, projects, tasks, notifications, dashboard
│   └── console.php             # tasks:check-overdue command & hourly schedule
├── tests/Feature/              # AuthTest, ProjectTest, TaskTest, DashboardTest, OverdueTaskJobTest
└── Task_Management_System_API.postman_collection.json
```

---

## Requirements

- PHP `>= 8.2`
- Composer `>= 2.x`
- SQLite or MySQL `>= 8.0`

---

## Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/Abdallah257/Task-Management-System-API.git
   cd Task-Management-System-API
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Update database credentials in `.env` if using MySQL instead of the default SQLite connection (`DB_CONNECTION=sqlite`).

4. **Run database migrations**
   ```bash
   php artisan migrate
   ```

5. **Start the application & queue worker**
   ```bash
   php artisan serve
   php artisan queue:work
   ```

6. **Run overdue task notifications manually or via scheduler**
   ```bash
   php artisan tasks:check-overdue
   # Or run Laravel's scheduler in development:
   php artisan schedule:work
   ```

---

## Database Schema Summary

- **`projects`**: `id`, `user_id` (FK -> `users`), `name`, `description`, `status` (`active` | `completed` | `archived`), timestamps, `deleted_at`.
- **`tasks`**: `id`, `project_id` (FK -> `projects`), `title`, `description`, `priority` (`low` | `medium` | `high`), `status` (`todo` | `in_progress` | `done`), `due_date`, timestamps, `deleted_at`.
- **`notifications`** & **`personal_access_tokens`**: Standard Laravel database notifications and Sanctum tokens.

---

## API Endpoints (`/api/v1`)

All protected routes require `Authorization: Bearer <token>` and accept `Accept: application/json` plus optional `Accept-Language: en|ar`.

### Authentication
| Method | Endpoint | Auth | Description |
| :--- | :--- | :---: | :--- |
| `POST` | `/api/v1/auth/register` | Public | Register a new user and issue a Sanctum token |
| `POST` | `/api/v1/auth/login` | Public | Authenticate user and issue a Sanctum token |
| `POST` | `/api/v1/auth/logout` | Bearer | Revoke current access token |

### Projects
| Method | Endpoint | Auth | Description |
| :--- | :--- | :---: | :--- |
| `GET` | `/api/v1/projects` | Bearer | List authenticated user's projects (paginated, with `tasks_count`) |
| `POST` | `/api/v1/projects` | Bearer | Create a project (`name`, optional `description`, `status`) |
| `GET` | `/api/v1/projects/{project}` | Bearer | Show project details with tasks (owner-scoped) |
| `PUT` / `PATCH` | `/api/v1/projects/{project}` | Bearer | Update a project (owner-scoped) |
| `DELETE` | `/api/v1/projects/{project}` | Bearer | Soft-delete a project (owner-scoped) |

### Tasks
| Method | Endpoint | Auth | Description |
| :--- | :--- | :---: | :--- |
| `GET` | `/api/v1/tasks` | Bearer | List user's tasks (supports `project_id`, `status`, `priority`, `search` / `title`) |
| `POST` | `/api/v1/tasks` | Bearer | Create a task inside a user-owned project |
| `GET` | `/api/v1/tasks/{task}` | Bearer | Show task details |
| `PUT` / `PATCH` | `/api/v1/tasks/{task}` | Bearer | Update a task |
| `DELETE` | `/api/v1/tasks/{task}` | Bearer | Soft-delete a task |

### Dashboard & Notifications
| Method | Endpoint | Auth | Description |
| :--- | :--- | :---: | :--- |
| `GET` | `/api/v1/dashboard` | Bearer | Aggregate project and task statistics for the authenticated user |
| `GET` | `/api/v1/notifications` | Bearer | List user notifications |
| `PATCH` | `/api/v1/notifications/{id?}/read` | Bearer | Mark a specific notification or all notifications as read |

---

## Testing & Postman

Run the PHPUnit feature test suite:

```bash
php artisan test
```

A ready-to-import Postman collection is included in the repository root:
`Task_Management_System_API.postman_collection.json`

---

## License

This project is open-sourced under the [MIT License](LICENSE).
