<?php
session_start();
require_once "main.php";

// 🔐 تأكد إن المستخدم داخل
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$cart = new Cart($user['id'], $user['name'], $user['email']);
$items = $cart->getCartItems(); // ✅ كل العناصر الخاصة بالمستخدم

$total = 0;

// 🧮 حساب الإجمالي الكلي
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// 🗑️ حذف منتج من السلة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['removeId'])) {
    $cart->removeFromCart($_POST['removeId']);
    header("Location: cart.php"); // إعادة تحميل الصفحة
    exit;
}

// ✅ إتمام الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $order = new Order($user['id'], $items);
    $msg = $order->save();
    $cart->clearCart();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>🛒 سلة التسوق</title>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #f8f9fa;
            padding: 20px;
            direction: rtl;
        }
        h2 { text-align: center; }
        .cart-item {
            display: flex;
            align-items: center;
            background: #fff;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 0 5px #ccc;
        }
        .cart-item img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            margin-left: 15px;
        }
        .cart-item button {
            background: red;
            border: none;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
        }
        .cart-item button:hover {
            background: darkred;
        }
        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }
        .checkout-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 25px;
            background: green;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        .checkout-btn:hover {
            background: darkgreen;
        }
        .msg {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }
        a.back {
            display: block;
            text-align: center;
            margin-bottom: 20px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        a.back:hover {
            text-decoration: underline;
        }
        .empty {
            text-align: center;
            font-size: 18px;
            color: #777;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <a href="products.php" class="back">⬅️ العودة إلى المنتجات</a>

    <h2>🛒 سلة التسوق الخاصة بك</h2>

    <?php if (!empty($msg)): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <p class="empty">😕 السلة فارغة حالياً.</p>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
            <div class="cart-item">
                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                <div>
                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                    <p>📝 <?= htmlspecialchars($item['description']) ?></p>
                    <p>💰 السعر: <?= $item['price'] ?> جنيه</p>
                    <p>🔢 الكمية: <?= $item['quantity'] ?></p>
                </div>
                <form method="POST" style="margin-right:auto;">
                    <input type="hidden" name="removeId" value="<?= $item['productId'] ?>">
                    <button type="submit">🗑️ حذف</button>
                </form>
            </div>
        <?php endforeach; ?>

        <div class="total">💵 الإجمالي الكلي: <?= $total ?> جنيه</div>

<form action="ckeckout.php" method="POST" style="text-align:center;">
    <input type="hidden" name="userId" value="<?= htmlspecialchars($user['id']) ?>">
    <input type="hidden" name="userName" value="<?= htmlspecialchars($user['name']) ?>">
    <input type="hidden" name="userEmail" value="<?= htmlspecialchars($user['email']) ?>">
    <button type="submit" class="checkout-btn">✅ تأكيد الطلب</button>
</form>


        <div style="text-align:center;">
            <a href="products.php" style="color:#007bff; text-decoration:none;">🛍️ متابعة التسوق</a>
        </div>
    <?php endif; ?>

</body>
</html>
