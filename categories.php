<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

function ownsCategory(PDO $pdo, int $id, int $userId): bool
{
    $statement = $pdo->prepare(
        'SELECT 1 FROM exercise_categories
         WHERE category_id = ? AND created_by = ?'
    );
    $statement->execute([$id, $userId]);
    return (bool) $statement->fetchColumn();
}

$error = '';
$userId = (int) $_SESSION['user_id'];
$category = [
    'category_id' => '',
    'name' => '',
    'description' => '',
];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verifyCsrf();

        $action = $_POST['action'] ?? '';
        $id = filter_var(
            $_POST['category_id'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($action === 'delete' && $id) {
            try {
                $statement = $pdo->prepare(
                    'DELETE FROM exercise_categories
                     WHERE category_id = ? AND created_by = ?'
                );
                $statement->execute([$id, $userId]);
                if ($statement->rowCount() === 0) {
                    http_response_code(403);
                    $error = 'You can only delete categories you created.';
                } else {
                    header('Location: categories.php', true, 303);
                    exit;
                }
            } catch (PDOException $exception) {
                if (($exception->errorInfo[1] ?? null) === 1451) {
                    $error = 'This category still has exercises. '
                           . 'Move or delete them first.';
                } else {
                    throw $exception;
                }
            }
        } elseif ($action === 'save') {
            $name = is_string($_POST['name'] ?? null)
                ? trim($_POST['name']) : '';
            $description = is_string($_POST['description'] ?? null)
                ? trim($_POST['description']) : '';

            $category = [
                'category_id' => $id ?: '',
                'name' => $name,
                'description' => $description,
            ];

            if ($name === '' || strlen($name) > 80) {
                $error = 'Enter a category name of up to 80 bytes.';
            } elseif (strlen($description) > 10000) {
                $error = 'Keep the description under 10,000 bytes.';
            } elseif (($_POST['category_id'] ?? '') !== '' && !$id) {
                $error = 'Invalid category ID.';
            } elseif ($id && !ownsCategory($pdo, $id, $userId)) {
                http_response_code(403);
                $error = 'You can only edit categories you created.';
            } else {
                try {
                    if ($id) {
                        $statement = $pdo->prepare(
                            'UPDATE exercise_categories
                             SET name = ?, description = ?
                             WHERE category_id = ? AND created_by = ?'
                        );
                        $statement->execute([
                            $name, $description, $id, $userId,
                        ]);
                    } else {
                        $statement = $pdo->prepare(
                            'INSERT INTO exercise_categories
                             (name, description, created_by)
                             VALUES (?, ?, ?)'
                        );
                        $statement->execute([$name, $description, $userId]);
                    }

                    header('Location: categories.php', true, 303);
                    exit;
                } catch (PDOException $exception) {
                    if (($exception->errorInfo[1] ?? null) === 1062) {
                        $error = 'A category with that name already exists.';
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
            exit('Invalid category ID.');
        }

        $statement = $pdo->prepare(
            'SELECT * FROM exercise_categories WHERE category_id = ?'
        );
        $statement->execute([$id]);
        $found = $statement->fetch();

        if (!$found) {
            http_response_code(404);
            exit('Category not found.');
        }

        if ((int) $found['created_by'] !== $userId) {
            http_response_code(403);
            exit('You can only edit categories you created.');
        }

        $category = $found;
    }

    $categories = $pdo->query(
        'SELECT c.category_id, c.name, c.description, c.created_by,
                u.username AS owner,
                COUNT(e.exercise_id) AS exercise_count
         FROM exercise_categories AS c
         LEFT JOIN users AS u ON u.user_id = c.created_by
         LEFT JOIN exercises AS e ON e.category_id = c.category_id
         GROUP BY c.category_id, c.name, c.description,
                  c.created_by, u.username
         ORDER BY c.name'
    )->fetchAll();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Could not load or save categories. Please try again.');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories | Fitness Tracker</title>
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

    <h1>Exercise categories</h1>
    <p>Everyone can use every category. You can edit or delete only
       the categories you created. Built-in categories are read-only.</p>

    <h2><?= $category['category_id'] ? 'Edit category' : 'Add category' ?></h2>

    <?php if ($error !== ''): ?>
        <p class="error" role="alert"><?= escape($error) ?></p>
    <?php endif; ?>

    <form method="post" action="categories.php">
        <input type="hidden" name="csrf_token"
               value="<?= escape($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="category_id"
               value="<?= escape((string) $category['category_id']) ?>">

        <label for="name">Category name</label>
        <input id="name" name="name" required maxlength="80"
               value="<?= escape($category['name']) ?>">

        <label for="description">Description (optional)</label>
        <textarea id="description" name="description" rows="3"
                  maxlength="10000"><?= escape($category['description'] ?? '') ?></textarea>

        <button type="submit">Save category</button>
        <?php if ($category['category_id']): ?>
            <a href="categories.php">Cancel editing</a>
        <?php endif; ?>
    </form>

    <h2>All categories</h2>

    <?php if (!$categories): ?>
        <p>No categories yet.</p>
    <?php endif; ?>

    <?php foreach ($categories as $row): ?>
        <article>
            <h3><?= escape($row['name']) ?></h3>
            <p><?= (int) $row['exercise_count'] ?>
               exercise<?= (int) $row['exercise_count'] === 1 ? '' : 's' ?></p>
            <p class="description"><?= escape($row['description'] ?? '') ?></p>
            <p><small class="hint">
                <?= $row['created_by'] === null
                    ? 'Built-in'
                    : 'Added by ' . escape($row['owner']) ?>
            </small></p>

            <?php if ((int) $row['created_by'] === $userId): ?>
                <a href="categories.php?edit=<?= (int) $row['category_id'] ?>">
                    Edit category
                </a>

                <form method="post" action="categories.php"
                      onsubmit="return confirm('Delete this category?')">
                    <input type="hidden" name="csrf_token"
                           value="<?= escape($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="category_id"
                           value="<?= (int) $row['category_id'] ?>">
                    <button class="delete" type="submit">Delete category</button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</body>
</html>
