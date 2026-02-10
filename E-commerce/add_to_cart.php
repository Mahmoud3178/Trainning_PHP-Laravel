<?php
session_start();
require_once "main.php";

if (!isset($_SESSION['user'])) {
    echo "<script>alert('⚠️ من فضلك قم بتسجيل الدخول أولاً!'); window.location='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['productId'])) {
    $productId = $_POST['productId'];
    $user = $_SESSION['user'];

    // 🧩 مررنا الاسم والإيميل
    $cart = new Cart($user['id'], $user['name'], $user['email']);
    $msg = $cart->addToCart($productId);

    echo "<script>alert('$msg'); window.location='products.php';</script>";
    exit;
}

echo "<script>alert('❌ حدث خطأ أثناء الإضافة إلى السلة!'); window.location='products.php';</script>";
exit;
?>
