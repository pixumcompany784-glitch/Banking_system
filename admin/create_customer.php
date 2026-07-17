<?php
require '../includes/session.php';
require_admin();
require '../config/db.php';

$error = '';
$success = '';

function generate_account_number($pdo) {
    do {
        // 10-digit account number, e.g. 3021456789
        $account_number = strval(mt_rand(1000000000, 9999999999));
        $check = $pdo->prepare("SELECT id FROM customers WHERE account_number = ?");
        $check->execute([$account_number]);
    } while ($check->fetch()); 
    return $account_number;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $opening_balance = $_POST['opening_balance'] ?? '0';

    if ($full_name === '' || $email === '' || $password === '') {
        $error = 'Full name, email, and password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!is_numeric($opening_balance) || $opening_balance < 0) {
        $error = 'Opening balance must be a valid non-negative number.';
    } else {
        // Check email isn't already used
        $check = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'A customer with that email already exists.';
        } else {
            $account_number = generate_account_number($pdo);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO customers (account_number, full_name, email, password, balance) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$account_number, $full_name, $email, $hashed_password, $opening_balance]);

            $success = "Customer created successfully. Account Number: $account_number";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Customer - Admin</title>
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
            <h2>Create New Customer</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <label>Full Name</label>
                <input type="text" name="full_name" required>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Opening Balance</label>
                <input type="number" step="0.01" min="0" name="opening_balance" value="0">

                <button type="submit">Create Customer</button>
            </form>

            <a href="view_customers.php" class="footer-link">View All Customers</a>
        </div>
    </div>
</body>
</html>
