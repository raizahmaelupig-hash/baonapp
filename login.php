<?php
require 'db.php';

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $s = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
    $s->execute([trim($_POST['username'] ?? '')]);
    $a = $s->fetch();

    if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $a['username'];
        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Log in · MilkTea Bliss</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <main class="auth">
        <div class="brand">🧋 MilkTea Bliss</div>
        <h2>Admin login</h2>

        <?php if ($error): ?>
            <p class="alert error"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= csrf() ?>">

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" required autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <button>Log in</button>
        </form>

        <p class="foot"><a href="setup.php">First-time setup</a></p>
    </main>
</body>
</html>
