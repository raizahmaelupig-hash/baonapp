<?php
require 'header.php';

$p = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();  
$o = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();    
$s = $pdo->query('SELECT COALESCE(SUM(total), 0) FROM orders')->fetchColumn(); 

$today = $pdo->query(
    'SELECT COUNT(*) n, COALESCE(SUM(total), 0) total
     FROM orders
     WHERE DATE(order_date) = CURDATE()'
)->fetch();


$recent = $pdo->query(
    'SELECT id, customer_name, order_date, total
     FROM orders
     ORDER BY id DESC
     LIMIT 5'
)->fetchAll();


$top = $pdo->query(
    'SELECT product_name, SUM(quantity) qty, SUM(subtotal) sales
     FROM order_items
     GROUP BY product_name
     ORDER BY qty DESC
     LIMIT 5'
)->fetchAll();


$low = $pdo->query(
    'SELECT id, name, stock
     FROM products
     WHERE stock <= 5
     ORDER BY stock, name'
)->fetchAll();
?>

<header class="page-head head-row">
    <div>
        <h1>Dashboard</h1>
        <p>Welcome back, <?= e($_SESSION['admin']) ?> · <?= date('l, F j, Y') ?></p>
    </div>
    <div class="form-actions">
        <a class="btn" href="orders.php">+ New order</a>
        <a class="btn btn-ghost" href="products.php">Add product</a>
    </div>
</header>


<div class="cards">
    <article>
        <h3>Today's Sales</h3>
        <strong>₱<?= number_format($today['total'], 2) ?></strong>
        <small><?= $today['n'] ?> order<?= $today['n'] == 1 ? '' : 's' ?> today</small>
    </article>
    <article>
        <h3>Total Sales</h3>
        <strong>₱<?= number_format($s, 2) ?></strong>
        <small>All time</small>
    </article>
    <article>
        <h3>Orders</h3>
        <strong><?= $o ?></strong>
        <small>All time</small>
    </article>
    <article>
        <h3>Products</h3>
        <strong><?= $p ?></strong>
        <small><?= count($low) ?> low on stock</small>
    </article>
</div>

<div class="grid2">

    <section class="panel">
        <div class="panel-head">
            <h2>Recent orders</h2>
            <a href="history.php">View all</a>
        </div>

        <?php if (!$recent): ?>
            <p class="empty">No orders yet.</p>
        <?php else: ?>
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th class="num">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent as $r): ?>
                            <tr>
                                <td>#<?= $r['id'] ?></td>
                                <td><?= e($r['customer_name']) ?></td>
                                <td><?= e(date('M j, g:i A', strtotime($r['order_date']))) ?></td>
                                <td class="num">₱<?= number_format($r['total'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <div>
  
        <section class="panel">
            <h2>Best sellers</h2>

            <?php if (!$top): ?>
                <p class="empty">No sales yet.</p>
            <?php else: ?>
                <?php $max = max(array_column($top, 'qty')); ?>
                <ul class="bars">
                    <?php foreach ($top as $t): ?>
                        <li>
                            <div class="bar-label">
                                <span><?= e($t['product_name']) ?></span>
                                <span><?= $t['qty'] ?> sold</span>
                            </div>
                            <div class="bar">
                                <div style="width:<?= round($t['qty'] / $max * 100) ?>%"></div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="panel">
            <h2>Low stock</h2>

            <?php if (!$low): ?>
                <p class="empty">All products are well stocked.</p>
            <?php else: ?>
                <ul class="stock-list">
                    <?php foreach ($low as $l): ?>
                        <li>
                            <a href="products.php?edit=<?= $l['id'] ?>"><?= e($l['name']) ?></a>
                            <span class="badge<?= $l['stock'] > 0 ? ' warn' : '' ?>">
                                <?= $l['stock'] > 0 ? $l['stock'] . ' left' : 'Out' ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php require 'footer.php'; ?>
