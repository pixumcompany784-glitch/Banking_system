<?php
require '../includes/session.php';
require_admin();
require '../config/db.php';

$transactions = $pdo->query(
    "SELECT t.*, c.full_name
     FROM transactions t
     LEFT JOIN customers c ON c.account_number = t.account_number
     ORDER BY t.created_at DESC"
)->fetchAll();

function type_label($type) {
    switch ($type) {
        case 'deposit': return 'Deposit';
        case 'withdraw': return 'Withdrawal';
        case 'transfer_out': return 'Transfer Sent';
        case 'transfer_in': return 'Transfer Received';
        default: return ucfirst($type);
    }
}

function is_credit($type) {
    return $type === 'deposit' || $type === 'transfer_in';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Transactions - Admin</title>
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
        <h2>All Transactions</h2>

        <table>
            <tr>
                <th>Date</th>
                <th>Account</th>
                <th>Customer</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Related Account</th>
                <th>Balance After</th>
            </tr>
            <?php if (count($transactions) === 0): ?>
                <tr><td colspan="7">No transactions yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($transactions as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['created_at']) ?></td>
                    <td><?= htmlspecialchars($t['account_number']) ?></td>
                    <td><?= htmlspecialchars($t['full_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars(type_label($t['type'])) ?></td>
                    <td style="color: <?= is_credit($t['type']) ? '#86efac' : '#fca5a5' ?>;">
                        <?= is_credit($t['type']) ? '+' : '-' ?>₦<?= number_format($t['amount'], 2) ?>
                    </td>
                    <td><?= $t['related_account'] ? htmlspecialchars($t['related_account']) : '—' ?></td>
                    <td>₦<?= number_format($t['balance_after'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="site-footer">&copy; <?= date('Y') ?> Banking System</div>
</body>
</html>
