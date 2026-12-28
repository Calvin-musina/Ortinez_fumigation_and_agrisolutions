<?php
require_once __DIR__ . '/init.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? 'Admin'); ?> - Ortinez Admin</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admin-topbar">
        <strong>Ortinez Admin</strong>
        <span>Hello, <?php echo e($_SESSION['admin_username']); ?> | <a href="logout.php">Log out</a></span>
    </div>
    <div class="admin-layout">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main class="admin-main">