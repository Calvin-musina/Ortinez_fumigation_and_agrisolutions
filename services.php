<?php include 'includes/header.php'; ?>

<?php
// A list of our services. Later this will come from the database.
$services = [
    ['House Pest Control', 'Cockroaches, mice, rats, bedbugs, spiders, termites and other household pests.'],
    ['Seats Cleaning',     'Sofa and seat deep cleaning for homes, offices and vehicles.'],
    ['Carpet Cleaning',    'Thorough carpet cleaning that removes stains, dust and germs.'],
    ['Lawn Maintenance',   'Mowing, trimming and general compound upkeep.'],
];
?>

<section class="page-banner">
    <h1>Our Services</h1>
    <p>Protect your home, protect your health</p>
</section>

<section class="section">
    <div class="cards">
        <?php foreach ($services as $service): ?>
            <div class="card">
                <h3><?php echo $service[0]; ?></h3>
                <p><?php echo $service[1]; ?></p>
                <a href="booking.php" class="btn">Book</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>