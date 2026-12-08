# Fitness Tracker

A PHP and MariaDB application for account registration, workout and exercise CRUD,
exercise search, workout history, and a dashboard of recent activity and statistics.

## Data Model

| Entity | Purpose | Primary key | Foreign keys |
| --- | --- | --- | --- |
| users | Accounts and password hashes | user_id | None |
| exercise_categories | Shared exercise classifications | category_id | None |
| exercises | Shared searchable exercise catalog | exercise_id | category_id |
| workouts | A user's dated workout sessions | workout_id | user_id |
| workout_logs | Sets or timed segments performed in a workout | log_id | workout_id, exercise_id |

```mermaid
erDiagram
    users ||--o{ workouts : records
    exercise_categories ||--o{ exercises : groups
    workouts ||--o{ workout_logs : contains
    exercises ||--o{ workout_logs : appears_in
    users {
        INT_UNSIGNED user_id PK
        VARCHAR(50) username UK
        VARCHAR(254) email UK
        VARCHAR(255) password_hash
        TIMESTAMP created_at
    }
    exercise_categories {
        INT_UNSIGNED category_id PK
        VARCHAR(80) name UK
        TEXT description
    }
    exercises {
        INT_UNSIGNED exercise_id PK
        INT_UNSIGNED category_id FK
        VARCHAR(100) name UK
        TEXT description
    }
    workouts {
        INT_UNSIGNED workout_id PK
        INT_UNSIGNED user_id FK
        VARCHAR(100) title
        DATE workout_date
        TEXT notes
        TIMESTAMP created_at
    }
    workout_logs {
        INT_UNSIGNED log_id PK
        INT_UNSIGNED workout_id FK
        INT_UNSIGNED exercise_id FK
        SMALLINT_UNSIGNED set_number
        SMALLINT_UNSIGNED repetitions
        DECIMAL(7_2) weight_kg
        INT_UNSIGNED duration_seconds
        DECIMAL(8_3) distance_km
        TEXT notes
    }
```

Each workout belongs to exactly one user; a user may have zero or many workouts.
Each exercise belongs to exactly one category; a category may have zero or many exercises.
Each log belongs to exactly one workout and one exercise; each parent may have zero or many logs.
Workouts and exercises have a many-to-many relationship resolved through workout_logs.
Multiple sets of an exercise have separate log rows. Set numbers must be unique within
one workout/exercise pair. A workout may be empty while being drafted.

### Attributes and constraints

The diagram lists every column; exact SQL types, nullability, defaults, and constraints
are defined in database/schema.sql. In Mermaid, INT_UNSIGNED represents INT UNSIGNED;
DECIMAL(7_2) and DECIMAL(8_3) represent DECIMAL(7,2) and DECIMAL(8,3).
Usernames, emails, category names, and exercise names are unique. IDs auto-increment.
Required columns use NOT NULL. Descriptions, notes, and inapplicable measurements may be NULL.
At least one of repetitions, duration_seconds, or distance_km must be supplied for a log.
Weight uses kilograms, distance uses kilometers, and duration uses seconds.

Deleting a user deletes their workouts and logs. Deleting a workout deletes its logs.
Deleting a referenced exercise or category is restricted to preserve workout history;
the interface must explain this restriction. Unused exercises and categories can be deleted.
The exercise catalog is shared; the PHP app must define who may edit it.

### Application behavior

Use PHP password_hash() when registering and password_verify() when logging in;
never store plaintext passwords. Use prepared statements for database queries.
Before reading or changing a workout or its logs, verify that workouts.user_id matches
the authenticated user. Compute dashboard counts and progress summaries from the
workouts and workout_logs tables rather than storing duplicate totals.
Progress includes changes in repetitions, weight, distance, and duration over dates.

## Import into MariaDB

1. Extract this package and place its contents at the root of your team's repository.
2. Open http://<your-vm-ip>/phpmyadmin and log in.
3. Select Import, choose database/schema.sql, and click Go. This script creates and selects
   fitness_tracker, so the account must have CREATE DATABASE permission.
4. Select fitness_tracker and confirm these five tables: users, exercise_categories,
   exercises, workouts, workout_logs.
5. Capture the browser with its address and all five tables visible; save it as
   screenshots/database-tables.png.

Alternatively, from the repository root on the VM:

```bash
mariadb -u root -p < database/schema.sql
mariadb -u root -p fitness_tracker -e "SHOW TABLES;"
```

Import once into a fresh database. CREATE TABLE deliberately fails if a table already
exists; this is not a migration script and does not delete existing data. If an import
fails, inspect the error before retrying. This package has not been executed against
your VM's MariaDB; the successful import and screenshot are required verification.

## GitHub and submission

Use one repository for the semester and add every team member as a collaborator.
If a README already exists, merge this Data Model section into it and preserve existing content.
After importing successfully and adding the screenshot, run from your existing clone:

```bash
git add README.md database/schema.sql screenshots/
git commit -m "Add fitness tracker database model and schema"
git push
```

If you have no repository yet, create one on GitHub, add collaborators under Settings,
and clone it before copying these files into the clone. Submit the team's repository
URL on Canvas. Do not commit database passwords or credentials.


## Project Check-In 1

**November 11, 2026**

### Project description

Fitness Tracker is a PHP and MariaDB web application for browsing exercises and tracking workouts. The current version includes a working Exercise Catalog. The database also supports user accounts, workouts, and exercise logs for future features.

### Current features

