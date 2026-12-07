<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

// DEMO FEATURE: see forgot.php. The token in the link proves the visitor
// followed a reset link; here that link is shown on screen, not emailed.

function findReset(PDO $pdo, string $token): array|false
{
    if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
        return false;
    }

    $statement = $pdo->prepare(
        'SELECT r.reset_id, r.user_id, u.username
         FROM password_resets r
         JOIN users u ON u.user_id = r.user_id
         WHERE r.token_hash = ? AND r.used_at IS NULL
           AND r.expires_at > NOW()'
    );
    $statement->execute([hash('sha256', $token)]);

    return $statement->fetch();
}

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$source = $isPost ? $_POST : $_GET;
$token = is_string($source['token'] ?? null) ? $source['token'] : '';

$error = '';
$reset = false;
$newUsername = '';

try {
    $reset = findReset($pdo, $token);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $error = 'This feature is temporarily unavailable. Try again.';
}

if ($isPost && $reset) {
    verifyCsrf();

    $newUsername = is_string($_POST['username'] ?? null)
        ? trim($_POST['username']) : '';
    $newPassword = is_string($_POST['password'] ?? null)
        ? $_POST['password'] : '';
    $confirm = is_string($_POST['confirm'] ?? null)
        ? $_POST['confirm'] : '';

    if ($newUsername === '') {
        $newUsername = $reset['username'];
    }

    $changeUsername = $newUsername !== $reset['username'];
    $changePassword = $newPassword !== '';

    if (!$changeUsername && !$changePassword) {
        $error = 'Enter a new username, a new password, or both.';
    } elseif ($changeUsername
        && !preg_match('/\A[A-Za-z0-9_]{3,50}\z/', $newUsername)) {
        $error = 'Use 3–50 letters, numbers, or underscores for your username.';
    } elseif ($changePassword
        && (strlen($newPassword) < 12 || strlen($newPassword) > 72)) {
        $error = 'Use a password between 12 and 72 bytes long.';
    } elseif ($changePassword && str_contains($newPassword, "\0")) {
        $error = 'The password contains an unsupported character.';
    } elseif ($changePassword && !hash_equals($newPassword, $confirm)) {
        $error = 'The two passwords do not match.';
    } else {
        try {
            $pdo->beginTransaction();

            // Claim the token first so it can only be used once.
            $claim = $pdo->prepare(
                'UPDATE password_resets SET used_at = NOW()
                 WHERE reset_id = ? AND used_at IS NULL
                   AND expires_at > NOW()'
            );
            $claim->execute([$reset['reset_id']]);

            if ($claim->rowCount() !== 1) {
                $pdo->rollBack();
                $reset = false;
            } else {
                if ($changeUsername) {
                    $pdo->prepare(
                        'UPDATE users SET username = ? WHERE user_id = ?'
                    )->execute([$newUsername, $reset['user_id']]);
                }

                if ($changePassword) {
                    $pdo->prepare(
                        'UPDATE users SET password_hash = ?
                         WHERE user_id = ?'
                    )->execute([
                        password_hash($newPassword, PASSWORD_DEFAULT),
                        $reset['user_id'],
                    ]);
                }

                $pdo->prepare(
                    'DELETE FROM password_resets WHERE user_id = ?'
                )->execute([$reset['user_id']]);

                $pdo->commit();

                // Sign out so the person logs in with the new details.
                session_regenerate_id(true);
                unset($_SESSION['user_id'], $_SESSION['username']);

                header('Location: login.php?reset=1', true, 303);
                exit;
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if (($exception->errorInfo[1] ?? null) === 1062) {
                $error = 'That username is already taken.';
            } else {
                error_log($exception->getMessage());
                $error = 'This feature is temporarily unavailable. Try again.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>Change username or password | Fitness Tracker</title>
    <link rel="stylesheet" href="style.css">
    <script src="theme.js"></script>
</head>
<body class="narrow">
    <a href="index.php">Fitness Tracker</a>

    <div class="demo-banner" role="note">
        <strong>Demo feature.</strong>
        A real site would only show this page to someone who opened a link
        from their email. Here the link is shown on screen, so it is not
        secure. Do not use this feature on a real site.
    </div>

    <?php if (!$reset): ?>
        <h1>Reset link not valid</h1>
        <?php if ($error !== ''): ?>
            <p class="error" role="alert"><?= escape($error) ?></p>
        <?php else: ?>
            <p class="error" role="alert">This link is invalid, has
                expired, or was already used.</p>
        <?php endif; ?>
        <p><a href="forgot.php">Get a new demo reset link</a></p>
    <?php else: ?>
        <h1>Change username or password</h1>

        <p>Your current username is
            <strong><?= escape($reset['username']) ?></strong>.</p>
        <p>Change your username, your password, or both. Leave a field
            as it is to keep it.</p>

        <?php if ($error !== ''): ?>
            <p class="error" role="alert"><?= escape($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token"
                   value="<?= escape($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="token"
                   value="<?= escape($token) ?>">

            <label for="username">Username</label>
            <input id="username" name="username" required
                   maxlength="50" autocomplete="username"
                   value="<?= escape($newUsername !== ''
                       ? $newUsername : $reset['username']) ?>">

            <label for="password">New password (optional)</label>
            <input id="password" name="password" type="password"
                   minlength="12" maxlength="72"
                   autocomplete="new-password">
            <small class="hint">12–72 characters. Leave blank to keep your
                current password.</small>

            <label for="confirm">Confirm new password</label>
            <input id="confirm" name="confirm" type="password"
                   maxlength="72" autocomplete="new-password">

            <button type="submit">Save changes</button>
        </form>
    <?php endif; ?>

    <p><a href="login.php">Back to log in</a></p>
</body>
</html>
