-- Switch workout logs to imperial units: pounds and miles.
-- Run once on an existing database, BEFORE sample_data.sql.
-- Safe to run again: it skips columns that are already renamed.
-- (Existing values are not converted. Re-run sample_data.sql for demo data.)
USE fitness_tracker;
ALTER TABLE workout_logs
    CHANGE COLUMN IF EXISTS weight_kg weight_lb DECIMAL(7,2) NULL,
    CHANGE COLUMN IF EXISTS distance_km distance_mi DECIMAL(8,3) NULL;
