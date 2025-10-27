<?php
session_start();

// Get product ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// If ID exists in cart, remove it
if ($id > 0 && isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

// If cart is now empty, unset it completely
if (empty($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}

// Redirect back to the cart page
header("Location: cart.php");
exit;
