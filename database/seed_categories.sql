-- Built-in exercise categories. Safe to run more than once.
-- Users can add their own on the Categories page (categories.php).
INSERT IGNORE INTO exercise_categories (name, description) VALUES
('Strength', 'Resistance training'),
('Cardio', 'Endurance work'),
('Flexibility', 'Stretching and mobility'),
('Core', 'Abdominal and trunk training'),
('Balance', 'Stability and coordination'),
('HIIT', 'High-intensity interval training');
