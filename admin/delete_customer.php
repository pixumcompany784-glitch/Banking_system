<?php
require '../includes/session.php';
require_admin();
require '../config/db.php';

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$id) {
    die('No customer ID provided.');
}

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch();

if (!$customer) {
    die('Customer not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: view_customers.php');
        exit;
    } catch (PDOException $e) {
        $error = 'Cannot delete this customer: they have existing transaction records. Delete related transactions first, or keep the customer record for history purposes.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Customer - Admin</title>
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

    <div class="container">
        <div class="card">
            <h2>Delete Customer</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <p>Are you sure you want to delete this customer?</p>
            <ul>
                <li>Account Number: <?= htmlspecialchars($customer['account_number']) ?></li>
                <li>Name: <?= htmlspecialchars($customer['full_name']) ?></li>
                <li>Email: <?= htmlspecialchars($customer['email']) ?></li>
                <li>Balance: ₦<?= number_format($customer['balance'], 2) ?></li>
            </ul>

            <div class="alert alert-error">This action cannot be undone.</div>

            <form method="POST" action="">
                <input type="hidden" name="id" value="<?= htmlspecialchars($customer['id']) ?>">
                <button type="submit" name="confirm_delete" value="1" class="btn-danger">Yes, Delete This Customer</button>
            </form>

            <a href="view_customers.php" class="footer-link">Cancel and Go Back</a>
        </div>
    </div>
</body>
</html>
