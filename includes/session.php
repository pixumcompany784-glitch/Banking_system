<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

function is_customer_logged_in() {
    return isset($_SESSION['customer_id']);
}

function require_admin() {
    if (!is_admin_logged_in()) {
        header('Location: /banking_system/admin/login.php');
        exit;
    }
}

function require_customer() {
    if (!is_customer_logged_in()) {
        header('Location: /banking_system/customer/login.php');
        exit;
    }
}
