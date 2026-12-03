<?php
require 'db.php';


$count = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($count) {
    die('An admin account already exists. <a href="login.php">Log in</a>.');
}

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';

    if (strlen($u) < 3 || strlen($p) < 6) {
        $error = 'Username must be 3+ characters and password 6+ characters.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
        $stmt->execute([$u, password_hash($p, PASSWORD_DEFAULT)]);
        header('Location: login.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Setup · MilkTea Bliss</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <main class="auth">
        <div class="brand">🧋 MilkTea Bliss</div>
        <h2>Create the first admin</h2>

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
                <label for="password">
                    Password <span style="color:var(--muted);font-weight:400">(6+ characters)</span>
                </label>
                <input id="password" type="password" name="password" required>
            </div>

            <button>Create admin</button>
        </form>
    </main>
</body>
</html>
