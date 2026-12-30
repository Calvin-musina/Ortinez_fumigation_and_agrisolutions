<?php
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF']);
?>
<nav class="admin-sidebar">
    <a href="dashboard.php" class="<?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
    <a href="bookings.php"  class="<?php echo $currentPage === 'bookings.php'  ? 'active' : ''; ?>">Bookings</a>
    <a href="services.php"  class="<?php echo in_array($currentPage, ['services.php', 'service_form.php']) ? 'active' : ''; ?>">Services</a>
    <a href="../index.php" target="_blank">View Website</a>
</nav>