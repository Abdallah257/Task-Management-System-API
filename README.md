# Task Management System API 🚀

RESTful API built with **Laravel 12**, **Laravel Sanctum Authentication**, **Invokable Single-Action Controllers**, **Service Layer Pattern**, **Form Requests**, **API Resources**, **Soft Deletes**, and **Feature Tests**.

---

## 🛠️ Architecture & Best Practices

1. **Invokable Single-Action Controllers**:
   * Each controller handles a single action (`__invoke`) under `app/Http/Controllers/Api/V1/`.
2. **Service Layer Pattern**:
   * Business logic is decoupled from controllers into dedicated services (`AuthService`, `ProjectService`, `TaskService`, `DashboardService`).
3. **Standardized ApiResponse Trait**:
   * Uniform JSON responses across all endpoints using `ApiResponse` trait (`success()`, `error()`).
4. **API Resources & Resource Collections**:
   * Data outputs are cleanly transformed using dedicated resources (`UserResource`, `ProjectResource`, `ProjectCollection`, `TaskResource`, `TaskCollection`, `DashboardResource`).
5. **Form Request Validation**:
   * Explicit validation rules for all requests.
6. **Authentication via Laravel Sanctum**:
   * Secure token authentication (`Bearer Token`).
7. **Soft Deletes**:
   * Enabled on Projects and Tasks (`SoftDeletes`).

---

## 📂 Folder Structure

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/V1/
│   │   │   ├── Auth/ (RegisterController, LoginController, LogoutController)
│   │   │   ├── Projects/ (ListProjectsController, StoreProjectController, ...)
│   │   │   ├── Tasks/ (ListTasksController, StoreTaskController, ...)
│   │   │   ├── Notifications/ (ListNotificationsController, MarkNotificationReadController)
│   │   │   └── Dashboard/ (GetDashboardStatsController)
│   │   ├── Requests/Api/V1/ (Auth, Projects, Tasks)
│   │   └── Resources/Api/V1/ (Auth, Projects, Tasks, Notifications, Dashboard)
│   ├── Jobs/ (CheckOverdueTasksJob)
│   ├── Notifications/ (TaskOverdueNotification)
│   ├── Models/ (User, Project, Task)
│   ├── Services/ (AuthService, ProjectService, TaskService, NotificationService, DashboardService)
│   └── Traits/ (ApiResponse)
├── database/
│   ├── factories/ (ProjectFactory, TaskFactory)
│   ├── migrations/
│   └── seeders/ (DatabaseSeeder)
├── routes/
│   ├── api/v1/ (auth, projects, tasks, notifications, dashboard)
│   ├── api.php (Dynamic Route Autoloader)
│   └── console.php (Artisan Command & Hourly Schedule)
├── tests/Feature/ (AuthTest, ProjectTest, TaskTest, OverdueTaskJobTest, DashboardTest)
└── Task_Management_System_API.postman_collection.json
```

---

## 💻 Installation & Setup

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd Task-Management-System-API
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Configure Environment File**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run Database Migrations & Seeders**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Start Local Development Server**:
   ```bash
   php artisan serve
   ```

Default Demo Credentials created by seeder:
- **Email**: `test@example.com`
- **Password**: `password`

---

## 🧪 Running Automated Tests

Run the full suite of feature tests:
```bash
php artisan test
```

---

## 📑 API Endpoints Summary

### Authentication (`/api/v1/auth`)
- `POST /api/v1/auth/register` - Register a new user
- `POST /api/v1/auth/login` - Login and retrieve Sanctum token
- `POST /api/v1/auth/logout` - Logout and revoke current token `[Protected]`

### Projects Module (`/api/v1/projects`) `[Protected]`
- `GET /api/v1/projects` - List paginated user projects (with task count)
- `POST /api/v1/projects` - Create project (`name`, `description`, `status`: `active`|`completed`|`archived`)
- `GET /api/v1/projects/{project}` - View project details with tasks
- `PUT/PATCH /api/v1/projects/{project}` - Update project
- `DELETE /api/v1/projects/{project}` - Soft delete project

### Tasks Module (`/api/v1/tasks`) `[Protected]`
- `GET /api/v1/tasks` - List tasks with query filters (`status`, `priority`, `search`, `project_id`)
- `POST /api/v1/tasks` - Create task (`project_id`, `title`, `description`, `priority`, `status`, `due_date`)
- `GET /api/v1/tasks/{task}` - View task details
- `PUT/PATCH /api/v1/tasks/{task}` - Update task
- `DELETE /api/v1/tasks/{task}` - Soft delete task

### Dashboard Module (`/api/v1/dashboard`) `[Protected]`
- `GET /api/v1/dashboard` - Get aggregated metrics:
  - `total_projects`
  - `active_projects`
  - `total_tasks`
  - `completed_tasks`
  - `pending_tasks`
### Notifications Module (`/api/v1/notifications`) `[Protected]`
- `GET /api/v1/notifications` - List user notifications (query `?unread=true` to filter unread)
- `PATCH /api/v1/notifications/{id}/read` - Mark a specific notification as read
- `PATCH /api/v1/notifications/read` - Mark all notifications as read

### Queue Job & Overdue Task Notifications ⏰
- **Queue Job**: `App\Jobs\CheckOverdueTasksJob` checks tasks past their `due_date` with `todo` or `in_progress` status.
- **Notification**: `App\Notifications\TaskOverdueNotification` saves notifications into the `notifications` database table.
- **Artisan Command**: Run `php artisan tasks:check-overdue` to trigger the check manually.
- **Scheduler**: Automatically scheduled to run `hourly()`.

---

## 📬 Postman Collection

Import `Task_Management_System_API.postman_collection.json` into Postman to test all endpoints. Login automatically saves `auth_token` into environment variables.
