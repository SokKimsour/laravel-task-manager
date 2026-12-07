# Task Manager - Laravel Learning Project

A clean, modern **Task Management application** built with **Laravel 12** demonstrating the core **MVC (Model-View-Controller)** pattern, **Authentication**, **Form Request Validation**, and **Database Relationships**.

---

## 🏗️ Architecture & Design Patterns

This project follows Laravel's industry-standard architecture:

```
[Browser / User]
       │
       ▼ (HTTP Request: e.g. GET /tasks or POST /register)
[Routes: routes/web.php]
       │
       ▼ (Passed through Middleware: 'auth' or 'guest')
[Controllers: app/Http/Controllers/]
   ├── AuthController.php (Login, Register, Logout)
   └── TaskController.php (CRUD actions on Tasks)
       │
       ├──► [Form Request: app/Http/Requests/StoreTaskReguest.php] (Validates & sanitizes input)
       ├──► [Models & Eloquent: app/Models/Task.php & User.php] (Database ORM queries)
       └──► [Service Layer: app/Services/TaskService.php] (Reusable business logic)
       │
       ▼ (Returns rendered HTML or Redirect)
[Views: resources/views/]
   ├── auth/ (login.blade.php, register.blade.php)
   └── tasks/ (index.blade.php, create.blade.php, edit.blade.php)
```

---

## 📂 The MVC Breakdown

### 1. Model (`app/Models/`)
Models represent database tables and define data structures and relationships using **Eloquent ORM**.

* **[User.php](app/Models/User.php)**: 
  * Extends `Authenticatable` for session login.
  * Defines a **One-to-Many** relationship: `tasks()` -> `$this->hasMany(Task::class)`.
  * Protects sensitive attributes (`password`, `remember_token`) via `#[Hidden]`.
* **[Task.php](app/Models/Task.php)**:
  * Defines `$fillable = ['user_id', 'title', 'description', 'status']` to prevent mass-assignment vulnerabilities.
  * Defines the inverse **Belongs-To** relationship: `user()` -> `$this->belongsTo(User::class)`.

### 2. View (`resources/views/`)
Views handle presentation using Laravel's **Blade** templating engine.

* **`auth/register.blade.php`**: Registration form with CSRF token (`@csrf`) and inline validation errors (`@error`).
* **`auth/login.blade.php`**: Login form with credentials check.
* **`tasks/index.blade.php`**: Lists the current user's tasks with status badges and quick action buttons (Edit, Delete).
* **`tasks/create.blade.php`**: Form to submit new tasks.
* **`tasks/edit.blade.php`**: Form to update an existing task (using `@method('PUT')`).

### 3. Controller (`app/Http/Controllers/`)
Controllers handle incoming HTTP requests, coordinate business logic, and return responses.

* **[AuthController.php](app/Http/Controllers/AuthController.php)**:
  * Manages user registration, credential authentication (`Auth::attempt`), session regeneration (preventing Session Fixation), and logout (`Auth::logout`).
* **[TaskController.php](app/Http/Controllers/TaskController.php)**:
  * Resourceful controller managing Task CRUD.
  * Enforces **User Ownership Authorization**: Ensures users can only view, edit, and delete their own tasks (`$request->user()->tasks()->findOrFail($id)`).

---

## 🛡️ Other Key Patterns Used

### Form Request Validation (`app/Http/Requests/`)
* **[StoreTaskReguest.php](app/Http/Requests/StoreTaskReguest.php)**:
  * Separates validation rules away from the controller ("Thin Controller" principle).
  * Validates `title` (required, max 255), `description` (nullable), and `status` (in: `pending,completed`).

### Service Layer Pattern (`app/Services/`)
* **[TaskService.php](app/Services/TaskService.php)**:
  * Encapsulates task creation logic so it can be reused across Web controllers, API endpoints, or CLI commands.

### Database Migrations (`database/migrations/`)
* `create_users_table`: Creates user table with authentication credentials.
* `create_tasks_table`: Creates tasks with `title`, `description`, `status`.
* `add_user_id_to_tasks_table`: Adds foreign key `user_id` referencing `users.id` with `nullOnDelete()`.

---

## 🚀 Routes Summary

| Method | URI | Controller Action | Middleware | Description |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | Redirects to `/tasks` | - | Root redirect |
| `GET` | `/register` | `AuthController@showRegister` | `guest` | Show registration form |
| `POST` | `/register` | `AuthController@register` | `guest` | Process registration |
| `GET` | `/login` | `AuthController@showLogin` | `guest` | Show login form |
| `POST` | `/login` | `AuthController@login` | `guest` | Authenticate user |
| `POST` | `/logout` | `AuthController@logout` | `auth` | Log user out |
| `GET` | `/tasks` | `TaskController@index` | `auth` | List logged-in user's tasks |
| `GET` | `/tasks/create` | `TaskController@create` | `auth` | Show new task form |
| `POST` | `/tasks` | `TaskController@store` | `auth` | Save new task |
| `GET` | `/tasks/{task}/edit` | `TaskController@edit` | `auth` | Show edit form |
| `PUT` | `/tasks/{task}` | `TaskController@update` | `auth` | Update existing task |
| `DELETE`| `/tasks/{task}` | `TaskController@destroy`| `auth` | Delete task |

---

## 🛠️ How to Run Locally

1. **Clone repository & install dependencies**:
   ```bash
   composer install
   ```
2. **Environment configuration**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Run database migrations**:
   ```bash
   php artisan migrate
   ```
4. **Start local development server**:
   ```bash
   php artisan serve
   ```
5. Open your browser at `http://127.0.0.1:8000`.
