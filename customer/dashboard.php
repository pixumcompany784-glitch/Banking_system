<?php
require '../includes/session.php';
require_customer();
require '../config/db.php';

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$_SESSION['customer_id']]);
$customer = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard - Banking System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <a class="brand" href="dashboard.php">Banking System</a>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container dashboard">
        <div class="page-header">
            <h2>Welcome, <?= htmlspecialchars($customer['full_name']) ?></h2>
            <p>Here's an overview of your account.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">₦<?= number_format($customer['balance'], 2) ?></div>
                <div class="stat-label">Current Balance</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= htmlspecialchars($customer['account_number']) ?></div>
                <div class="stat-label">Account Number</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= date('M Y', strtotime($customer['created_at'])) ?></div>
                <div class="stat-label">Member Since</div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="deposit.php" class="btn">Deposit</a>
            <a href="withdraw.php" class="btn">Withdraw</a>
            <a href="transfer.php" class="btn">Transfer</a>
            <a href="history.php" class="btn">Transaction History</a>
        </div>
    </div>

    <div class="site-footer">&copy; <?= date('Y') ?> Banking System</div>
</body>
</html>
