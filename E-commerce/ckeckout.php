<?php
session_start();
require_once "main.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$cart = new Cart($user['id'], $user['name'], $user['email']);
$items = $cart->getCartItems();

$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// ✅ لما المستخدم يضغط على "تأكيد الطلب الآن"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($items)) {
        // إنشاء الطلب (اختياري لو عايز تحفظه)
        $order = new Order($user['id'], $items);
        $order->save();

        // تفريغ السلة
        $cart->clearCart();

        // عرض الرسالة والرجوع للمنتجات
        echo "<script>
            alert('✅ تم الحجز بنجاح! سيصل الطلب قريبًا 🚚');
            window.location='products.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('⚠️ السلة فارغة! أضف منتجات أولاً.');
            window.location='products.php';
        </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>💳 إتمام الطلب</title>
    <style>
        body { font-family: Arial; background: #f7f7f7; padding: 20px; }
        .checkout-box { background: #fff; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 0 10px #ccc; }
        h2 { text-align: center; }
        button { background: green; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
        button:hover { background: darkgreen; }
    </style>
</head>
<body>

<div class="checkout-box">
    <h2>تأكيد عملية الشراء</h2>
    <p>👤 المستخدم: <?= htmlspecialchars($user['name']) ?></p>
    <p>📧 البريد الإلكتروني: <?= htmlspecialchars($user['email']) ?></p>
    <p>💵 المجموع الكلي: <?= $total ?> جنيه</p>

    <form method="POST">
        <button type="submit">✅ تأكيد الطلب الآن</button>
    </form>
</div>

</body>
</html>
