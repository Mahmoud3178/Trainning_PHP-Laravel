<?php
session_start();
require_once("connection.php");

// تحقق أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    die("⚠️ يرجى تسجيل الدخول أولاً");
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET["product_id"];

if ($product_id) {
    // حذف المنتج من قائمة المفضلة (wishlist) للمستخدم الحالي فقط
    $query = "DELETE FROM wishlist WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $result = mysqli_query($connection, $query);

    if ($result) {
        echo "<script>
            alert('✅ تم حذف المنتج من المفضلة بنجاح!');
            window.location.href='wishlist.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ خطأ أثناء الحذف: " . mysqli_error($connection) . "');
        </script>";
    }
} else {
    echo "<script>
        alert('⚠️ لم يتم تحديد المنتج للحذف.');
        window.location.href='wishlist.php';
    </script>";
}
?>
