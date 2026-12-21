<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors  = [];
$success = false;
$waLink  = '';

// Load the services for the dropdown
$services = $pdo->query("SELECT id, name, category FROM services WHERE is_active = 1 ORDER BY category, name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name'] ?? '');
    $phone      = normalize_phone($_POST['phone'] ?? '');
    $serviceId  = (int) ($_POST['service_id'] ?? 0);
    $clientType = $_POST['client_type'] ?? 'Home';
    $date       = $_POST['date'] ?? '';
    $location   = trim($_POST['location'] ?? '');
    $details    = trim($_POST['details'] ?? '');

    if ($name === '')                  $errors[] = 'Please enter your name.';
    if (!is_valid_phone($phone))       $errors[] = 'Please enter a valid Kenyan phone number, e.g. 0712345678.';
    if ($serviceId === 0)              $errors[] = 'Please choose a service.';
    if ($date === '' || $date < date('Y-m-d')) $errors[] = 'Please choose a date that is today or later.';
    if ($location === '')              $errors[] = 'Please enter your location.';

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO bookings (full_name, phone, service_id, client_type, booking_date, location, details)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name, $phone, $serviceId, $clientType, $date, $location, $details]);
        $success = true;

        // Build a WhatsApp message so the client can also notify you instantly
        $serviceName = '';
        foreach ($services as $s) {
            if ($s['id'] == $serviceId) $serviceName = $s['name'];
        }
        $msg = "New booking request\nName: $name\nPhone: $phone\nService: $serviceName\n"
             . "Date: $date\nLocation: $location\nDetails: $details";
        $waLink = 'https://wa.me/' . SITE_PHONE . '?text=' . rawurlencode($msg);
    }
}

include 'includes/header.php';
?>

<section class="page-banner">
    <h1>Book an Appointment</h1>
    <p>Fill in the form and we will confirm with you</p>
</section>

<section class="section">

<?php if ($success): ?>
    <div class="alert alert-success">
        <h3>Thank you, <?php echo e($name); ?>!</h3>
        <p>Your booking has been received. We will contact you to confirm.</p>
        <a class="btn" target="_blank" href="<?php echo $waLink; ?>">Also send us a WhatsApp message</a>
    </div>
<?php else: ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form">
        <label>Full name</label>
        <input type="text" name="name" value="<?php echo e($_POST['name'] ?? ''); ?>" required>

        <label>Phone number</label>
        <input type="tel" name="phone" placeholder="0712345678" value="<?php echo e($_POST['phone'] ?? ''); ?>" required>

        <label>Service needed</label>
        <select name="service_id" required>
            <option value="">-- Choose a service --</option>
            <?php foreach ($services as $s): ?>
                <option value="<?php echo $s['id']; ?>" <?php echo (($_POST['service_id'] ?? '') == $s['id']) ? 'selected' : ''; ?>>
                    <?php echo e($s['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Client type</label>
        <select name="client_type">
            <option>Home</option>
            <option>Farmer</option>
            <option>Company</option>
            <option>School</option>
            <option>Government Agency</option>
        </select>

        <label>Preferred date</label>
        <input type="date" name="date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo e($_POST['date'] ?? ''); ?>" required>

        <label>Location / address</label>
        <input type="text" name="location" value="<?php echo e($_POST['location'] ?? ''); ?>" required>

        <label>Extra details (optional)</label>
        <textarea name="details" rows="3"><?php echo e($_POST['details'] ?? ''); ?></textarea>

        <button type="submit" class="btn">Book Now</button>
    </form>

<?php endif; ?>

</section>

<?php include 'includes/footer.php'; ?>