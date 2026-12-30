<?php
require_once __DIR__ . '/includes/init.php';

$error   = '';
$success = '';

// Hide or show a service
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $error = 'Your session expired. Please try again.';
    } elseif ($id > 0) {
        $stmt = $pdo->prepare("UPDATE services SET is_active = 1 - is_active WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: services.php?updated=1');
        exit;
    }
}
if (isset($_GET['saved']))   $success = 'Service saved.';
if (isset($_GET['updated'])) $success = 'Service updated.';

$services = $pdo->query(
    "SELECT id, name, category, description, is_active FROM services ORDER BY category, name"
)->fetchAll();

$pageTitle = 'Services';
include 'includes/header.php';
?>

<h1>Services</h1>

<?php if ($error):   ?><div class="msg-error"><?php echo e($error); ?></div><?php endif; ?>
<?php if ($success): ?><div class="msg-success"><?php echo e($success); ?></div><?php endif; ?>

<p><a class="btn-small" href="service_form.php">+ Add service</a></p>

<div class="table-wrap">
    <table>
        <tr><th>Name</th><th>Category</th><th>Status</th><th>Actions</th></tr>
        <?php foreach ($services as $s): ?>
            <tr>
                <td>
                    <?php echo e($s['name']); ?><br>
                    <small><?php echo e($s['description']); ?></small>
                </td>
                <td><?php echo $s['category'] === 'home' ? 'Home service' : 'Agrisolutions'; ?></td>
                <td><?php echo status_badge($s['is_active'] ? 'active' : 'hidden'); ?></td>
                <td>
                    <div class="inline-form">
                        <a class="btn-small" href="service_form.php?id=<?php echo (int)$s['id']; ?>">Edit</a>
                        <form method="post" class="inline-form">
                            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                            <input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                            <button type="submit" class="btn-small btn-secondary">
                                <?php echo $s['is_active'] ? 'Hide' : 'Show'; ?>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>