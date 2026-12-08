-- Owner-only editing for categories and exercises.
-- created_by NULL = built-in / shared (read-only in the app).
-- Safe to run more than once (MariaDB).
ALTER TABLE exercise_categories
    ADD COLUMN IF NOT EXISTS created_by INT UNSIGNED NULL,
    ADD CONSTRAINT fk_category_owner FOREIGN KEY IF NOT EXISTS (created_by)
        REFERENCES users(user_id) ON DELETE SET NULL;

ALTER TABLE exercises
    ADD COLUMN IF NOT EXISTS created_by INT UNSIGNED NULL,
    ADD CONSTRAINT fk_exercise_owner FOREIGN KEY IF NOT EXISTS (created_by)
        REFERENCES users(user_id) ON DELETE SET NULL;
