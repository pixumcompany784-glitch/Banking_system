<?php
require '../includes/session.php';
require_admin();
require '../config/db.php';

$customers = $pdo->query("SELECT * FROM customers ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Customers - Admin</title>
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

    <div class="container wide">
        <h2>All Customers</h2>

        <div class="actions">
            <a href="create_customer.php">+ Create Customer</a>
        </div>

        <table>
            <tr>
                <th>Account Number</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Balance</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            <?php if (count($customers) === 0): ?>
                <tr><td colspan="6">No customers yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($customers as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['account_number']) ?></td>
                    <td><?= htmlspecialchars($c['full_name']) ?></td>
                    <td><?= htmlspecialchars($c['email']) ?></td>
                    <td>₦<?= number_format($c['balance'], 2) ?></td>
                    <td><?= htmlspecialchars($c['created_at']) ?></td>
                    <td>
                        <a href="edit_customer.php?id=<?= $c['id'] ?>">Edit</a> |
                        <a href="delete_customer.php?id=<?= $c['id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
