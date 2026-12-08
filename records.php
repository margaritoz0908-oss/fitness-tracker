
<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

try {
    // Find the highest weight recorded for each exercise.
    $statement = $pdo->prepare(
        'SELECT e.name AS exercise,
                c.name AS category,
                MAX(l.weight_lb) AS personal_record
         FROM workout_logs AS l
         JOIN workouts AS w
             ON w.workout_id = l.workout_id
         JOIN exercises AS e
             ON e.exercise_id = l.exercise_id
         JOIN exercise_categories AS c
             ON c.category_id = e.category_id
         WHERE w.user_id = ?
             AND l.weight_lb > 0
         GROUP BY e.exercise_id, e.name, c.name
         ORDER BY e.name'
    );

    $statement->execute([$userId]);
    $records = $statement->fetchAll();

} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Could not load personal records.');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personal Records | Fitness Tracker</title>
    <link rel="stylesheet" href="style.css">
    <script src="theme.js"></script>
</head>
<body>

    <nav aria-label="Main navigation">
        <a href="index.php">Exercise catalog</a>
        <a href="exercises.php">Manage exercises</a>
        <a href="categories.php">Categories</a>
        <a href="workouts.php">My workouts</a>
        <a href="records.php">Personal records</a>
        <a href="login.php">My account</a>
    </nav>

    <h1>Personal Records</h1>

    <p>Welcome, <?= escape($_SESSION['username']) ?>.</p>

    <p>Track the highest weight you have lifted for each exercise.</p>

    <section class="workout-stats">
        <p>
            <strong>Total personal records</strong>
            <?= count($records) ?>
        </p>
    </section>

    <?php if (!$records): ?>

        <article>
            <h2>No personal records yet</h2>
            <p>Log an exercise with a weight to start tracking your personal records.</p>
            <a href="workouts.php">Go to my workouts</a>
        </article>

    <?php else: ?>

        <?php foreach ($records as $record): ?>

            <article>
                <h2><?= escape($record['exercise']) ?></h2>

                <p>
                    Category:
                    <?= escape($record['category']) ?>
                </p>

                <h3>
                    Personal best:
                    <?= escape(rtrim(rtrim(
                        number_format(
                            (float) $record['personal_record'],
                            2, '.', ''
                        ), '0'), '.')) ?> lb
                </h3>
            </article>

        <?php endforeach; ?>

    <?php endif; ?>

    <p>
        <a href="workouts.php">Back to my workouts</a>
    </p>

</body>
</html>
