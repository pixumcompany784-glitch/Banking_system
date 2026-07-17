<?php
require '../includes/session.php';
require_customer();
require '../config/db.php';

$error = '';
$success = '';

// Always fetch fresh balance — never trust session for money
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
    $recipient_account = trim($_POST['recipient_account'] ?? '');
    $amount = $_POST['amount'] ?? '';

    if ($recipient_account === '' || !is_numeric($amount) || $amount <= 0) {
        $error = 'Please enter a valid recipient account number and amount.';
    } elseif ($recipient_account === $customer['account_number']) {
        $error = 'You cannot transfer money to your own account.';
    } elseif ($amount > $customer['balance']) {
        $error = 'Insufficient funds. Your current balance is ₦' . number_format($customer['balance'], 2) . '.';
    } else {
        // Look up the recipient
        $stmt = $pdo->prepare("SELECT * FROM customers WHERE account_number = ?");
        $stmt->execute([$recipient_account]);
        $recipient = $stmt->fetch();

        if (!$recipient) {
            $error = 'No customer found with that account number.';
        } else {
            $pdo->beginTransaction();
            try {
                $sender_new_balance = $customer['balance'] - $amount;
                $recipient_new_balance = $recipient['balance'] + $amount;

                // Debit sender
                $update = $pdo->prepare("UPDATE customers SET balance = ? WHERE id = ?");
                $update->execute([$sender_new_balance, $customer['id']]);

                // Credit recipient
                $update->execute([$recipient_new_balance, $recipient['id']]);

                // Log the outgoing leg (on sender's account)
                $out_id = generate_transaction_id($pdo);
                $log_out = $pdo->prepare(
                    "INSERT INTO transactions (transaction_id, account_number, type, amount, related_account, balance_after)
                     VALUES (?, ?, 'transfer_out', ?, ?, ?)"
                );
                $log_out->execute([$out_id, $customer['account_number'], $amount, $recipient['account_number'], $sender_new_balance]);

                // Log the incoming leg (on recipient's account)
                $in_id = generate_transaction_id($pdo);
                $log_in = $pdo->prepare(
                    "INSERT INTO transactions (transaction_id, account_number, type, amount, related_account, balance_after)
                     VALUES (?, ?, 'transfer_in', ?, ?, ?)"
                );
                $log_in->execute([$in_id, $recipient['account_number'], $amount, $customer['account_number'], $recipient_new_balance]);

                $pdo->commit();

                $customer['balance'] = $sender_new_balance;
                $success = "Transfer successful. ₦" . number_format($amount, 2) . " sent to account $recipient_account. New balance: ₦" . number_format($sender_new_balance, 2);
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = 'Something went wrong processing your transfer. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transfer - Banking System</title>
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
            <h2>Transfer Funds</h2>
            <p>Current Balance: ₦<?= number_format($customer['balance'], 2) ?></p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <label>Recipient Account Number</label>
                <input type="text" name="recipient_account" required>

                <label>Amount to Transfer (₦)</label>
                <input type="number" step="0.01" min="0.01" name="amount" required>

                <button type="submit">Transfer</button>
            </form>

            <a href="dashboard.php" class="footer-link">Back to Dashboard</a>
        </div>
    </div>

    <div class="site-footer">&copy; <?= date('Y') ?> Banking System</div>
</body>
</html>
