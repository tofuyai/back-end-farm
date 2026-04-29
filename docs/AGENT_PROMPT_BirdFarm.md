# 🐦 AGENT PLANNING PROMPT
# Sistem Informasi Manajemen Peternakan Burung
# Tech Stack: Laravel 11 + MySQL | Agent: Antigravity

---

## 📋 PROJECT OVERVIEW

Build a **Bird Farm Management Information System** with:
- **Backend**: Laravel 11 REST API (PHP)
- **Frontend Web**: Laravel Blade + Alpine.js (Admin only)
- **Database**: MySQL
- **Push Notification**: Firebase Cloud Messaging (FCM)
- **Auth**: Laravel Sanctum (token-based for API, session for web)

**Two roles:**
- `admin` → full access via **Web** (+ mobile read-only)
- `karyawan` → access via **Mobile API only** (Flutter consumes the API)

---

## 🏗️ ARCHITECTURE RULES (Clean Architecture)

Follow this strict layered structure. Do NOT put business logic in controllers.

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Web/          ← Admin web controllers (Blade views)
│   │   └── Api/          ← API controllers (JSON responses for mobile)
│   ├── Requests/         ← Form Request validation (one per action)
│   ├── Resources/        ← API Resource transformers
│   └── Middleware/       ← Custom middleware (RoleMiddleware, etc.)
├── Services/             ← ALL business logic lives here
│   ├── TaskService.php
│   ├── ScheduleService.php
│   ├── NotificationService.php
│   └── ...
├── Repositories/         ← Database query abstraction
│   ├── Interfaces/       ← Repository contracts/interfaces
│   └── Eloquent/         ← Eloquent implementations
├── Models/               ← Eloquent models (relationships only, no logic)
├── Jobs/                 ← Queued jobs (FCM sending, task generation)
└── Observers/            ← Model observers
```

**Rules:**
- Controllers → only handle HTTP, call Service, return response
- Services → contain all business logic, call Repository
- Repositories → only DB queries, return Models or Collections
- Models → only define relationships, casts, fillable
- Use Interfaces for Repositories (dependency injection)
- Every endpoint must have a dedicated FormRequest class
- Use API Resources for all JSON responses

---

## 🗄️ DATABASE SCHEMA

Generate migrations in this exact order (respect foreign keys):

### 1. users
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
name                VARCHAR(100) NOT NULL
email               VARCHAR(100) UNIQUE NOT NULL
password            VARCHAR(255) NOT NULL
role                ENUM('admin','karyawan') NOT NULL
phone               VARCHAR(20) NULL
fcm_token           TEXT NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

### 2. bird_types
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
name                VARCHAR(100) NOT NULL
description         TEXT NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

### 3. cages
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
name                VARCHAR(50) NOT NULL
capacity            INT NOT NULL
current_count       INT DEFAULT 0
cleanliness_status  ENUM('bersih','perlu_dibersihkan') DEFAULT 'bersih'
notes               TEXT NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

### 4. birds
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
cage_id             INT NOT NULL  →  FK cages.id
bird_type_id        INT NOT NULL  →  FK bird_types.id
code                VARCHAR(50) UNIQUE NOT NULL
birth_date          DATE NULL
gender              ENUM('jantan','betina','unknown') DEFAULT 'unknown'
health_status       ENUM('sehat','sakit','perawatan','mati') DEFAULT 'sehat'
notes               TEXT NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

### 5. schedules
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
cage_id             INT NOT NULL  →  FK cages.id
created_by          INT NOT NULL  →  FK users.id
type                ENUM('pakan','kebersihan','vaksin','vitamin') NOT NULL
title               VARCHAR(150) NOT NULL
scheduled_time      TIME NOT NULL
repeat_type         ENUM('daily','weekly','once') NOT NULL
scheduled_date      DATE NULL       (only if repeat_type = 'once')
day_of_week         TINYINT NULL    (0=Senin ... 6=Minggu, only if 'weekly')
is_active           BOOLEAN DEFAULT TRUE
notes               TEXT NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

### 6. tasks
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
schedule_id         INT NOT NULL  →  FK schedules.id
cage_id             INT NOT NULL  →  FK cages.id
completed_by        INT NULL      →  FK users.id (nullable until done)
type                ENUM('pakan','kebersihan','vaksin','vitamin') NOT NULL
title               VARCHAR(150) NOT NULL
scheduled_datetime  DATETIME NOT NULL
status              ENUM('pending','selesai','terlambat') DEFAULT 'pending'
completed_at        DATETIME NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

### 7. health_reports
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
bird_id             INT NOT NULL  →  FK birds.id
cage_id             INT NOT NULL  →  FK cages.id
reported_by         INT NOT NULL  →  FK users.id
condition           ENUM('sakit','cedera','mati') NOT NULL
notes               TEXT NULL
status              ENUM('pending','ditangani') DEFAULT 'pending'
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

### 8. vaccine_records
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
bird_id             INT NULL      →  FK birds.id (nullable = seluruh kandang)
cage_id             INT NULL      →  FK cages.id
recorded_by         INT NOT NULL  →  FK users.id
type                ENUM('vaksin','vitamin') NOT NULL
vaccine_name        VARCHAR(100) NOT NULL
given_date          DATE NOT NULL
next_schedule       DATE NULL
notes               TEXT NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

### 9. production_records
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
cage_id             INT NOT NULL  →  FK cages.id
recorded_by         INT NOT NULL  →  FK users.id
date                DATE NOT NULL
egg_count           INT NOT NULL DEFAULT 0
notes               TEXT NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
UNIQUE KEY (cage_id, date)   ← prevent duplicate per cage per day
```

