
<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

$error = '';
$username = '';

// Set the login attempt limit.
$maxAttempts = 5;
$lockoutTime = 300;

// Initialize failed login attempts.
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if (!isset($_SESSION['lockout_until'])) {
    $_SESSION['lockout_until'] = 0;
}

// Reset attempts when the waiting period ends.
if ($_SESSION['lockout_until'] > 0
    && time() >= $_SESSION['lockout_until']) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['lockout_until'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $username = is_string($_POST['username'] ?? null)
        ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null)
        ? $_POST['password'] : '';

    // Check if login attempts are temporarily blocked.
    if (time() < $_SESSION['lockout_until']) {
        $error = 'Too many failed login attempts. Please try again in 5 minutes.';
    } else {
        try {
            $statement = $pdo->prepare(
                'SELECT user_id, username, password_hash
                 FROM users WHERE username = ?'
            );
            $statement->execute([$username]);
            $user = $statement->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                // Reset failed attempts after a successful login.
                $_SESSION['login_attempts'] = 0;
                $_SESSION['lockout_until'] = 0;

                // Send the user directly to their workouts.
                header('Location: workouts.php', true, 303);
                exit;
            }

            // Record a failed login attempt.
            $_SESSION['login_attempts']++;

            if ($_SESSION['login_attempts'] >= $maxAttempts) {
                $_SESSION['lockout_until'] = time() + $lockoutTime;
                $error = 'Too many failed login attempts. Please try again in 5 minutes.';
            } else {
                $remaining = $maxAttempts - $_SESSION['login_attempts'];
                $error = 'Incorrect username or password. Attempts remaining: '
                    . $remaining;
            }

        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'Login is temporarily unavailable. Try again.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in | Fitness Tracker</title>
    <link rel="stylesheet" href="style.css">
    <script src="theme.js"></script>
</head>
<body class="narrow">
    <a href="index.php">Fitness Tracker</a>

    <?php if (isset($_SESSION['user_id'])): ?>
        <h1>You’re logged in</h1>
        <p>Welcome, <?= escape($_SESSION['username']) ?>.</p>
        <p><a href="workouts.php">View my workouts</a></p>
        <p><a href="index.php">View exercise catalog</a></p>
    <?php else: ?>
        <h1>Log in</h1>

        <?php if (($_GET['reset'] ?? '') === '1'): ?>
            <p class="success" role="status">Your account was updated.
                Log in with your new details.</p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="error" role="alert"><?= escape($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token"
                   value="<?= escape($_SESSION['csrf_token']) ?>">

            <label for="username">Username</label>
            <input id="username" name="username" required
                   maxlength="50" autocomplete="username"
                   value="<?= escape($username) ?>">

            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   required autocomplete="current-password">

            <button type="submit">Log in</button>
        </form>

        <p><a href="register.php">Create an account</a></p>
        <p><a href="forgot.php">Forgot your username or password?</a>
            (demo feature)</p>
    <?php endif; ?>
</body>
</html>
