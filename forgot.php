<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

// DEMO FEATURE: this server cannot send email, so the reset link is shown
// on the page instead of being emailed. In a real deployment, remove the
// "demo link" block below and email the link to the address instead.
const RESET_MINUTES = 30;

$error = '';
$email = '';
$resetLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $email = is_string($_POST['email'] ?? null)
        ? trim($_POST['email']) : '';

    if (strlen($email) > 254
        || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } else {
        try {
            $pdo->exec('DELETE FROM password_resets
                        WHERE expires_at < NOW()');

            $statement = $pdo->prepare(
                'SELECT user_id FROM users WHERE email = ?'
            );
            $statement->execute([$email]);
            $user = $statement->fetch();

            // A link is shown whether or not the email has an account, so
            // this page never reveals which emails are registered. A link
            // for an unknown email simply does not work.
            $token = bin2hex(random_bytes(32));

            if ($user) {
                $pdo->beginTransaction();

                $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')
                    ->execute([$user['user_id']]);

                $pdo->prepare(
                    'INSERT INTO password_resets
                        (user_id, token_hash, expires_at)
                     VALUES (?, ?, DATE_ADD(NOW(), INTERVAL '
                        . (int) RESET_MINUTES . ' MINUTE))'
                )->execute([$user['user_id'], hash('sha256', $token)]);

                $pdo->commit();
            }

            $resetLink = 'reset.php?token=' . $token;
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($exception->getMessage());
            $error = 'This feature is temporarily unavailable. Try again.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot username or password | Fitness Tracker</title>
    <link rel="stylesheet" href="style.css">
    <script src="theme.js"></script>
</head>
<body class="narrow">
    <a href="index.php">Fitness Tracker</a>

    <h1>Forgot username or password</h1>

    <div class="demo-banner" role="note">
        <strong>Demo feature.</strong>
        This project runs on a local server that cannot send email. A real
        site would email you a reset link. Here, the link is shown on this
        page instead, so anyone who knows an email address could use it.
        Do not use this feature on a real site.
    </div>

    <?php if ($error !== ''): ?>
        <p class="error" role="alert"><?= escape($error) ?></p>
    <?php endif; ?>

    <?php if ($resetLink !== null): ?>
        <p>If an account uses that email address, a reset link would be
            emailed to it. It expires in <?= (int) RESET_MINUTES ?> minutes
            and works once.</p>

        <div class="demo-banner" role="note">
            <strong>Demo only: no email was sent.</strong>
            Use this link instead:
            <a class="demo-link" href="<?= escape($resetLink) ?>">
                <?= escape($resetLink) ?>
            </a>
        </div>

        <p>On the next page you can see your username and change your
            username, your password, or both.</p>
    <?php else: ?>
        <p>Enter the email address you registered with.</p>

        <form method="post">
            <input type="hidden" name="csrf_token"
                   value="<?= escape($_SESSION['csrf_token']) ?>">

            <label for="email">Email</label>
            <input id="email" name="email" type="email" required
                   maxlength="254" autocomplete="email"
                   value="<?= escape($email) ?>">

            <button type="submit">Show demo reset link</button>
        </form>
    <?php endif; ?>

    <p><a href="login.php">Back to log in</a></p>
</body>
</html>
