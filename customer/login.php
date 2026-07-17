<?php
require '../includes/session.php';
require '../config/db.php';

if (is_customer_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $account_number = trim($_POST['account_number'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($account_number === '' || $password === '') {
        $error = 'Please enter both account number and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM customers WHERE account_number = ?");
        $stmt->execute([$account_number]);
        $customer = $stmt->fetch();

        if ($customer && password_verify($password, $customer['password'])) {
            $_SESSION['customer_id']            = $customer['id'];
            $_SESSION['customer_account_number'] = $customer['account_number'];
            $_SESSION['customer_full_name']      = $customer['full_name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid account number or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Login - Banking System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="center-page">
    <div class="login-box">
        <h2>Customer Login</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Account Number</label>
            <input type="text" name="account_number" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <a class="footer-link" href="signup.php">Don't have an account? Sign up</a>
    </div>
</body>
</html>
