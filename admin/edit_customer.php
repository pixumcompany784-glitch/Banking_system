<?php
require '../includes/session.php';
require_admin();
require '../config/db.php';

$error = '';
$success = '';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $new_password = $_POST['new_password'] ?? '';

    if ($full_name === '' || $email === '') {
        $error = 'Full name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {

        $check = $pdo->prepare("SELECT id FROM customers WHERE email = ? AND id != ?");
        $check->execute([$email, $id]);

        if ($check->fetch()) {
            $error = 'That email is already used by another customer.';
        } else {
            if ($new_password !== '') {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare(
                    "UPDATE customers SET full_name = ?, email = ?, password = ? WHERE id = ?"
                );
                $stmt->execute([$full_name, $email, $hashed, $id]);
            } else {
                $stmt = $pdo->prepare(
                    "UPDATE customers SET full_name = ?, email = ? WHERE id = ?"
                );
                $stmt->execute([$full_name, $email, $id]);
            }

            $success = 'Customer updated successfully.';

            $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
            $stmt->execute([$id]);
            $customer = $stmt->fetch();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer - Admin</title>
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
            <h2>Edit Customer</h2>
            <p>Account Number: <strong><?= htmlspecialchars($customer['account_number']) ?></strong> (cannot be changed)</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="id" value="<?= htmlspecialchars($customer['id']) ?>">

                <label>Full Name</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($customer['full_name']) ?>" required>

                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>" required>

                <label>New Password (leave blank to keep current password)</label>
                <input type="password" name="new_password">

                <button type="submit">Save Changes</button>
            </form>

            <a href="view_customers.php" class="footer-link">Back to All Customers</a>
        </div>
    </div>
</body>
</html>
