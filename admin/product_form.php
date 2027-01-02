<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/upload.php';

$id      = (int) ($_GET['id'] ?? 0);
$errors  = [];
$product = ['name' => '', 'description' => '', 'price' => '', 'image' => null, 'in_stock' => 1];

// Editing? Load the existing product
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT name, description, price, image, in_stock FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        header('Location: products.php');
        exit;
    }
    $product = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldImage               = $product['image'];
    $product['name']        = trim($_POST['name'] ?? '');
    $product['description'] = trim($_POST['description'] ?? '');
    $product['price']       = trim($_POST['price'] ?? '');
    $product['in_stock']    = isset($_POST['in_stock']) ? 1 : 0;

    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $errors[] = 'Your session expired. Please try again.';
    }
    if ($product['name'] === '' || strlen($product['name']) > 150) {
        $errors[] = 'Enter a product name (up to 150 characters).';
    }

    // Price is optional: empty means "contact us for price"
    $price = null;
    if ($product['price'] !== '') {
        if (is_numeric($product['price']) && $product['price'] >= 0 && $product['price'] <= 10000000) {
            $price = (float) $product['price'];
        } else {
            $errors[] = 'Price must be a number, e.g. 1500. Leave it empty if there is no fixed price.';
        }
    }

    // Only handle the image once everything else is valid
    $newImage = null;
    if (empty($errors)) {
        [$newImage, $imageError] = save_product_image($_FILES['image'] ?? []);
        if ($imageError !== '') {
            $errors[] = $imageError;
        }
    }

    if (empty($errors)) {
        $imageToSave = $newImage ?? $oldImage;   // keep the old photo unless a new one was uploaded

        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, image = ?, in_stock = ? WHERE id = ?");
            $stmt->execute([$product['name'], $product['description'], $price, $imageToSave, $product['in_stock'], $id]);
            if ($newImage !== null) {
                delete_product_image($oldImage);   // remove the replaced photo
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, in_stock) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$product['name'], $product['description'], $price, $imageToSave, $product['in_stock']]);
        }
        header('Location: products.php?saved=1');
        exit;
    }
}

$pageTitle = $id > 0 ? 'Edit product' : 'Add product';
include 'includes/header.php';
?>

<h1><?php echo e($pageTitle); ?></h1>

<?php foreach ($errors as $err): ?>
    <div class="msg-error"><?php echo e($err); ?></div>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">

    <label>Product name</label>
    <input type="text" name="name" value="<?php echo e($product['name']); ?>" required>

    <label>Description</label>
    <textarea name="description" rows="4"><?php echo e($product['description']); ?></textarea>

    <label>Price in KES (leave empty for "Contact us for price")</label>
    <input type="text" name="price" inputmode="decimal" value="<?php echo e($product['price']); ?>">

    <label>Photo (JPG, PNG or WEBP, max 2 MB)</label>
    <?php if ($product['image']): ?>
        <img class="thumb" src="../uploads/products/<?php echo e($product['image']); ?>" alt="">
        <small>Choose a new file only if you want to replace this photo.</small>
    <?php endif; ?>
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">

    <label class="check">
        <input type="checkbox" name="in_stock" <?php echo $product['in_stock'] ? 'checked' : ''; ?>>
        In stock
    </label>

    <button type="submit" class="btn-small">Save product</button>
    <a href="products.php" class="cancel-link">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>