### 10. notifications
```sql
id                  INT AUTO_INCREMENT PRIMARY KEY
user_id             INT NOT NULL  →  FK users.id
task_id             INT NULL      →  FK tasks.id
title               VARCHAR(150) NOT NULL
message             TEXT NOT NULL
is_read             BOOLEAN DEFAULT FALSE
sent_at             DATETIME NOT NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

---

## 🔗 MODEL RELATIONSHIPS

```php
// User
hasMany(Schedule::class, 'created_by')
hasMany(Task::class, 'completed_by')
hasMany(HealthReport::class, 'reported_by')
hasMany(VaccineRecord::class, 'recorded_by')
hasMany(ProductionRecord::class, 'recorded_by')
hasMany(Notification::class, 'user_id')

// BirdType
hasMany(Bird::class)

// Cage
hasMany(Bird::class)
hasMany(Schedule::class)
hasMany(Task::class)
hasMany(HealthReport::class)
hasMany(VaccineRecord::class)
hasMany(ProductionRecord::class)

// Bird
belongsTo(Cage::class)
belongsTo(BirdType::class)
hasMany(HealthReport::class)
hasMany(VaccineRecord::class)

// Schedule
belongsTo(Cage::class)
belongsTo(User::class, 'created_by')
hasMany(Task::class)

// Task
belongsTo(Schedule::class)
belongsTo(Cage::class)
belongsTo(User::class, 'completed_by')
hasMany(Notification::class)

// HealthReport
belongsTo(Bird::class)
belongsTo(Cage::class)
belongsTo(User::class, 'reported_by')

// VaccineRecord
belongsTo(Bird::class)
belongsTo(Cage::class)
belongsTo(User::class, 'recorded_by')

// ProductionRecord
belongsTo(Cage::class)
belongsTo(User::class, 'recorded_by')

// Notification
belongsTo(User::class)
belongsTo(Task::class)
```

---

## 🔑 AUTHENTICATION & AUTHORIZATION

- Web Admin → `auth` middleware + `role:admin` middleware
- API Mobile → `auth:sanctum` middleware
- Create `RoleMiddleware` that checks `$user->role`
- Admin can access ALL routes
- Karyawan can ONLY access:
  - GET /api/tasks (own + pending tasks)
  - PATCH /api/tasks/{id}/done
  - GET /api/notifications
  - POST /api/health-reports
  - PUT /api/profile/fcm-token

---

## 🌐 WEB ROUTES (Admin Only)

```
GET     /dashboard
GET     /birds                  (index)
GET     /birds/create
POST    /birds
GET     /birds/{id}/edit
PUT     /birds/{id}
DELETE  /birds/{id}

GET     /cages                  (index)
GET     /cages/create
POST    /cages
GET     /cages/{id}/edit
PUT     /cages/{id}
DELETE  /cages/{id}

GET     /bird-types
POST    /bird-types
DELETE  /bird-types/{id}

GET     /schedules
POST    /schedules              ← triggers TaskService::generateTasks()
PUT     /schedules/{id}
DELETE  /schedules/{id}
PATCH   /schedules/{id}/toggle  ← activate/deactivate

GET     /tasks                  ← real-time monitor (polling or Livewire)
GET     /tasks/export           ← export CSV

GET     /health-reports
PATCH   /health-reports/{id}/handle

GET     /vaccine-records
POST    /vaccine-records

GET     /production             ← with chart data (daily/weekly/monthly)
POST    /production

GET     /employees              ← manage karyawan accounts
POST    /employees
PUT     /employees/{id}
DELETE  /employees/{id}
```

---

## 📡 API ROUTES (Mobile - Laravel Sanctum)

```
POST    /api/auth/login
POST    /api/auth/logout
GET     /api/auth/profile
PUT     /api/profile/fcm-token

