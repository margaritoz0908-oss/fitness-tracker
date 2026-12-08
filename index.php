<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

try {
    $exercises = $pdo->query(
        'SELECT e.name, c.name AS category
         FROM exercises AS e
         JOIN exercise_categories AS c ON c.category_id = e.category_id
         ORDER BY e.name'
    )->fetchAll();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Could not load the exercise catalog.');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fitness Tracker</title>
    <link rel="stylesheet" href="style.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Fitness Tracker</h1>
    <p>Manage exercises and keep a history of your workouts.</p>

    <nav aria-label="Main navigation">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="workouts.php">My workouts</a>
            <a href="exercises.php">Manage exercises</a>
            <a href="categories.php">Categories</a>
        <?php else: ?>
            <a href="login.php">Log in</a>
            <a href="register.php">Create account</a>
        <?php endif; ?>
    </nav>

    <?php if (isset($_SESSION['user_id'])): ?>
        <p>Welcome, <?= escape($_SESSION['username']) ?>.</p>
        <form method="post" action="logout.php">
            <input type="hidden" name="csrf_token"
                   value="<?= escape($_SESSION['csrf_token']) ?>">
            <button type="submit">Log out</button>
        </form>
    <?php endif; ?>

    <h2>Exercise catalog</h2>
    <?php if (!$exercises): ?>
        <p>No exercises have been added yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($exercises as $exercise): ?>
                <li>
                    <?= escape($exercise['name']) ?>
                    (<?= escape($exercise['category']) ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html><?php
try {
    $password = file_get_contents('/etc/fitness-tracker-db-password');
    if ($password === false) {
        throw new RuntimeException('Database password file is unreadable.');
    }

    $pdo = new PDO(
        'mysql:host=localhost;dbname=fitness_tracker;charset=utf8mb4',
        'fitness_app',
        rtrim($password, "\r\n"),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $exercises = $pdo->query(
        'SELECT e.name AS exercise, c.name AS category
         FROM exercises AS e
         JOIN exercise_categories AS c ON c.category_id = e.category_id
         ORDER BY e.name'
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (RuntimeException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    exit('Could not load the exercise catalog.');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Fitness Tracker</title>
</head>
<body>
    <h1>Fitness Tracker</h1>
    <h2>Exercise Catalog</h2>
    <?php if (!$exercises): ?>
        <p>No exercises have been added yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($exercises as $row): ?>
                <li><?= htmlspecialchars($row['exercise']) ?>
                    (<?= htmlspecialchars($row['category']) ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
