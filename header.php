<?php
require_once 'db.php';
require_login();


$page = basename($_SERVER['PHP_SELF']);


$nav = [
    'index.php'    => 'Dashboard',
    'products.php' => 'Products',
    'orders.php'   => 'New Order',
    'history.php'  => 'Sales History',
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>MilkTea Bliss</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="sidebar">
        <div class="brand">🧋 MilkTea Bliss</div>
        <?php foreach ($nav as $href => $label): ?>
            <a href="<?= $href ?>"<?= $page === $href ? ' class="active"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
        <a href="logout.php" class="logout">Log out</a>
    </nav>

    <main class="content">
