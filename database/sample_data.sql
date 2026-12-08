-- Demo data for testing, screenshots and the final presentation.
-- Run AFTER schema.sql (or imperial_units.sql), seed_categories.sql and ownership.sql.
-- Units: weight in pounds, distance in miles.
-- Safe to run more than once: it first removes the demo accounts
-- (demo_alex, demo_sam, demo_jordan, demo_new) and everything they own,
-- then recreates them. Built-in exercises are kept.
-- All demo accounts use the same password:  DemoPass-2026!
-- Do not use this data in a real deployment.
USE fitness_tracker;

DELETE FROM workouts WHERE user_id IN
    (SELECT user_id FROM users WHERE username LIKE 'demo\_%');
DELETE FROM exercises WHERE created_by IN
    (SELECT user_id FROM users WHERE username LIKE 'demo\_%');
DELETE FROM users WHERE username LIKE 'demo\_%';

INSERT INTO users (username, email, password_hash) VALUES
('demo_alex', 'alex@example.com', '$2y$10$qMMB947DdCjFpbqcqOjNp.iJB92JMtFw6IOF26thgPJE7iExy.QOO'),
('demo_sam', 'sam@example.com', '$2y$10$qMMB947DdCjFpbqcqOjNp.iJB92JMtFw6IOF26thgPJE7iExy.QOO'),
('demo_jordan', 'jordan@example.com', '$2y$10$qMMB947DdCjFpbqcqOjNp.iJB92JMtFw6IOF26thgPJE7iExy.QOO'),
('demo_new', 'new@example.com', '$2y$10$qMMB947DdCjFpbqcqOjNp.iJB92JMtFw6IOF26thgPJE7iExy.QOO');

INSERT IGNORE INTO exercises (name, description, category_id, created_by) VALUES
('Barbell Back Squat', 'Squat with a barbell on the upper back.', (SELECT category_id FROM exercise_categories WHERE name = 'Strength'), NULL),
('Bench Press', 'Press a barbell from the chest while lying on a bench.', (SELECT category_id FROM exercise_categories WHERE name = 'Strength'), NULL),
('Deadlift', 'Lift a barbell from the floor to hip height.', (SELECT category_id FROM exercise_categories WHERE name = 'Strength'), NULL),
('Overhead Press', 'Press a barbell or dumbbells overhead from the shoulders.', (SELECT category_id FROM exercise_categories WHERE name = 'Strength'), NULL),
('Pull-Up', 'Hang from a bar and pull the chin above it.', (SELECT category_id FROM exercise_categories WHERE name = 'Strength'), NULL),
('Dumbbell Row', 'Row a dumbbell to the hip with one hand on a bench.', (SELECT category_id FROM exercise_categories WHERE name = 'Strength'), NULL),
('Walking Lunges', 'Step forward into a lunge, alternating legs.', (SELECT category_id FROM exercise_categories WHERE name = 'Strength'), NULL),
('Running', 'Steady-pace outdoor or treadmill run.', (SELECT category_id FROM exercise_categories WHERE name = 'Cardio'), NULL),
('Cycling', 'Road or stationary bike ride.', (SELECT category_id FROM exercise_categories WHERE name = 'Cardio'), NULL),
('Rowing Machine', 'Full-body endurance work on an indoor rower.', (SELECT category_id FROM exercise_categories WHERE name = 'Cardio'), NULL),
('Jump Rope', 'Skipping rope at a steady pace.', (SELECT category_id FROM exercise_categories WHERE name = 'Cardio'), NULL),
('Swimming', 'Continuous laps at an easy pace.', (SELECT category_id FROM exercise_categories WHERE name = 'Cardio'), NULL),
('Hamstring Stretch', 'Seated or standing stretch for the back of the thigh.', (SELECT category_id FROM exercise_categories WHERE name = 'Flexibility'), NULL),
('Hip Flexor Stretch', 'Kneeling lunge stretch for the front of the hip.', (SELECT category_id FROM exercise_categories WHERE name = 'Flexibility'), NULL),
('Cat-Cow Stretch', 'Alternate arching and rounding the spine on hands and knees.', (SELECT category_id FROM exercise_categories WHERE name = 'Flexibility'), NULL),
('Plank', 'Hold a straight body position on forearms and toes.', (SELECT category_id FROM exercise_categories WHERE name = 'Core'), NULL),
('Russian Twist', 'Seated rotation with or without weight.', (SELECT category_id FROM exercise_categories WHERE name = 'Core'), NULL),
('Dead Bug', 'Lower opposite arm and leg while keeping the back flat.', (SELECT category_id FROM exercise_categories WHERE name = 'Core'), NULL),
('Single-Leg Stand', 'Stand on one leg with eyes open, then closed.', (SELECT category_id FROM exercise_categories WHERE name = 'Balance'), NULL),
('Tree Pose', 'Yoga balance on one leg with the other foot on the calf or thigh.', (SELECT category_id FROM exercise_categories WHERE name = 'Balance'), NULL),
('Burpees', 'Squat, jump back to plank, push-up, jump up.', (SELECT category_id FROM exercise_categories WHERE name = 'HIIT'), NULL),
('Mountain Climbers', 'Fast alternating knee drives from a plank.', (SELECT category_id FROM exercise_categories WHERE name = 'HIIT'), NULL),
('Box Jumps', 'Explosive two-foot jump onto a sturdy box.', (SELECT category_id FROM exercise_categories WHERE name = 'HIIT'), NULL),
('Kettlebell Swing', 'Hip-hinge swing of a kettlebell to chest height.', (SELECT category_id FROM exercise_categories WHERE name = 'HIIT'), (SELECT user_id FROM users WHERE username = 'demo_alex')),
('Foam Rolling', 'Self-massage of tight muscles with a foam roller.', (SELECT category_id FROM exercise_categories WHERE name = 'Flexibility'), (SELECT user_id FROM users WHERE username = 'demo_sam')),
('Sprint Intervals', 'Short all-out sprints with walking recovery.', (SELECT category_id FROM exercise_categories WHERE name = 'HIIT'), (SELECT user_id FROM users WHERE username = 'demo_alex'));

