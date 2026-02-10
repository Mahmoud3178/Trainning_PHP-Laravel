<?php
require_once("connection.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // أمان أكتر

    $query = "SELECT image FROM products WHERE id = $id";
    $result = mysqli_query($connection, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        header("Content-Type: image/jpeg"); // أو image/png حسب نوع الصورة
        echo $row['image'];
    } else {
        // في حالة مفيش صورة
        http_response_code(404);
        echo "Image not found";
    }
} else {
    echo "Invalid request";
}
?>


<!-- لحد ما تتعلم ال endpoint عشان تعملها حاجه اسمها upload للصور -->