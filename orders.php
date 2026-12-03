<?php
require 'db.php';
require_login();

$error   = '';
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    try {
        $customer   = trim($_POST['customer'] ?? '');
        $paid       = filter_var($_POST['paid'] ?? null, FILTER_VALIDATE_FLOAT);
        $quantities = $_POST['qty'] ?? [];

        if (!$customer || $paid === false || $paid < 0 || !is_array($quantities)) {
            throw new Exception('Enter a customer and valid payment.');
        }

        $pdo->beginTransaction();

   
        $items = [];
        $total = 0;

        foreach ($quantities as $id => $qty) {
            $id  = (int) $id;
            $qty = filter_var($qty, FILTER_VALIDATE_INT);

            if ($qty === false || $qty < 0) {
                throw new Exception('Invalid quantity.');
            }
            if ($qty === 0) {
                continue;
            }

           
            $s = $pdo->prepare('SELECT * FROM products WHERE id = ? FOR UPDATE');
            $s->execute([$id]);
            $p = $s->fetch();

            if (!$p || $qty > $p['stock']) {
                throw new Exception('Not enough stock for a selected product.');
            }

            $subtotal = round($qty * (float) $p['price'], 2);
            $total   += $subtotal;
            $items[]  = [$p, $qty, $subtotal];
        }

        if (!$items) {
            throw new Exception('Choose at least one drink.');
        }

        $total = round($total, 2);
        if ($paid < $total) {
            throw new Exception('Payment is less than total.');
        }
        $change = round($paid - $total, 2);

       
        $s = $pdo->prepare('INSERT INTO orders (customer_name, total, amount_paid, change_amount) VALUES (?, ?, ?, ?)');
        $s->execute([$customer, $total, $paid, $change]);
        $orderId = $pdo->lastInsertId();

       
        $item  = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)');
        $stock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');

        foreach ($items as [$p, $qty, $sub]) {
            $item->execute([$orderId, $p['id'], $p['name'], $qty, $p['price'], $sub]);
            $stock->execute([$qty, $p['id']]);
        }

        $pdo->commit();

        $success = "Order #$orderId saved. Total: ₱" . number_format($total, 2)
                 . " | Change: ₱" . number_format($change, 2);
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $ex->getMessage();
    }
}


$products = $pdo->query('SELECT * FROM products ORDER BY name')->fetchAll();

require 'header.php';
?>

<header class="page-head">
    <h1>New Order</h1>
</header>

<?php if ($error): ?>
    <p class="alert error"><?= e($error) ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p class="alert success"><?= e($success) ?></p>
<?php endif; ?>

<section class="panel">
    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">

        <div class="field">
            <label for="customer">Customer name</label>
            <input id="customer" name="customer" required>
        </div>

      
        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Drink</th>
                        <th class="num">Price</th>
                        <th class="num">Available</th>
                        <th class="num">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= e($p['name']) ?></td>
                            <td class="num">₱<?= number_format($p['price'], 2) ?></td>
                            <td class="num">
                                <?= $p['stock'] > 0 ? $p['stock'] : '<span class="badge">Out</span>' ?>
                            </td>
                            <td class="num">
                                <input
                                    class="qty"
                                    type="number"
                                    name="qty[<?= $p['id'] ?>]"
                                    min="0"
                                    max="<?= $p['stock'] ?>"
                                    value="0"
                                    data-price="<?= $p['price'] ?>"<?= $p['stock'] > 0 ? '' : ' disabled' ?>>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

       
        <div class="summary">
            <div class="total">
                <small>Estimated total</small>
                ₱<span id="total">0.00</span>
            </div>
            <div class="form-actions">
                <div class="field">
                    <label for="paid">Amount paid (₱)</label>
                    <input id="paid" name="paid" type="number" min="0" step=".01" required>
                </div>
                <button>Complete sale</button>
            </div>
        </div>
    </form>
</section>

<script>
    
    function updateTotal() {
        let t = 0;
        document.querySelectorAll('.qty').forEach(i => {
            t += Number(i.value) * Number(i.dataset.price);
        });
        document.getElementById('total').textContent = t.toFixed(2);
    }

    document.querySelectorAll('.qty').forEach(i => i.addEventListener('input', updateTotal));
</script>

<?php require 'footer.php'; ?>
