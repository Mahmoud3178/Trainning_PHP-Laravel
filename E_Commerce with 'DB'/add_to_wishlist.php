<?php
session_start();
require_once("connection.php");

if (!isset($_SESSION['user_id'])) {
    die("يرجى تسجيل الدخول أولاً");
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET['product_id'];

if ($product_id) {
    $check = mysqli_query($connection, "SELECT * FROM wishlist WHERE user_id='$user_id' AND product_id='$product_id'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('⚠️ المنتج موجود بالفعل في السلة!'); window.location.href='products.php';</script>";
    } else {
            // 📦 جلب بيانات المنتج من جدول products +> عشان انت مزود علي المنتج يوزر و بروداكت اي دي فكدا بعمل زي تحديد هاضيف فين 
    $getProduct = mysqli_query($connection, "SELECT name, price, image FROM products WHERE id='$product_id'");
    if (mysqli_num_rows($getProduct) > 0) {
        $product = mysqli_fetch_assoc($getProduct);

        $name = mysqli_real_escape_string($connection, $product['name']);
        $price = $product['price'];
        $image = mysqli_real_escape_string($connection, $product['image']); // مهم علشان البيانات النصية أو مسار الصورة
    }
        $query = "INSERT INTO wishlist (user_id, product_id, product_name, product_price, product_image)
        VALUES ('$user_id', '$product_id', '$name', '$price', '$image')";    
            if (mysqli_query($connection, $query)) {
            echo "<script>alert('✅ تمت الإضافة إلى السلة بنجاح!'); window.location.href='products.php';</script>";
        } else {
            echo "❌ خطأ أثناء الإضافة: " . mysqli_error($connection);
        }
    }
} else {
    echo "⚠️ لم يتم تحديد المنتج.";
}
?>
