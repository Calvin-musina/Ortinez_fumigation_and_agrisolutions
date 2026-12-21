<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$stmt = $pdo->query("SELECT name, description FROM services WHERE category = 'home' AND is_active = 1");
$services = $stmt->fetchAll();

include 'includes/header.php';
?>

<section class="page-banner">
    <h1>Our Services</h1>
    <p>Protect your home, protect your health</p>
</section>

<section class="section">
    <div class="cards">
        <?php foreach ($services as $service): ?>
            <div class="card">
                <h3><?php echo e($service['name']); ?></h3>
                <p><?php echo e($service['description']); ?></p>
                <a href="booking.php" class="btn">Book</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>