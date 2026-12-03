<?php
require 'db.php';
require_login();


$orders = $pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();


$details = $pdo->prepare('SELECT product_name, quantity, subtotal FROM order_items WHERE order_id = ?');

require 'header.php';
?>

<header class="page-head">
    <h1>Sales History</h1>
</header>

<section class="panel">
    <?php if (!$orders): ?>
        <p class="empty">No orders yet.</p>
    <?php else: ?>
        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th class="num">Total</th>
                        <th class="num">Paid</th>
                        <th class="num">Change</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <?php
                        $details->execute([$o['id']]);
                        $items = $details->fetchAll();
                        ?>
                        <tr>
                            <td>#<?= $o['id'] ?></td>
                            <td><?= e($o['customer_name']) ?></td>
                            <td><?= e(date('M j, Y g:i A', strtotime($o['order_date']))) ?></td>
                            <td>
                                <ul class="items">
                                    <?php foreach ($items as $i): ?>
                                        <li>
                                            <span><?= e($i['product_name']) ?> × <?= $i['quantity'] ?></span>
                                            · ₱<?= number_format($i['subtotal'], 2) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                            <td class="num">₱<?= number_format($o['total'], 2) ?></td>
                            <td class="num">₱<?= number_format($o['amount_paid'], 2) ?></td>
                            <td class="num">₱<?= number_format($o['change_amount'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require 'footer.php'; ?>
