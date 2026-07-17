<!DOCTYPE html>
<html>
<head>
    <title>Banking System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="index.php" class="brand">Banking System</a>
    </div>

    <div class="container" style="align-items: center;">
        <div class="hero">
            <h1>Welcome to Banking System</h1>
            <p>
                A simple online banking platform where customers can manage their accounts
                and admins can manage customer records — built with PHP, MySQL, and PDO.
            </p>
        </div>

        <div class="feature-list">
            <div class="feature-pill">Customer Signup &amp; Login</div>
            <div class="feature-pill">Deposit &amp; Withdraw</div>
            <div class="feature-pill">Transfer Between Accounts</div>
            <div class="feature-pill">Transaction History</div>
            <div class="feature-pill">Admin Customer Management</div>
            <div class="feature-pill">Full Transaction Records</div>
        </div>

        <div class="portal-grid">
            <div class="portal-card">
                <h3>I'm a Customer</h3>
                <p>Log in to view your balance, deposit, withdraw, transfer, and check your history.</p>
                <a href="customer/login.php" class="btn">Customer Login</a>
                <a href="customer/signup.php" class="btn btn-secondary">Create an Account</a>
            </div>

            <div class="portal-card">
                <h3>I'm an Admin</h3>
                <p>Log in to manage customer accounts and view all transactions across the system.</p>
                <a href="admin/login.php" class="btn">Admin Login</a>
            </div>
        </div>
    </div>

    <div class="site-footer">&copy; <?= date('Y') ?> Banking System</div>
</body>
</html>
