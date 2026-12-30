<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$stmt = $pdo->query("SELECT name, description FROM services WHERE category = 'agri' AND is_active = 1 ORDER BY name");
$services = $stmt->fetchAll();

include 'includes/header.php';
?>

<section class="page-banner">
    <h1>Agrisolutions</h1>
    <p>Practical solutions for farmers</p>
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

        <div class="card">
            <h3>Herbicides</h3>
            <p>We sell herbicides. Contact us for available products and prices.</p>
            <a href="contact.php" class="btn">Enquire</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>