<?php
require '../includes/session.php';
require_customer();
require '../config/db.php';

$error = '';
$success = '';

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$_SESSION['customer_id']]);
$customer = $stmt->fetch();

function generate_transaction_id($pdo) {
    do {
        $transaction_id = 'TXN' . strtoupper(bin2hex(random_bytes(6)));
        $check = $pdo->prepare("SELECT id FROM transactions WHERE transaction_id = ?");
        $check->execute([$transaction_id]);
    } while ($check->fetch());
    return $transaction_id;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = $_POST['amount'] ?? '';

    if (!is_numeric($amount) || $amount <= 0) {
        $error = 'Please enter a valid amount greater than zero.';
    } elseif ($amount > 1000000) {
        $error = 'Single deposits are limited to ₦1,000,000. Please contact support for larger deposits.';
    } else {
   
        $pdo->beginTransaction();
        try {
            $new_balance = $customer['balance'] + $amount;

            $update = $pdo->prepare("UPDATE customers SET balance = ? WHERE id = ?");
            $update->execute([$new_balance, $customer['id']]);

            $transaction_id = generate_transaction_id($pdo);

            $log = $pdo->prepare(
                "INSERT INTO transactions (transaction_id, account_number, type, amount, related_account, balance_after)
                 VALUES (?, ?, 'deposit', ?, NULL, ?)"
            );
            $log->execute([$transaction_id, $customer['account_number'], $amount, $new_balance]);

            $pdo->commit();

            $customer['balance'] = $new_balance;
            $success = "Deposit successful. New balance: ₦" . number_format($new_balance, 2);
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Something went wrong processing your deposit. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Deposit - Banking System</title>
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

    <div class="container">
        <div class="card">
            <h2>Deposit Funds</h2>
            <p>Current Balance: ₦<?= number_format($customer['balance'], 2) ?></p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <label>Amount to Deposit (₦)</label>
                <input type="number" step="0.01" min="0.01" name="amount" required>

                <button type="submit">Deposit</button>
            </form>

            <a href="dashboard.php" class="footer-link">Back to Dashboard</a>
        </div>
    </div>

    <div class="site-footer">&copy; <?= date('Y') ?> Banking System</div>
</body>
</html>
