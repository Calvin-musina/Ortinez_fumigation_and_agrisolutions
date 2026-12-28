<?php
require_once __DIR__ . '/includes/init.php';

// Count bookings by status
$counts = $pdo->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status = 'pending'), 0)   AS pending,
            COALESCE(SUM(status = 'confirmed'), 0) AS confirmed,
            COALESCE(SUM(status = 'completed'), 0) AS completed
     FROM bookings"
)->fetch();

$clientCount = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();

// The 5 newest bookings
$recent = $pdo->query(
    "SELECT b.id, b.full_name, b.phone, b.booking_date, b.status, s.name AS service
     FROM bookings b
     JOIN services s ON s.id = b.service_id
     ORDER BY b.created_at DESC
     LIMIT 5"
)->fetchAll();

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<h1>Dashboard</h1>

<div class="stat-cards">
    <div class="stat-card"><span class="stat-number"><?php echo (int)$counts['total']; ?></span> Total bookings</div>
    <div class="stat-card stat-pending"><span class="stat-number"><?php echo (int)$counts['pending']; ?></span> Pending</div>
    <div class="stat-card"><span class="stat-number"><?php echo (int)$counts['confirmed']; ?></span> Confirmed</div>
    <div class="stat-card"><span class="stat-number"><?php echo (int)$counts['completed']; ?></span> Completed</div>
    <div class="stat-card"><span class="stat-number"><?php echo (int)$clientCount; ?></span> Registered clients</div>
</div>

<h2>Recent bookings</h2>

<?php if (empty($recent)): ?>
    <p>No bookings yet.</p>
<?php else: ?>
<div class="table-wrap">
    <table>
        <tr><th>Client</th><th>Service</th><th>Date</th><th>Status</th></tr>
        <?php foreach ($recent as $b): ?>
            <tr>
                <td><?php echo e($b['full_name']); ?><br><small><?php echo e($b['phone']); ?></small></td>
                <td><?php echo e($b['service']); ?></td>
                <td><?php echo e($b['booking_date']); ?></td>
                <td><?php echo status_badge($b['status']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<p><a class="btn-small" href="bookings.php">See all bookings</a></p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>