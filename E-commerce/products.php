<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once "main.php";
$products = Product::getAll();

require_once "main.php";

$user = $_SESSION['user'];

// 🧮 اجلب عدد المنتجات في السلة الخاصة بالمستخدم
$cart = new Cart($user['id'], $user['name'], $user['email']);
$cartItems = $cart->getCartItems();

// احسب إجمالي الكمية
$totalQuantity = 0;
foreach ($cartItems as $item) {
    $totalQuantity += $item['quantity'];
}

?>

<h2>مرحباً <?= htmlspecialchars($_SESSION['user']['name']) ?> 👋</h2>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h3>🛍️ المنتجات المتاحة:</h3>

    <!-- 🛒 أيقونة السلة -->
    <a href="cart.php" style="position:relative; text-decoration:none; font-size:24px; margin-right:20px;">
        🛒
        <!-- 🔴 العداد -->
        <span style="
            position:absolute;
            top:-8px;
            right:-12px;
            background:red;
            color:white;
            font-size:14px;
            font-weight:bold;
            padding:2px 6px;
            border-radius:50%;
        ">
            <?= $totalQuantity ?>
        </span>
    </a>
</div>


<div style="display:flex; flex-wrap:wrap; gap:20px;">
<?php foreach ($products as $p): ?>
    <div style="border:1px solid #ccc; width:220px; padding:10px; text-align:center; border-radius:10px;">
        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" 
             style="width:200px; height:200px; object-fit:cover; border-radius:8px;">
        <h4><?= htmlspecialchars($p['name']) ?></h4>
        <p><?= htmlspecialchars($p['description']) ?></p>
        <p>💰 <strong><?= $p['price'] ?> EGP</strong></p>
        <form method="POST" action="add_to_cart.php">
            <input type="hidden" name="productId" value="<?= $p['id'] ?>">
            <button type="submit">🛒 أضف إلى السلة</button>
        </form>
    </div>
<?php endforeach; ?>
</div>
