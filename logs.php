<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

$workoutId = filter_var(
    $_GET['workout_id'] ?? '',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$workoutId) {
    http_response_code(400);
    exit('Invalid workout ID.');
}

/** Read an optional whole number between $min and $max; null when blank. */
function optionalInt(mixed $value, int $min, int $max): int|null|false
{
    if (!is_string($value) || trim($value) === '') {
        return null;
    }
    $number = filter_var(
        trim($value),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => $min, 'max_range' => $max]]
    );
    return $number === false ? false : $number;
}

/** Read an optional decimal with at most $places digits after the point. */
function optionalDecimal(mixed $value, int $places): string|null|false
{
    if (!is_string($value) || trim($value) === '') {
        return null;
    }
    $value = trim($value);
    $pattern = '/\A\d{1,5}(\.\d{1,' . $places . '})?\z/';
    return preg_match($pattern, $value) === 1 ? $value : false;
}

function formatDuration(?int $seconds): string
{
    if ($seconds === null) {
        return '';
    }
    return intdiv($seconds, 60) . ':' . str_pad((string) ($seconds % 60), 2, '0', STR_PAD_LEFT);
}

$error = '';
$log = [
    'log_id' => '',
    'exercise_id' => '',
    'set_number' => '',
    'repetitions' => '',
    'weight_lb' => '',
    'duration_seconds' => '',
    'distance_mi' => '',
    'notes' => '',
];

