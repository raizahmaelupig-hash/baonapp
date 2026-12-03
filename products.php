<?php
require 'db.php';
require_login();

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'save') {
            $id    = (int) ($_POST['id'] ?? 0);
            $name  = trim($_POST['name'] ?? '');
            $cat   = trim($_POST['category'] ?? '');
            $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
            $stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_INT);

            if (!$name || !$cat || $price === false || $price < 0 || $stock === false || $stock < 0) {
                throw new Exception('Enter valid product details.');
            }

            if ($id) {
           
                $s = $pdo->prepare('UPDATE products SET name = ?, category = ?, price = ?, stock = ? WHERE id = ?');
                $s->execute([$name, $cat, $price, $stock, $id]);
            } else {
               
                $s = $pdo->prepare('INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)');
                $s->execute([$name, $cat, $price, $stock]);
            }
        } elseif ($action === 'delete') {
            $s = $pdo->prepare('DELETE FROM products WHERE id = ?');
            $s->execute([(int) $_POST['id']]);
        }

        header('Location: products.php');
        exit;
    } catch (Exception $ex) {
        $error = $ex->getMessage();
    }
}


$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $s->execute([(int) $_GET['edit']]);
    $edit = $s->fetch();
}


$rows = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();

require 'header.php';
?>

<header class="page-head">
    <h1>Products</h1>
</header>

<?php if ($error): ?>
    <p class="alert error"><?= e($error) ?></p>
<?php endif; ?>


<section class="panel">
    <h2><?= $edit ? 'Edit product' : 'Add product' ?></h2>

    <form method="post" class="formgrid">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">

        <div class="field">
            <label for="name">Drink name</label>
            <input id="name" name="name" value="<?= e($edit['name'] ?? '') ?>" required>
        </div>

        <div class="field">
            <label for="category">Category</label>
            <input id="category" name="category" value="<?= e($edit['category'] ?? '') ?>" required>
        </div>

        <div class="field">
            <label for="price">Price (₱)</label>
            <input id="price" type="number" name="price" step=".01" min="0" value="<?= e($edit['price'] ?? '') ?>" required>
        </div>

        <div class="field">
            <label for="stock">Stock</label>
            <input id="stock" type="number" name="stock" min="0" value="<?= e($edit['stock'] ?? '') ?>" required>
        </div>

        <div class="form-actions">
            <button><?= $edit ? 'Save changes' : 'Add product' ?></button>
            <?php if ($edit): ?>
                <a class="btn btn-ghost" href="products.php">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</section>


<section class="panel">
    <h2>Product list</h2>

    <?php if (!$rows): ?>
        <p class="empty">No products yet.</p>
    <?php else: ?>
        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Drink</th>
                        <th>Category</th>
                        <th class="num">Price</th>
                        <th class="num">Stock</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= e($r['name']) ?></td>
                            <td><?= e($r['category']) ?></td>
                            <td class="num">₱<?= number_format($r['price'], 2) ?></td>
                            <td class="num">
                                <?= $r['stock'] > 0 ? $r['stock'] : '<span class="badge">Out</span>' ?>
                            </td>
                            <td class="actions">
                                <a class="btn btn-ghost btn-sm" href="?edit=<?= $r['id'] ?>">Edit</a>
                                <form method="post" class="inline" onsubmit="return confirm('Delete product?')">
                                    <input type="hidden" name="csrf" value="<?= csrf() ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                    <button class="danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require 'footer.php'; ?>
