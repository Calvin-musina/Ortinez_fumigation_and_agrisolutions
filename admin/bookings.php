<?php
require_once __DIR__ . '/includes/init.php';

$allowed = ['pending', 'confirmed', 'completed', 'cancelled'];
$error   = '';
$success = '';

// Handle a status change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $error = 'Your session expired. Please try again.';
    } elseif ($id > 0 && in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        header('Location: bookings.php?updated=1');   // reload so a refresh doesn't resubmit
        exit;
    }
}
if (isset($_GET['updated'])) {
    $success = 'Booking updated.';
}

// Optional filter: bookings.php?status=pending
$filter = $_GET['status'] ?? '';
$sql = "SELECT b.id, b.full_name, b.phone, b.client_type, b.booking_date, b.location,
               b.details, b.status, s.name AS service
        FROM bookings b
        JOIN services s ON s.id = b.service_id";

if (in_array($filter, $allowed, true)) {
    $stmt = $pdo->prepare($sql . " WHERE b.status = ? ORDER BY b.booking_date DESC, b.id DESC");
    $stmt->execute([$filter]);
} else {
    $filter = '';
    $stmt = $pdo->query($sql . " ORDER BY b.booking_date DESC, b.id DESC");
}
$bookings = $stmt->fetchAll();

$pageTitle = 'Bookings';
include 'includes/header.php';
?>

<h1>Bookings</h1>

<?php if ($error):   ?><div class="msg-error"><?php echo e($error); ?></div><?php endif; ?>
<?php if ($success): ?><div class="msg-success"><?php echo e($success); ?></div><?php endif; ?>

<div class="filters">
    <a href="bookings.php" class="<?php echo $filter === '' ? 'active' : ''; ?>">All</a>
    <?php foreach ($allowed as $s): ?>
        <a href="bookings.php?status=<?php echo $s; ?>" class="<?php echo $filter === $s ? 'active' : ''; ?>">
            <?php echo ucfirst($s); ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if (empty($bookings)): ?>
    <p>No bookings found.</p>
<?php else: ?>
<div class="table-wrap">
    <table>
        <tr>
            <th>Date</th><th>Client</th><th>Service</th><th>Location</th><th>Status</th><th>Update</th>
        </tr>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?php echo e($b['booking_date']); ?></td>
                <td>
                    <?php echo e($b['full_name']); ?> <small>(<?php echo e($b['client_type']); ?>)</small><br>
                    <a href="https://wa.me/<?php echo e($b['phone']); ?>" target="_blank"><?php echo e($b['phone']); ?></a>
                </td>
                <td>
                    <?php echo e($b['service']); ?>
                    <?php if ($b['details']): ?><br><small><?php echo e($b['details']); ?></small><?php endif; ?>
                </td>
                <td><?php echo e($b['location']); ?></td>
                <td><?php echo status_badge($b['status']); ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="id" value="<?php echo (int)$b['id']; ?>">
                        <select name="status">
                            <?php foreach ($allowed as $s): ?>
                                <option value="<?php echo $s; ?>" <?php echo $b['status'] === $s ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($s); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-small">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>