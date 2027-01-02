<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$homeServices = $pdo->query(
    "SELECT name, description FROM services WHERE category = 'home' AND is_active = 1 ORDER BY name"
)->fetchAll();

$agriServices = $pdo->query(
    "SELECT name, description FROM services WHERE category = 'agri' AND is_active = 1 ORDER BY name"
)->fetchAll();

include 'includes/header.php';
?>

<main>
    <section class="hero">
        <h1><?php echo SITE_NAME; ?></h1>
        <p class="slogan"><?php echo SITE_SLOGAN; ?></p>
        <p>Professional pest control, cleaning and lawn care for your home, plus farm solutions for farmers.</p>
        <a href="booking.php" class="btn">Book an Appointment</a>
        <a href="services.php" class="btn btn-light">Our Services</a>
    </section>

    <section class="section">
        <h2>Home Services</h2>
        <div class="cards">
            <?php foreach ($homeServices as $s): ?>
                <div class="card">
                    <h3><?php echo e($s['name']); ?></h3>
                    <p><?php echo e(mb_strimwidth($s['description'], 0, 90, '...')); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="services.php" class="btn">All Home Services</a>
    </section>

    <section class="section alt">
        <h2>Agrisolutions for Farmers</h2>
        <div class="cards">
            <?php foreach ($agriServices as $s): ?>
                <div class="card">
                    <h3><?php echo e($s['name']); ?></h3>
                    <p><?php echo e(mb_strimwidth($s['description'], 0, 90, '...')); ?></p>
                </div>
            <?php endforeach; ?>

            <div class="card">
    <h3>Herbicides</h3>
    <p>Quality herbicides on sale for your farm.</p>
    <a href="agrisolutions.php#products" class="btn">View Products</a>
</div>
        </div>
        <a href="agrisolutions.php" class="btn">Learn More</a>
    </section>

    <section class="section">
        <h2>Who We Serve</h2>
        <p>Homes &bull; Farmers &bull; Companies &bull; Schools &bull; Government Agencies</p>
    </section>
</main>

<?php include 'includes/footer.php'; ?>