<?php
require '../includes/session.php';
require '../config/db.php';

$error = '';
$success = '';
$account_number = '';

function generate_account_number($pdo) {
    do {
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
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || $email === '' || $password === '' || $confirm_password === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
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
            $stmt->execute([$account_number, $full_name, $email, $hashed_password, 0]);

            $success = "Account created successfully. Your account number is $account_number. Please log in to continue.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Sign Up - Banking System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="center-page">
    <div class="login-box">
        <h2>Customer Sign Up</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($success)): ?>
            <form method="POST" action="">
                <label>Full Name</label>
                <input type="text" name="full_name" required>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>

                <button type="submit">Create Account</button>
            </form>
        <?php endif; ?>

        <a class="footer-link" href="login.php">Already have an account? Login</a>
    </div>
</body>
</html>
