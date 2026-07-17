<?php
require '../includes/session.php';
require_customer();
require '../config/db.php';

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$_SESSION['customer_id']]);
$customer = $stmt->fetch();

$stmt = $pdo->prepare(
    "SELECT * FROM transactions WHERE account_number = ? ORDER BY created_at DESC"
);
$stmt->execute([$customer['account_number']]);
$transactions = $stmt->fetchAll();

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
    <title>Transaction History - Banking System</title>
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

    <div class="container wide">
        <h2>Transaction History</h2>
        <p>Account Number: <?= htmlspecialchars($customer['account_number']) ?></p>

        <table>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Related Account</th>
                <th>Balance After</th>
            </tr>
            <?php if (count($transactions) === 0): ?>
                <tr><td colspan="5">No transactions yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($transactions as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['created_at']) ?></td>
                    <td><?= htmlspecialchars(type_label($t['type'])) ?></td>
                    <td style="color: <?= is_credit($t['type']) ? '#86efac' : '#fca5a5' ?>;">
                        <?= is_credit($t['type']) ? '+' : '-' ?>₦<?= number_format($t['amount'], 2) ?>
                    </td>
                    <td><?= $t['related_account'] ? htmlspecialchars($t['related_account']) : '—' ?></td>
                    <td>₦<?= number_format($t['balance_after'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a href="dashboard.php" class="footer-link">Back to Dashboard</a>
    </div>

    <div class="site-footer">&copy; <?= date('Y') ?> Banking System</div>
</body>
</html>
