<?php
require '../includes/session.php';
require_admin();
require '../config/db.php';

$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total_customers,
        COALESCE(SUM(balance), 0) AS total_balance,
        COALESCE(MAX(balance), 0) AS highest_balance,
        SUM(CASE WHEN created_at >= NOW() - INTERVAL 7 DAY THEN 1 ELSE 0 END) AS new_this_week
     FROM customers"
)->fetch();

$transaction_count = $pdo->query("SELECT COUNT(*) AS total FROM transactions")->fetch()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Banking System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php" class="brand">Banking System · Admin</a>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="view_customers.php">Customers</a>
            <a href="view_transactions.php">Transactions</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container dashboard">
        <div class="page-header">
            <h2>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></h2>
            <p>Here's an overview of all customer accounts.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= (int)$stats['total_customers'] ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">₦<?= number_format($stats['total_balance'], 2) ?></div>
                <div class="stat-label">Total Balance Held</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">₦<?= number_format($stats['highest_balance'], 2) ?></div>
                <div class="stat-label">Highest Balance</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)$stats['new_this_week'] ?></div>
                <div class="stat-label">New This Week</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)$transaction_count ?></div>
                <div class="stat-label">Total Transactions</div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="create_customer.php" class="btn">Create Customer Account</a>
            <a href="view_customers.php" class="btn">View All Customers</a>
            <a href="view_transactions.php" class="btn">View All Transactions</a>
        </div>
    </div>

    <div class="site-footer">&copy; <?= date('Y') ?> Banking System</div>
</body>
</html>
