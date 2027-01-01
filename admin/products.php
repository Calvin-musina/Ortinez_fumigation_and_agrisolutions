<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/upload.php';

$error   = '';
$success = '';

// Delete a product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $error = 'Your session expired. Please try again.';
    } elseif ($id > 0) {
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $image = $stmt->fetchColumn();

        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
        delete_product_image($image);

        header('Location: products.php?deleted=1');
        exit;
    }
}
if (isset($_GET['saved']))   $success = 'Product saved.';
if (isset($_GET['deleted'])) $success = 'Product deleted.';

$products = $pdo->query(
    "SELECT id, name, price, image, in_stock FROM products ORDER BY name"
)->fetchAll();

$pageTitle = 'Products';
include 'includes/header.php';
?>

<h1>Products</h1>

<?php if ($error):   ?><div class="msg-error"><?php echo e($error); ?></div><?php endif; ?>
<?php if ($success): ?><div class="msg-success"><?php echo e($success); ?></div><?php endif; ?>

<p><a class="btn-small" href="product_form.php">+ Add product</a></p>

<?php if (empty($products)): ?>
    <p>No products yet. Add your first herbicide.</p>
<?php else: ?>
<div class="table-wrap">
    <table>
        <tr><th>Photo</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td>
                    <?php if ($p['image']): ?>
                        <img class="thumb" src="../uploads/products/<?php echo e($p['image']); ?>" alt="">
                    <?php else: ?>
                        <small>No photo</small>
                    <?php endif; ?>
                </td>
                <td><?php echo e($p['name']); ?></td>
                <td><?php echo e(format_price($p['price'])); ?></td>
                <td>
                    <?php if ($p['in_stock']): ?>
                        <span class="badge badge-active">In stock</span>
                    <?php else: ?>
                        <span class="badge badge-cancelled">Out of stock</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="inline-form">
                        <a class="btn-small" href="product_form.php?id=<?php echo (int)$p['id']; ?>">Edit</a>
                        <form method="post" class="inline-form" onsubmit="return confirm('Delete this product permanently?');">
                            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                            <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                            <button type="submit" class="btn-small btn-secondary">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>