GET     /api/tasks              ← filter by status, date
PATCH   /api/tasks/{id}/done    ← TaskService::markDone()

POST    /api/health-reports
GET     /api/health-reports     ← own reports only

GET     /api/notifications
PATCH   /api/notifications/{id}/read
PATCH   /api/notifications/read-all
```

---

## ⚙️ CORE BUSINESS LOGIC (Services)

### TaskService
```php
// Generate tasks from a schedule
public function generateTasks(Schedule $schedule): void
// - Based on repeat_type (daily/weekly/once)
// - Create tasks for next 7 days on creation
// - Use a scheduled job (daily) to generate future tasks

// Mark task as done
public function markDone(Task $task, User $user): Task
// - Set completed_by = user id
// - Set completed_at = now()
// - If now() <= scheduled_datetime: status = 'selesai'
// - If now() > scheduled_datetime: status = 'terlambat'

// Check and update overdue tasks
public function checkOverdueTasks(): void
// - Run via Scheduler every hour
// - Find pending tasks past scheduled_datetime
// - Update status to 'terlambat'
```

### NotificationService
```php
// Send FCM push to all karyawan
public function notifyAllKaryawan(string $title, string $body, ?int $taskId): void

// Send FCM to specific user
public function notifyUser(User $user, string $title, string $body): void

// Send alert to admin (health report)
public function alertAdmin(HealthReport $report): void
```

### ScheduleService
```php
public function create(array $data): Schedule
public function update(Schedule $schedule, array $data): Schedule
public function toggle(Schedule $schedule): Schedule
public function delete(Schedule $schedule): void
```

---

## 📦 SEEDERS (for development)

Create seeders with realistic data:
- `UserSeeder` → 1 admin + 3 karyawan
- `BirdTypeSeeder` → Lovebird, Kenari, Merpati, Cucak Rowo
- `CageSeeder` → 5 kandang
- `BirdSeeder` → 20 burung
- `ScheduleSeeder` → 5 jadwal dengan repeat type berbeda

---

## 🎨 WEB FRONTEND GUIDELINES

- Use **Laravel Blade** with **Alpine.js** for reactivity
- Use **Tailwind CSS** for styling
- Dashboard must show:
  - Total birds, cages, active schedules
  - Task status summary (pending / done / late) in real-time
  - Production chart (use Chart.js)
  - Latest health reports alert
- Tables must have search + filter + pagination
- All forms must have client-side validation (Alpine.js) + server-side (FormRequest)

---

## 🧹 CLEAN CODE RULES

1. **Naming**: camelCase methods, PascalCase classes, snake_case DB columns
2. **No fat controllers** → max 5 lines per controller method
3. **No raw queries** → use Eloquent + Query Builder only
4. **Type hints everywhere** → PHP 8.1 strict types
5. **Constants over magic strings** → use Enums for status/type
6. **DRY** → extract repeated logic to helpers or traits
7. **Single Responsibility** → one class, one job
8. **Use Laravel Enums** for all ENUM columns:
```php
enum TaskStatus: string {
    case PENDING = 'pending';
    case SELESAI = 'selesai';
    case TERLAMBAT = 'terlambat';
}
```
9. **API Resources** → never return Model directly from API
10. **Form Requests** → never validate in controller

---

## 📁 SUGGESTED FIRST STEPS FOR AGENT

Execute in this order:
1. Setup Laravel 11 project + configure `.env` (DB, FCM, Sanctum)
2. Generate all migrations (in order above)
3. Create all Models with relationships + Enums
4. Create Repository Interfaces + Eloquent implementations
5. Create Services (TaskService, NotificationService, ScheduleService)
6. Create FormRequests for each action
7. Create API Resources
8. Create API Controllers (Auth, Task, HealthReport, Notification)
9. Create Web Controllers (Dashboard, Birds, Cages, Schedules, Tasks, etc.)
10. Create Blade views + Tailwind layouts
11. Setup Laravel Scheduler (task generation + overdue check)
12. Setup Queue for FCM jobs
13. Create Seeders
14. Write Feature Tests for critical flows

---

## 🚀 SCALABILITY NOTES

- Use **Repository Pattern** so DB can be swapped later
- Use **Laravel Queue** (database driver, can upgrade to Redis later) for all FCM sends
- Use **Laravel Events + Listeners** for task completion → trigger notifications
- Use **Laravel Cache** for dashboard summary stats (TTL: 60 seconds)
- All API responses must follow this structure:
```json
{
  "success": true,
  "message": "...",
  "data": {...},
  "meta": { "page": 1, "total": 50 }
}
```
- Use **Pagination** on all list endpoints
- Index foreign key columns in migrations for performance