INSERT INTO workouts (user_id, title, workout_date, notes)
SELECT u.user_id, v.title, v.workout_date, v.notes
FROM (
    SELECT NULL AS username, NULL AS title, NULL AS workout_date, NULL AS notes WHERE 1 = 0
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Felt strong.'
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Squats were heavy.'
    UNION ALL SELECT 'demo_alex', 'Easy run', '2026-10-16', 'Flat route, conversational pace.'
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Good pump.'
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Legs sore after.'
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', '20 seconds on, 10 off.'
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Slow start.'
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Felt easier.'
    UNION ALL SELECT 'demo_alex', 'Easy run', '2026-10-30', 'Flat route, conversational pace.'
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'New bench PR.'
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Depth improved.'
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', '20 seconds on, 10 off.'
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Shoulders tired.'
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Grip held on deadlifts.'
    UNION ALL SELECT 'demo_alex', 'Easy run', '2026-11-13', 'Flat route, conversational pace.'
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Smooth session.'
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Added lunges.'
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', '20 seconds on, 10 off.'
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Added a set of rows.'
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Strong lockouts.'
    UNION ALL SELECT 'demo_alex', 'Easy run', '2026-11-27', 'Flat route, conversational pace.'
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Best week yet.'
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'New squat PR.'
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', '20 seconds on, 10 off.'
    UNION ALL SELECT 'demo_sam', 'Morning ride', '2026-11-25', 'Windy but fun.'
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Short session before work.'
    UNION ALL SELECT 'demo_sam', 'Row intervals', '2026-12-03', 'Four 4-minute rows.'
    UNION ALL SELECT 'demo_sam', 'Pool laps', '2026-12-05', 'Easy swim.'
    UNION ALL SELECT 'demo_sam', 'Long ride', '2026-11-21', 'Hilly route.'
    UNION ALL SELECT 'demo_sam', 'Yoga flow', '2026-12-06', 'Balance and flexibility.'
    UNION ALL SELECT 'demo_jordan', 'Full body basics', '2026-11-26', 'First week back at the gym.'
    UNION ALL SELECT 'demo_jordan', 'Jump rope circuit', '2026-11-30', 'Three rounds with rest.'
    UNION ALL SELECT 'demo_jordan', 'Stretch day', '2026-12-05', 'Rest day stretching.'
    UNION ALL SELECT 'demo_jordan', 'Box jump practice', '2026-12-02', 'Keep the box low.'
    UNION ALL SELECT 'demo_jordan', 'Walk and balance', '2026-12-06', 'Easy day.'
) AS v
JOIN users AS u ON u.username = v.username;

