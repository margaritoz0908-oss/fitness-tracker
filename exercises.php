<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

function ownsExercise(PDO $pdo, int $id, int $userId): bool
{
    $statement = $pdo->prepare(
        'SELECT 1 FROM exercises WHERE exercise_id = ? AND created_by = ?'
    );
    $statement->execute([$id, $userId]);
    return (bool) $statement->fetchColumn();
}

$error = '';
$userId = (int) $_SESSION['user_id'];
$exercise = [
    'exercise_id' => '',
    'category_id' => '',
    'name' => '',
    'description' => '',
];

$search = is_string($_GET['search'] ?? null)
    ? trim($_GET['search']) : '';

try {
    $categories = $pdo->query(
        'SELECT category_id, name
         FROM exercise_categories ORDER BY name'
    )->fetchAll();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verifyCsrf();

        $action = $_POST['action'] ?? '';
        $id = filter_var(
            $_POST['exercise_id'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($action === 'delete' && $id) {
            try {
                $statement = $pdo->prepare(
                    'DELETE FROM exercises
                     WHERE exercise_id = ? AND created_by = ?'
                );
                $statement->execute([$id, $userId]);
                if ($statement->rowCount() === 0) {
                    http_response_code(403);
                    $error = 'You can only delete exercises you created.';
                } else {
                    header('Location: exercises.php', true, 303);
                    exit;
                }
            } catch (PDOException $exception) {
                if (($exception->errorInfo[1] ?? null) === 1451) {
                    $error = 'This exercise is used in workout history and cannot be deleted.';
                } else {
                    throw $exception;
                }
            }
        } elseif ($action === 'save') {
            $name = is_string($_POST['name'] ?? null)
                ? trim($_POST['name']) : '';
            $description = is_string($_POST['description'] ?? null)
                ? trim($_POST['description']) : '';
            $categoryId = filter_var(
                $_POST['category_id'] ?? '',
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            $exercise = [
                'exercise_id' => $id ?: '',
                'category_id' => $categoryId ?: '',
                'name' => $name,
                'description' => $description,
            ];

            $categoryIds = array_map(
                'intval',
                array_column($categories, 'category_id')
            );

            if ($name === '' || strlen($name) > 100) {
                $error = 'Enter an exercise name of up to 100 bytes.';
            } elseif (!$categoryId
                || !in_array($categoryId, $categoryIds, true)) {
                $error = 'Choose a valid category.';
            } elseif (strlen($description) > 10000) {
                $error = 'Keep the description under 10,000 bytes.';
            } elseif (($_POST['exercise_id'] ?? '') !== '' && !$id) {
                $error = 'Invalid exercise ID.';
            } elseif ($id && !ownsExercise($pdo, $id, $userId)) {
                http_response_code(403);
                $error = 'You can only edit exercises you created.';
            } else {
                try {
                    if ($id) {
                        $statement = $pdo->prepare(
                            'UPDATE exercises
                             SET category_id = ?, name = ?, description = ?
                             WHERE exercise_id = ? AND created_by = ?'
                        );
                        $statement->execute([
                            $categoryId, $name, $description, $id, $userId,
                        ]);
                    } else {
                        $statement = $pdo->prepare(
                            'INSERT INTO exercises
                             (category_id, name, description, created_by)
                             VALUES (?, ?, ?, ?)'
                        );
                        $statement->execute([
                            $categoryId, $name, $description, $userId,
                        ]);
                    }

                    header('Location: exercises.php', true, 303);
                    exit;
                } catch (PDOException $exception) {
                    if (($exception->errorInfo[1] ?? null) === 1062) {
                        $error = 'An exercise with that name already exists.';
                    } else {
                        throw $exception;
                    }
                }
            }
        } else {
            http_response_code(400);
            exit('Invalid action.');
        }
    } elseif (isset($_GET['edit'])) {
        $id = filter_var(
            $_GET['edit'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (!$id) {
            http_response_code(400);
            exit('Invalid exercise ID.');
        }

        $statement = $pdo->prepare(
            'SELECT * FROM exercises WHERE exercise_id = ?'
        );
        $statement->execute([$id]);
        $found = $statement->fetch();

        if (!$found) {
            http_response_code(404);
            exit('Exercise not found.');
        }

        if ((int) $found['created_by'] !== $userId) {
            http_response_code(403);
            exit('You can only edit exercises you created.');
        }

        $exercise = $found;
    }

    $statement = $pdo->prepare(
        'SELECT e.*, c.name AS category, u.username AS owner
         FROM exercises AS e
         JOIN exercise_categories AS c ON c.category_id = e.category_id
         LEFT JOIN users AS u ON u.user_id = e.created_by
         WHERE e.name LIKE ? OR c.name LIKE ?
         ORDER BY e.name'
    );
    $statement->execute(['%' . $search . '%', '%' . $search . '%']);
    $exercises = $statement->fetchAll();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Could not load or save exercises. Please try again.');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercises | Fitness Tracker</title>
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

    <h1>Manage exercises</h1>
    <p>Everyone can see the whole catalog. You can edit or delete only
       the exercises you added.</p>

    <h2><?= $exercise['exercise_id'] ? 'Edit exercise' : 'Add exercise' ?></h2>

    <?php if ($error !== ''): ?>
        <p class="error" role="alert"><?= escape($error) ?></p>
    <?php endif; ?>

    <form method="post" action="exercises.php">
        <input type="hidden" name="csrf_token"
               value="<?= escape($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="exercise_id"
               value="<?= escape((string) $exercise['exercise_id']) ?>">

        <label for="name">Exercise name</label>
        <input id="name" name="name" required maxlength="100"
               value="<?= escape($exercise['name']) ?>">

        <label for="category">Category</label>
        <select id="category" name="category_id" required>
            <option value="">Choose a category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['category_id'] ?>"
                    <?= (string) $exercise['category_id']
                        === (string) $category['category_id']
                        ? 'selected' : '' ?>>
                    <?= escape($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"
                  maxlength="10000"><?= escape($exercise['description'] ?? '') ?></textarea>

        <button type="submit">Save exercise</button>
        <?php if ($exercise['exercise_id']): ?>
            <a href="exercises.php">Cancel editing</a>
        <?php endif; ?>
    </form>

    <h2>Exercise catalog</h2>

    <form method="get" action="exercises.php">
        <label for="search">Search by exercise or category</label>
        <input id="search" name="search"
               value="<?= escape($search) ?>">
        <button type="submit">Search</button>
        <a href="exercises.php">Clear search</a>
    </form>

    <?php if (!$exercises): ?>
        <p>No exercises found.</p>
    <?php endif; ?>

    <?php foreach ($exercises as $row): ?>
        <article>
            <h3><?= escape($row['name']) ?></h3>
            <p><?= escape($row['category']) ?></p>
            <p class="description"><?= escape($row['description'] ?? '') ?></p>

            <p><small class="hint">
                <?= $row['created_by'] === null
                    ? 'Built-in'
                    : 'Added by ' . escape($row['owner']) ?>
            </small></p>

            <?php if ((int) $row['created_by'] === $userId): ?>
                <a href="exercises.php?edit=<?= (int) $row['exercise_id'] ?>">
                    Edit exercise
                </a>

                <form method="post" action="exercises.php"
                      onsubmit="return confirm('Delete this exercise?')">
                    <input type="hidden" name="csrf_token"
                           value="<?= escape($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="exercise_id"
                           value="<?= (int) $row['exercise_id'] ?>">
                    <button class="delete" type="submit">Delete exercise</button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</body>
</html>

