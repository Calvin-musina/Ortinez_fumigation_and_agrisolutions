<?php
require_once __DIR__ . '/includes/init.php';

$id      = (int) ($_GET['id'] ?? 0);
$errors  = [];
$service = ['name' => '', 'category' => 'home', 'description' => '', 'is_active' => 1];

// Editing? Load the existing service
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT name, category, description, is_active FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        header('Location: services.php');
        exit;
    }
    $service = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service['name']        = trim($_POST['name'] ?? '');
    $service['category']    = $_POST['category'] ?? '';
    $service['description'] = trim($_POST['description'] ?? '');
    $service['is_active']   = isset($_POST['is_active']) ? 1 : 0;

    if (!csrf_valid($_POST['csrf'] ?? ''))                     $errors[] = 'Your session expired. Please try again.';
    if ($service['name'] === '' || strlen($service['name']) > 100) $errors[] = 'Enter a service name (up to 100 characters).';
    if (!in_array($service['category'], ['home', 'agri'], true))   $errors[] = 'Choose a category.';

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE services SET name = ?, category = ?, description = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$service['name'], $service['category'], $service['description'], $service['is_active'], $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO services (name, category, description, is_active) VALUES (?, ?, ?, ?)");
            $stmt->execute([$service['name'], $service['category'], $service['description'], $service['is_active']]);
        }
        header('Location: services.php?saved=1');
        exit;
    }
}

$pageTitle = $id > 0 ? 'Edit service' : 'Add service';
include 'includes/header.php';
?>

<h1><?php echo e($pageTitle); ?></h1>

<?php foreach ($errors as $err): ?>
    <div class="msg-error"><?php echo e($err); ?></div>
<?php endforeach; ?>

<form method="post" class="admin-form">
    <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">

    <label>Service name</label>
    <input type="text" name="name" value="<?php echo e($service['name']); ?>" required>

    <label>Category</label>
    <select name="category">
        <option value="home" <?php echo $service['category'] === 'home' ? 'selected' : ''; ?>>Home service</option>
        <option value="agri" <?php echo $service['category'] === 'agri' ? 'selected' : ''; ?>>Agrisolutions</option>
    </select>

    <label>Description</label>
    <textarea name="description" rows="4"><?php echo e($service['description']); ?></textarea>

    <label class="check">
        <input type="checkbox" name="is_active" <?php echo $service['is_active'] ? 'checked' : ''; ?>>
        Show this service on the website
    </label>

    <button type="submit" class="btn-small">Save service</button>
    <a href="services.php" class="cancel-link">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>