try {
    // The workout must belong to the signed-in user.
    $statement = $pdo->prepare(
        'SELECT * FROM workouts WHERE workout_id = ? AND user_id = ?'
    );
    $statement->execute([$workoutId, $userId]);
    $workout = $statement->fetch();

    if (!$workout) {
        http_response_code(404);
        exit('Workout not found.');
    }

    $exercises = $pdo->query(
        'SELECT e.exercise_id, e.name, c.name AS category
         FROM exercises AS e
         JOIN exercise_categories AS c ON c.category_id = e.category_id
         ORDER BY c.name, e.name'
    )->fetchAll();
    $exerciseIds = array_map('intval', array_column($exercises, 'exercise_id'));

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verifyCsrf();

        $action = $_POST['action'] ?? '';
        $id = filter_var(
            $_POST['log_id'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($action === 'delete' && $id) {
            $statement = $pdo->prepare(
                'DELETE FROM workout_logs WHERE log_id = ? AND workout_id = ?'
            );
            $statement->execute([$id, $workoutId]);
            header('Location: logs.php?workout_id=' . $workoutId, true, 303);
            exit;
        }

        if ($action !== 'save') {
            http_response_code(400);
            exit('Invalid action.');
        }

        $exerciseId = filter_var(
            $_POST['exercise_id'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $setNumber = optionalInt($_POST['set_number'] ?? '', 1, 999);
        $reps = optionalInt($_POST['repetitions'] ?? '', 1, 9999);
        $weight = optionalDecimal($_POST['weight_lb'] ?? '', 2);
        $duration = optionalInt($_POST['duration_seconds'] ?? '', 1, 86400);
        $distance = optionalDecimal($_POST['distance_mi'] ?? '', 3);
        $notes = is_string($_POST['notes'] ?? null)
            ? trim($_POST['notes']) : '';

        $log = [
            'log_id' => $id ?: '',
            'exercise_id' => $exerciseId ?: '',
            'set_number' => $setNumber ?: '',
            'repetitions' => $reps ?? '',
            'weight_lb' => $weight ?? '',
            'duration_seconds' => $duration ?? '',
            'distance_mi' => $distance ?? '',
            'notes' => $notes,
        ];
        foreach (['set_number', 'repetitions', 'weight_lb',
                  'duration_seconds', 'distance_mi'] as $field) {
            if ($log[$field] === false) {
                $log[$field] = '';
            }
        }

        if (!$exerciseId || !in_array($exerciseId, $exerciseIds, true)) {
            $error = 'Choose a valid exercise.';
        } elseif ($setNumber === false) {
            $error = 'Set number must be a whole number from 1 to 999.';
        } elseif ($reps === false) {
            $error = 'Repetitions must be a whole number from 1 to 9999.';
        } elseif ($weight === false) {
            $error = 'Weight must be a number in pounds, with up to 2 decimals.';
        } elseif ($duration === false) {
            $error = 'Duration must be a whole number of seconds from 1 to 86,400.';
        } elseif ($distance === false || ($distance !== null && (float) $distance <= 0)) {
            $error = 'Distance must be more than 0 miles, with up to 3 decimals.';
        } elseif ($reps === null && $duration === null && $distance === null) {
            $error = 'Enter repetitions, duration or distance.';
        } elseif (strlen($notes) > 10000) {
            $error = 'Keep notes under 10,000 bytes.';
        } elseif (($_POST['log_id'] ?? '') !== '' && !$id) {
            $error = 'Invalid log ID.';
        } else {
            try {
                if ($id) {
                    $statement = $pdo->prepare(
                        'UPDATE workout_logs
                         SET exercise_id = ?, set_number = COALESCE(?, set_number),
                             repetitions = ?, weight_lb = ?,
                             duration_seconds = ?, distance_mi = ?, notes = ?
                         WHERE log_id = ? AND workout_id = ?'
                    );
                    $statement->execute([
                        $exerciseId, $setNumber, $reps, $weight,
                        $duration, $distance, $notes, $id, $workoutId,
                    ]);
                } else {
                    // A blank set number becomes the next one for that exercise.
                    $statement = $pdo->prepare(
                        'INSERT INTO workout_logs
                         (workout_id, exercise_id, set_number, repetitions,
                          weight_lb, duration_seconds, distance_mi, notes)
                         SELECT ?, ?, COALESCE(?, MAX(set_number) + 1, 1),
                                ?, ?, ?, ?, ?
                         FROM workout_logs
                         WHERE workout_id = ? AND exercise_id = ?'
                    );
                    $statement->execute([
                        $workoutId, $exerciseId, $setNumber, $reps, $weight,
                        $duration, $distance, $notes, $workoutId, $exerciseId,
                    ]);
                }

                header('Location: logs.php?workout_id=' . $workoutId, true, 303);
                exit;
            } catch (PDOException $exception) {
                if (($exception->errorInfo[1] ?? null) === 1062) {
                    $error = 'That set number already exists for this exercise.';
                } else {
                    throw $exception;
                }
            }
        }
    } elseif (isset($_GET['edit'])) {
        $id = filter_var(
            $_GET['edit'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (!$id) {
            http_response_code(400);
            exit('Invalid log ID.');
        }

        $statement = $pdo->prepare(
            'SELECT * FROM workout_logs WHERE log_id = ? AND workout_id = ?'
        );
        $statement->execute([$id, $workoutId]);
        $found = $statement->fetch();

        if (!$found) {
            http_response_code(404);
            exit('Set not found.');
        }

        $log = array_map(static fn($v) => $v ?? '', $found);
    }

    $statement = $pdo->prepare(
        'SELECT l.*, e.name AS exercise
         FROM workout_logs AS l
         JOIN exercises AS e ON e.exercise_id = l.exercise_id
         WHERE l.workout_id = ?
         ORDER BY e.name, l.set_number'
    );
    $statement->execute([$workoutId]);
    $grouped = [];
    foreach ($statement->fetchAll() as $row) {
        $grouped[$row['exercise']][] = $row;
    }
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Could not load or save sets. Please try again.');
}

$selfUrl = 'logs.php?workout_id=' . $workoutId;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sets | <?= escape($workout['title']) ?> | Fitness Tracker</title>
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

    <p><a href="workouts.php">&larr; Back to my workouts</a></p>
    <h1><?= escape($workout['title']) ?></h1>
    <p><?= escape($workout['workout_date']) ?></p>

    <h2><?= $log['log_id'] ? 'Edit set' : 'Add set' ?></h2>

    <?php if ($error !== ''): ?>
        <p class="error" role="alert"><?= escape($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= escape($selfUrl) ?>">
        <input type="hidden" name="csrf_token"
               value="<?= escape($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="log_id"
               value="<?= escape((string) $log['log_id']) ?>">

        <label for="exercise">Exercise</label>
        <select id="exercise" name="exercise_id" required>
            <option value="">Choose an exercise</option>
            <?php
            $currentCategory = null;
            foreach ($exercises as $exercise):
                if ($exercise['category'] !== $currentCategory):
                    if ($currentCategory !== null) { echo '</optgroup>'; }
                    $currentCategory = $exercise['category'];
                    echo '<optgroup label="' . escape($currentCategory) . '">';
                endif;
            ?>
                <option value="<?= (int) $exercise['exercise_id'] ?>"
                    <?= (string) $log['exercise_id']
                        === (string) $exercise['exercise_id']
                        ? 'selected' : '' ?>>
                    <?= escape($exercise['name']) ?>
                </option>
            <?php endforeach;
            if ($currentCategory !== null) { echo '</optgroup>'; } ?>
        </select>

        <label for="set_number">Set number (leave blank for the next one)</label>
        <input id="set_number" name="set_number" type="number"
               min="1" max="999" step="1"
               value="<?= escape((string) $log['set_number']) ?>">

        <label for="repetitions">Repetitions</label>
        <input id="repetitions" name="repetitions" type="number"
               min="1" max="9999" step="1"
               value="<?= escape((string) $log['repetitions']) ?>">

        <label for="weight_lb">Weight (lb)</label>
        <input id="weight_lb" name="weight_lb" inputmode="decimal"
               maxlength="8"
               value="<?= escape((string) $log['weight_lb']) ?>">

        <label for="duration_seconds">Duration (seconds)</label>
        <input id="duration_seconds" name="duration_seconds" type="number"
               min="1" max="86400" step="1"
               value="<?= escape((string) $log['duration_seconds']) ?>">

        <label for="distance_mi">Distance (mi)</label>
        <input id="distance_mi" name="distance_mi" inputmode="decimal"
               maxlength="9"
               value="<?= escape((string) $log['distance_mi']) ?>">
        <small class="hint">Enter repetitions, duration or distance. Weight is optional.</small>

        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  maxlength="10000"><?= escape((string) $log['notes']) ?></textarea>

        <button type="submit">Save set</button>
        <?php if ($log['log_id']): ?>
            <a href="<?= escape($selfUrl) ?>">Cancel editing</a>
        <?php endif; ?>
    </form>

    <h2>Sets in this workout</h2>

    <?php if (!$grouped): ?>
        <p>No sets recorded yet.</p>
    <?php endif; ?>

    <?php foreach ($grouped as $exerciseName => $rows): ?>
        <article>
            <h3><?= escape($exerciseName) ?></h3>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Set</th>
                        <th scope="col">Reps</th>
                        <th scope="col">Weight</th>
                        <th scope="col">Time</th>
                        <th scope="col">Distance</th>
                        <th scope="col">Notes</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= (int) $row['set_number'] ?></td>
                        <td><?= $row['repetitions'] !== null ? (int) $row['repetitions'] : '' ?></td>
                        <td><?= $row['weight_lb'] !== null
                            ? escape(rtrim(rtrim((string) $row['weight_lb'], '0'), '.')) . ' lb' : '' ?></td>
                        <td><?= escape(formatDuration($row['duration_seconds'] !== null
                            ? (int) $row['duration_seconds'] : null)) ?></td>
                        <td><?= $row['distance_mi'] !== null
                            ? escape(rtrim(rtrim((string) $row['distance_mi'], '0'), '.')) . ' mi' : '' ?></td>
                        <td><?= escape($row['notes'] ?? '') ?></td>
                        <td>
                            <a href="<?= escape($selfUrl) ?>&amp;edit=<?= (int) $row['log_id'] ?>">Edit set</a>
                            <form method="post" action="<?= escape($selfUrl) ?>"
                                  onsubmit="return confirm('Delete this set?')">
                                <input type="hidden" name="csrf_token"
                                       value="<?= escape($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="log_id"
                                       value="<?= (int) $row['log_id'] ?>">
                                <button class="delete" type="submit">Delete set</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </article>
    <?php endforeach; ?>
</body>
</html>