- The Exercise Catalog uses PHP PDO to read exercise names and categories from MariaDB.
- The catalog displays the sample record **Bench Press (Strength)** using data from the `exercises` and `exercise_categories` tables.

### Database schema

The database contains five tables: `users`, `exercise_categories`, `exercises`, `workouts`, and `workout_logs`. The [Mermaid ERD](#data-model) shows their relationships, and [database/schema.sql](database/schema.sql) defines the schema.

The five tables match the Week 9 design. For this check-in, we added a sample category and exercise as data. Those inserts did not change the schema.

### Screenshots

- [Database tables in phpMyAdmin](screenshots/database-tables.png)
- [Working Exercise Catalog and PHP–MariaDB connection](screenshots/php-mariadb-connection.png)

### Progress summary

- **Complete:** The database tables are set up, the PHP application connects to MariaDB, and the Exercise Catalog displays saved records.
- **Still in progress:** The catalog is read-only. User accounts, workout logging, and workout history are still pending.
- **Blockers or help needed:** The database login issue was resolved. Feedback on the planned workout logging workflow would help guide the next phase.
- **Next steps:** Build the workout entry form, save workout records through PDO, and test that saved workouts appear in the history view.

## Project Check-In 2

**December 1, 2026**

### Screenshots of the application

* [Exercise page](screenshots/projectCheckIn2/Exercise-Page.png)
* [Workout page](screenshots/projectCheckIn2/Workout-Page.png)
* [Login and create account page](screenshots/projectCheckIn2/loginCreateAccount-Page.png)

### Records in the database

* [Records in the database (phpMyAdmin)](screenshots/projectCheckIn2/Database-Records-Project2.png)

### Working CRUD workflow: workouts

A signed-in user can create, read, update, and delete a workout on the My workouts page.

1. **Create:** The user enters a title, date, and notes and selects **Save workout**. [Screenshot](screenshots/projectCheckIn2/CRUD-1-Create.png)
2. **Read:** The new workout shows up in the workout history. [Screenshot](screenshots/projectCheckIn2/CRUD-2-Read.png)
3. **Update:** The user selects **Edit workout**, changes the details, and saves. [Edit form](screenshots/projectCheckIn2/CRUD-3-Update.png) and [updated workout](screenshots/projectCheckIn2/CRUD-3-Updated.png)
4. **Delete:** The user selects **Delete workout** and confirms. [Before deleting](screenshots/projectCheckIn2/CRUD-4-Delete.png) and [after deleting](screenshots/projectCheckIn2/CRUD-4-Deleted.png)

### Validation and security

* **Required fields and limits:** Forms mark required fields, and the server checks the same rules. A workout title cannot be empty or longer than 100 bytes. Notes and descriptions have a maximum length.
* **Type checks:** IDs must be positive whole numbers. Workout dates must be real dates. An exercise must use a category that exists in the database.
* **Account rules:** Usernames use 3 to 50 letters, numbers, or underscores. Emails must be valid. Passwords must be at least 12 characters.
* **Password storage:** Passwords are hashed with `password_hash()` and checked with `password_verify()`. Plain text passwords are never saved.
* **SQL injection:** Every query that uses user input is a PDO prepared statement.
* **Output escaping:** User-entered text is escaped with `htmlspecialchars()` before it is shown on a page.
* **CSRF protection:** Every form that changes data includes a session token, and the server checks it.
* **Access control:** Users must be logged in to manage workouts and exercises. Workout queries include the user's ID, so users can only see, edit, or delete their own workouts.
* **Sessions:** The session ID is regenerated at login, and cookies are set to `HttpOnly` and `SameSite=Lax`.

### Remaining tasks

* Add a dark mode option with a toggle button.
* Fill the database with more sample data (workouts, exercises, and categories) so the app looks complete for the demo.
* Add a way to create new exercise categories in the app, instead of adding them in phpMyAdmin.
* Add a dashboard that shows recent workouts and progress over time.
* Fix the known issues below.
* Do final testing and prepare the final presentation and demo.

### Known issues

* **Duplicate catalog on the homepage:** `index.php` still has old Check-In 1 code after the closing `</html>` tag, so the exercise catalog appears twice.
* **Navigation:** The "Manage exercises" link is missing from the navigation on the workouts page. After logging in, the user lands on the account page instead of the workouts page.
* **Shared catalog:** Any logged-in user can edit or delete any exercise.
* **Workout logs:** Exercises cannot be added to a workout yet, so the `workout_logs` table stays empty.
* **Categories:** New categories can only be added in phpMyAdmin right now.
* **Accounts:** There is no password reset, no account settings page, and no limit on login attempts.
* **Dates:** The default workout date comes from the server's time zone, which may not match the user's.
  
## Project Progress Update

**December 7, 2026**

### New Features and Improvements

- Fixed the duplicate exercise catalog on the homepage.
- Added a dashboard showing total workouts, total sets, and the latest workout date.
- Added dashboard styling for light and dark mode.
- Added exercise search and category filtering.
- Added a five-minute waiting period after five failed login attempts per session.
- Updated the login system to send users directly to their workout page.
- Added a personal records page showing the highest recorded weight for each exercise.
- Updated navigation links to include the personal records page.

### Database

All new features use the existing database structure. No additional changes to the SQL schema were needed.

### Remaining Tasks

- Update the server with the latest GitHub changes.
- Test the new features.
- Take updated screenshots of the application.
- Prepare the final presentation and demonstration.

