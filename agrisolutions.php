<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$services = $pdo->query(
    "SELECT name, description FROM services WHERE category = 'agri' AND is_active = 1 ORDER BY name"
)->fetchAll();

$products = $pdo->query(
    "SELECT name, description, price, image, in_stock FROM products ORDER BY in_stock DESC, name"
)->fetchAll();

include 'includes/header.php';
?>

<section class="page-banner">
    <h1>Agrisolutions</h1>
    <p>Practical solutions for farmers</p>
</section>

<section class="section">
    <h2>Our Farm Services</h2>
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

<section class="section alt">
    <h2>Herbicides &amp; Products</h2>
<section class="section alt" id="products">
    <h2>Herbicides &amp; Products</h2>    

    <?php if (empty($products)): ?>
        <p>Contact us for available herbicides and prices.</p>
        <a href="contact.php" class="btn">Enquire</a>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($products as $p):
                $msg = 'Hello Ortinez, I would like to enquire about: ' . $p['name'];
            ?>
                <div class="card">
                    <?php if ($p['image']): ?>
                        <img class="product-img" src="uploads/products/<?php echo e($p['image']); ?>" alt="<?php echo e($p['name']); ?>">
                    <?php endif; ?>
                    <h3><?php echo e($p['name']); ?></h3>
                    <p><?php echo e($p['description']); ?></p>
                    <p class="price"><?php echo e(format_price($p['price'])); ?></p>
                    <?php if ($p['in_stock']): ?>
                        <a class="btn" target="_blank"
                           href="https://wa.me/<?php echo SITE_PHONE; ?>?text=<?php echo rawurlencode($msg); ?>">Enquire on WhatsApp</a>
                    <?php else: ?>
                        <p class="stock-out">Out of stock</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>