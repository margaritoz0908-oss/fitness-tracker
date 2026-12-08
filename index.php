
<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

$search = is_string($_GET['search'] ?? null)
    ? trim($_GET['search']) : '';

$category = is_string($_GET['category'] ?? null)
    ? $_GET['category'] : '';

try {
    // Load all exercise categories for the dropdown.
    $categories = $pdo->query(
        'SELECT category_id, name
         FROM exercise_categories
         ORDER BY name'
    )->fetchAll();

    // Search and filter the exercise catalog.
    $sql = 'SELECT e.name, c.name AS category
            FROM exercises AS e
            JOIN exercise_categories AS c
            ON c.category_id = e.category_id
            WHERE 1 = 1';

    $params = [];

    if ($search !== '') {
        $sql .= ' AND e.name LIKE ?';
        $params[] = '%' . $search . '%';
    }

    if ($category !== '') {
        $sql .= ' AND c.category_id = ?';
        $params[] = $category;
    }

    $sql .= ' ORDER BY e.name';

    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    $exercises = $statement->fetchAll();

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
            <a href="records.php">Personal records</a>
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

    <form method="get" action="index.php">

        <label for="search">Search exercises</label>
        <input type="search" id="search" name="search"
               placeholder="Enter an exercise name"
               value="<?= escape($search) ?>">

        <label for="category">Exercise category</label>
        <select id="category" name="category">
            <option value="">All categories</option>

            <?php foreach ($categories as $row): ?>
                <option value="<?= (int) $row['category_id'] ?>"
                    <?= $category === (string) $row['category_id']
                        ? 'selected' : '' ?>>
                    <?= escape($row['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit">Search</button>
        <a href="index.php">Clear filters</a>

    </form>

    <p>
        <?= count($exercises) ?>
        exercise<?= count($exercises) === 1 ? '' : 's' ?> found.
    </p>

    <?php if (!$exercises): ?>
        <p>No matching exercises found.</p>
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
</html>