INSERT INTO workout_logs
    (workout_id, exercise_id, set_number, repetitions, weight_lb, duration_seconds, distance_mi)
SELECT w.workout_id, e.exercise_id, v.set_number, v.repetitions, v.weight_lb, v.duration_seconds, v.distance_mi
FROM (
    SELECT NULL AS username, NULL AS title, NULL AS workout_date, NULL AS exercise, NULL AS set_number,
           NULL AS repetitions, NULL AS weight_lb, NULL AS duration_seconds, NULL AS distance_mi WHERE 1 = 0
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Bench Press', 1, 10, 75, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Bench Press', 2, 8, 95, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Bench Press', 3, 6, 105, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Overhead Press', 1, 10, 55.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Overhead Press', 2, 8, 60.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Dumbbell Row', 1, 10, 45.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Dumbbell Row', 2, 10, 45.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Pull-Up', 1, 5, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-12', 'Pull-Up', 2, 4, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Barbell Back Squat', 1, 8, 115, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Barbell Back Squat', 2, 6, 135, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Barbell Back Squat', 3, 5, 145, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Deadlift', 1, 5, 175, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Deadlift', 2, 3, 205, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Walking Lunges', 1, 12, 20, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Walking Lunges', 2, 12, 20, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Plank', 1, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-14', 'Plank', 2, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_alex', 'Easy run', '2026-10-16', 'Running', 1, NULL, NULL, 1200, 2.0
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Bench Press', 1, 10, 80, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Bench Press', 2, 8, 100, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Bench Press', 3, 6, 110, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Overhead Press', 1, 10, 57.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Overhead Press', 2, 8, 62.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Dumbbell Row', 1, 10, 47.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Dumbbell Row', 2, 10, 47.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Pull-Up', 1, 5, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-19', 'Pull-Up', 2, 4, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Barbell Back Squat', 1, 8, 125, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Barbell Back Squat', 2, 6, 145, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Barbell Back Squat', 3, 5, 155, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Deadlift', 1, 5, 185, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Deadlift', 2, 3, 215, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Walking Lunges', 1, 12, 20, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Walking Lunges', 2, 12, 20, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Plank', 1, NULL, NULL, 50, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-21', 'Plank', 2, NULL, NULL, 50, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', 'Kettlebell Swing', 1, 15, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', 'Kettlebell Swing', 2, 15, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', 'Kettlebell Swing', 3, 15, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', 'Burpees', 1, 11, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', 'Burpees', 2, 11, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', 'Sprint Intervals', 1, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', 'Sprint Intervals', 2, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', 'Sprint Intervals', 3, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-10-23', 'Sprint Intervals', 4, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Bench Press', 1, 10, 85, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Bench Press', 2, 8, 105, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Bench Press', 3, 6, 115, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Overhead Press', 1, 10, 60.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Overhead Press', 2, 8, 65.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Dumbbell Row', 1, 10, 50.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Dumbbell Row', 2, 10, 50.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Pull-Up', 1, 5, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-10-26', 'Pull-Up', 2, 4, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Barbell Back Squat', 1, 8, 135, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Barbell Back Squat', 2, 6, 155, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Barbell Back Squat', 3, 5, 165, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Deadlift', 1, 5, 195, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Deadlift', 2, 3, 225, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Walking Lunges', 1, 12, 25, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Walking Lunges', 2, 12, 25, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Plank', 1, NULL, NULL, 55, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-10-28', 'Plank', 2, NULL, NULL, 55, NULL
    UNION ALL SELECT 'demo_alex', 'Easy run', '2026-10-30', 'Running', 1, NULL, NULL, 1500, 2.5
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'Bench Press', 1, 10, 90, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'Bench Press', 2, 8, 110, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'Bench Press', 3, 6, 120, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'Overhead Press', 1, 10, 62.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'Overhead Press', 2, 8, 67.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'Dumbbell Row', 1, 10, 52.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'Dumbbell Row', 2, 10, 52.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'Pull-Up', 1, 6, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-02', 'Pull-Up', 2, 5, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Barbell Back Squat', 1, 8, 145, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Barbell Back Squat', 2, 6, 165, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Barbell Back Squat', 3, 5, 175, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Deadlift', 1, 5, 205, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Deadlift', 2, 3, 235, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Walking Lunges', 1, 12, 25, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Walking Lunges', 2, 12, 25, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Plank', 1, NULL, NULL, 60, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-04', 'Plank', 2, NULL, NULL, 60, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', 'Kettlebell Swing', 1, 15, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', 'Kettlebell Swing', 2, 15, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', 'Kettlebell Swing', 3, 15, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', 'Burpees', 1, 13, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', 'Burpees', 2, 13, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', 'Sprint Intervals', 1, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', 'Sprint Intervals', 2, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', 'Sprint Intervals', 3, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-06', 'Sprint Intervals', 4, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Bench Press', 1, 10, 95, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Bench Press', 2, 8, 115, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Bench Press', 3, 6, 125, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Overhead Press', 1, 10, 65.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Overhead Press', 2, 8, 70.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Dumbbell Row', 1, 10, 55.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Dumbbell Row', 2, 10, 55.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Pull-Up', 1, 6, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-09', 'Pull-Up', 2, 5, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Barbell Back Squat', 1, 8, 155, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Barbell Back Squat', 2, 6, 175, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Barbell Back Squat', 3, 5, 185, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Deadlift', 1, 5, 215, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Deadlift', 2, 3, 245, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Walking Lunges', 1, 12, 30, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Walking Lunges', 2, 12, 30, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Plank', 1, NULL, NULL, 65, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-11', 'Plank', 2, NULL, NULL, 65, NULL
    UNION ALL SELECT 'demo_alex', 'Easy run', '2026-11-13', 'Running', 1, NULL, NULL, 1800, 3.0
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Bench Press', 1, 10, 100, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Bench Press', 2, 8, 120, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Bench Press', 3, 6, 130, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Overhead Press', 1, 10, 67.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Overhead Press', 2, 8, 72.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Dumbbell Row', 1, 10, 57.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Dumbbell Row', 2, 10, 57.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Pull-Up', 1, 6, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-16', 'Pull-Up', 2, 5, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Barbell Back Squat', 1, 8, 165, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Barbell Back Squat', 2, 6, 185, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Barbell Back Squat', 3, 5, 195, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Deadlift', 1, 5, 225, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Deadlift', 2, 3, 255, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Walking Lunges', 1, 12, 30, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Walking Lunges', 2, 12, 30, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Plank', 1, NULL, NULL, 70, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-18', 'Plank', 2, NULL, NULL, 70, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', 'Kettlebell Swing', 1, 15, 44, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', 'Kettlebell Swing', 2, 15, 44, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', 'Kettlebell Swing', 3, 15, 44, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', 'Burpees', 1, 15, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', 'Burpees', 2, 15, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', 'Sprint Intervals', 1, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', 'Sprint Intervals', 2, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', 'Sprint Intervals', 3, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-11-20', 'Sprint Intervals', 4, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Bench Press', 1, 10, 105, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Bench Press', 2, 8, 125, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Bench Press', 3, 6, 135, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Overhead Press', 1, 10, 70.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Overhead Press', 2, 8, 75.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Dumbbell Row', 1, 10, 60.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Dumbbell Row', 2, 10, 60.0, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Pull-Up', 1, 7, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-23', 'Pull-Up', 2, 6, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Barbell Back Squat', 1, 8, 175, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Barbell Back Squat', 2, 6, 195, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Barbell Back Squat', 3, 5, 205, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Deadlift', 1, 5, 235, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Deadlift', 2, 3, 265, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Walking Lunges', 1, 12, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Walking Lunges', 2, 12, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Plank', 1, NULL, NULL, 75, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-11-25', 'Plank', 2, NULL, NULL, 75, NULL
    UNION ALL SELECT 'demo_alex', 'Easy run', '2026-11-27', 'Running', 1, NULL, NULL, 2100, 3.5
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Bench Press', 1, 10, 110, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Bench Press', 2, 8, 130, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Bench Press', 3, 6, 140, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Overhead Press', 1, 10, 72.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Overhead Press', 2, 8, 77.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Dumbbell Row', 1, 10, 62.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Dumbbell Row', 2, 10, 62.5, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Pull-Up', 1, 7, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Upper body day', '2026-11-30', 'Pull-Up', 2, 6, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'Barbell Back Squat', 1, 8, 185, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'Barbell Back Squat', 2, 6, 205, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'Barbell Back Squat', 3, 5, 215, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'Deadlift', 1, 5, 245, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'Deadlift', 2, 3, 275, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'Walking Lunges', 1, 12, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'Walking Lunges', 2, 12, 35, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'Plank', 1, NULL, NULL, 80, NULL
    UNION ALL SELECT 'demo_alex', 'Leg day', '2026-12-02', 'Plank', 2, NULL, NULL, 80, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', 'Kettlebell Swing', 1, 15, 44, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', 'Kettlebell Swing', 2, 15, 44, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', 'Kettlebell Swing', 3, 15, 44, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', 'Burpees', 1, 17, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', 'Burpees', 2, 17, NULL, NULL, NULL
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', 'Sprint Intervals', 1, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', 'Sprint Intervals', 2, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', 'Sprint Intervals', 3, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_alex', 'HIIT finisher', '2026-12-04', 'Sprint Intervals', 4, NULL, NULL, 20, 0.07
    UNION ALL SELECT 'demo_sam', 'Morning ride', '2026-11-25', 'Cycling', 1, NULL, NULL, 2700, 9.0
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Plank', 1, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Plank', 2, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Plank', 3, NULL, NULL, 60, NULL
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Russian Twist', 1, 20, 10, NULL, NULL
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Russian Twist', 2, 20, 10, NULL, NULL
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Dead Bug', 1, 10, NULL, NULL, NULL
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Dead Bug', 2, 10, NULL, NULL, NULL
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Hamstring Stretch', 1, NULL, NULL, 60, NULL
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Hamstring Stretch', 2, NULL, NULL, 60, NULL
    UNION ALL SELECT 'demo_sam', 'Core and mobility', '2026-11-28', 'Foam Rolling', 1, NULL, NULL, 300, NULL
    UNION ALL SELECT 'demo_sam', 'Row intervals', '2026-12-03', 'Rowing Machine', 1, NULL, NULL, 240, 0.6
    UNION ALL SELECT 'demo_sam', 'Row intervals', '2026-12-03', 'Rowing Machine', 2, NULL, NULL, 240, 0.58
    UNION ALL SELECT 'demo_sam', 'Row intervals', '2026-12-03', 'Rowing Machine', 3, NULL, NULL, 240, 0.56
    UNION ALL SELECT 'demo_sam', 'Row intervals', '2026-12-03', 'Rowing Machine', 4, NULL, NULL, 240, 0.55
    UNION ALL SELECT 'demo_sam', 'Pool laps', '2026-12-05', 'Swimming', 1, NULL, NULL, 1500, 0.62
    UNION ALL SELECT 'demo_sam', 'Long ride', '2026-11-21', 'Cycling', 1, NULL, NULL, 5400, 17.4
    UNION ALL SELECT 'demo_sam', 'Yoga flow', '2026-12-06', 'Cat-Cow Stretch', 1, NULL, NULL, 90, NULL
    UNION ALL SELECT 'demo_sam', 'Yoga flow', '2026-12-06', 'Tree Pose', 1, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_sam', 'Yoga flow', '2026-12-06', 'Tree Pose', 2, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_sam', 'Yoga flow', '2026-12-06', 'Hip Flexor Stretch', 1, NULL, NULL, 60, NULL
    UNION ALL SELECT 'demo_sam', 'Yoga flow', '2026-12-06', 'Hip Flexor Stretch', 2, NULL, NULL, 60, NULL
    UNION ALL SELECT 'demo_jordan', 'Full body basics', '2026-11-26', 'Barbell Back Squat', 1, 10, 85, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Full body basics', '2026-11-26', 'Barbell Back Squat', 2, 10, 85, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Full body basics', '2026-11-26', 'Bench Press', 1, 10, 65, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Full body basics', '2026-11-26', 'Bench Press', 2, 8, 75, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Full body basics', '2026-11-26', 'Single-Leg Stand', 1, NULL, NULL, 30, NULL
    UNION ALL SELECT 'demo_jordan', 'Full body basics', '2026-11-26', 'Single-Leg Stand', 2, NULL, NULL, 30, NULL
    UNION ALL SELECT 'demo_jordan', 'Jump rope circuit', '2026-11-30', 'Jump Rope', 1, NULL, NULL, 180, NULL
    UNION ALL SELECT 'demo_jordan', 'Jump rope circuit', '2026-11-30', 'Jump Rope', 2, NULL, NULL, 180, NULL
    UNION ALL SELECT 'demo_jordan', 'Jump rope circuit', '2026-11-30', 'Jump Rope', 3, NULL, NULL, 180, NULL
    UNION ALL SELECT 'demo_jordan', 'Jump rope circuit', '2026-11-30', 'Mountain Climbers', 1, 30, NULL, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Jump rope circuit', '2026-11-30', 'Mountain Climbers', 2, 30, NULL, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Stretch day', '2026-12-05', 'Hip Flexor Stretch', 1, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_jordan', 'Stretch day', '2026-12-05', 'Hip Flexor Stretch', 2, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_jordan', 'Stretch day', '2026-12-05', 'Hamstring Stretch', 1, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_jordan', 'Stretch day', '2026-12-05', 'Hamstring Stretch', 2, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_jordan', 'Box jump practice', '2026-12-02', 'Box Jumps', 1, 8, NULL, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Box jump practice', '2026-12-02', 'Box Jumps', 2, 8, NULL, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Box jump practice', '2026-12-02', 'Box Jumps', 3, 8, NULL, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Box jump practice', '2026-12-02', 'Walking Lunges', 1, 10, NULL, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Box jump practice', '2026-12-02', 'Walking Lunges', 2, 10, NULL, NULL, NULL
    UNION ALL SELECT 'demo_jordan', 'Walk and balance', '2026-12-06', 'Tree Pose', 1, NULL, NULL, 40, NULL
    UNION ALL SELECT 'demo_jordan', 'Walk and balance', '2026-12-06', 'Tree Pose', 2, NULL, NULL, 40, NULL
    UNION ALL SELECT 'demo_jordan', 'Walk and balance', '2026-12-06', 'Single-Leg Stand', 1, NULL, NULL, 45, NULL
    UNION ALL SELECT 'demo_jordan', 'Walk and balance', '2026-12-06', 'Single-Leg Stand', 2, NULL, NULL, 45, NULL
) AS v
JOIN users AS u ON u.username = v.username
JOIN workouts AS w ON w.user_id = u.user_id AND w.title = v.title AND w.workout_date = v.workout_date
JOIN exercises AS e ON e.name = v.exercise;
