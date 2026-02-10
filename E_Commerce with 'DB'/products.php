<?php
session_start();

require_once("connection.php"); 

$query = "SELECT * FROM products";
$result = mysqli_query($connection, $query);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>المنتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <a href="wishlist.php" class="cart-icon" title="عرض السلة">
    🛒
</a>
<div class="container">
    <h2 class="text-center mb-4 text-primary">قائمة المنتجات</h2>

<div class="row">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($product = mysqli_fetch_assoc($result)) {
            echo '
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100 text-center product-card">
                    <div class="card-img-container">
                        <img src="display_image.php?id=' . $product['id'] . '" class="card-img-top" alt="Product Image"> 
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between">
                        <h5 class="card-title text-primary fw-bold">' . $product['name'] . '</h5>
                        <p class="text-success fw-bold fs-5 mb-0">السعر: ' . $product['price'] . ' جنيه</p>
                        <a href="add_to_wishlist.php?product_id=' . $product['id'] . '&user_id=' . $_SESSION['user_id'] . '" 
                        class="btn btn-primary mt-2">
                        ➕ إضافة إلى السلة
                        </a>
                    </div>
                </div>
            </div>';
        }
    } else {
        echo "<p class='text-center text-muted'>🚫 لا توجد منتجات حالياً.</p>";
    }
    ?>
</div>

</div>
</body>
</html>
        <!-- <img src="display_image.php?id=' . $product['id'] . '" class="card-img-top" alt="Product Image">  -->
       <!-- // عشان ياخد الصوره بتاعت المنتج بالظبط من الملف لحد ما تتعلم الاندبوينت -->

       <!--  $_SESSION['user_id'] => عشان ابعت id اليوزر بالسيشن الي بعتو في اللوجين -->