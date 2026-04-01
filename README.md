# _Patrick's_ Laravel Task Management API

A RESTful API for managing tasks with specific business rules regarding status progression and deletions.

## 🚀 How to Run Locally

### Prerequisites

- PHP 8.2+
- Composer
- MySQL (XAMPP)

### Setup

1. **Clone the repo:** `git clone <your-repo-url>`
2. **Install dependencies:** `composer install`
3. **Configure Environment:**
    - Copy `.env.example` to `.env`
    - Set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`
4. **Generate Key:** `php artisan key:generate`
5. **Run Migrations:** `php artisan migrate`
6. **Start Server:** `php artisan serve`

---

_How to Deploy using Railway_

1. **Connect GitHub:** Create a new project on \*_Railway_ and link this repository.
2. **Provision MySQL:** Add a MySQL database to your Railway project.
3. **Environment Variables:**
    - Link `DB_HOST`, `DB_PORT`, etc., to the MySQL service variables.
    - Add `APP_KEY` from your local environment.
    - Set `NIXPACKS_BUILD_CMD` to `composer install && php artisan migrate --force`.
4. **Deploy:** Railway will automatically build and run migrations.

## Example API Requests

### 1. Create Task (POST)

- **URL:** `/api/tasks`
- **Body:** `{"title": "Assignment", "due_date": "2026-04-01", "priority": "high"}`

### 2. Update Status (PATCH)

- **URL:** `/api/tasks/{id}/status`
- **Rule:** Pending → In Progress → Done (Cannot skip)
- **Body:** `{"status": "in_progress"}`

### 3. Delete Task (DELETE)

- **URL:** `/api/tasks/{id}`
- **Rule:** Only tasks with status `done` can be deleted.

### 4. Daily Report (GET)

- **URL:** `/api/tasks/report?date=2026-04-01`
