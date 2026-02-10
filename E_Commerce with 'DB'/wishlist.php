<?php
session_start();
require_once("connection.php");

// التأكد من أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    die("يرجى تسجيل الدخول أولاً 🧑‍💻");
}

$user_id = $_SESSION['user_id'];

// جلب كل المنتجات في wishlist لهذا المستخدم
$query = "SELECT * FROM wishlist WHERE user_id = '$user_id'";

$result = mysqli_query($connection, $query);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>🛍️ السلة الخاصة بي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <h2 class="text-center mb-4 text-primary">🛒 المنتجات في السلة</h2>

    <div class="row">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($product = mysqli_fetch_assoc($result)) {
                echo '
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 text-center product-card">
                        <img src="display_image.php?id=' . $product['id'] . '" class="card-img-top" alt="Product Image">
                        <div class="card-body">
                            <h5 class="card-title text-primary fw-bold">' . $product['product_name'] . '</h5>
                            <p class="text-success fw-bold fs-5 mb-0">السعر: ' . $product['product_price'] . ' جنيه</p>
                            <a href="remove_from_wishlist.php?product_id=' . $product['id'] . '" class="btn btn-danger mt-3">🗑️ إزالة</a>
                        </div>
                    </div>
                </div>';
            }
        } else {
            echo "<p class='text-center fw-bold fs-4 text-muted'>🚫 لا توجد منتجات في السلة حالياً.</p>";
        }
        ?>
    </div>
</div>
</body>
</html>
