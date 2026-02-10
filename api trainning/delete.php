<?php
require_once("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "DELETE") { //////////////// delete
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['id']) && !empty($data['id'])) {
        $id = $data['id'];
                // تحقق إن الـ ID فعلاً موجود في قاعدة البيانات
        $checkIdQuery = "SELECT * FROM customers WHERE id = '$id'";
        $checkIdResult = mysqli_query($connection, $checkIdQuery);

        if (mysqli_num_rows($checkIdResult) == 0) {
            echo json_encode(["message" => "No customer found with this ID"]);
            exit();
        }
        // التحقق من وجود العميل أولاً
        $checkQuery = "SELECT * FROM customers WHERE id = '$id'";
        $checkResult = mysqli_query($connection, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            // حذف العميل
            $deleteQuery = "DELETE FROM customers WHERE id = '$id'";
            $result = mysqli_query($connection, $deleteQuery);

            if ($result) {
                echo json_encode(["message" => " Customer with ID $id deleted successfully."]);
            } else {
                echo json_encode(["message" => " Error while deleting customer."]);
            }
        } else {
            echo json_encode(["message" => " No customer found with ID $id."]);
        }
    } else {
        echo json_encode(["message" => " You must send customer id."]);
    }
} else {
    echo json_encode(["message" => "The method should be DELETE."]);
}


// TO FORM DATA NOT ROW

// <?php
// require_once("connection.php");

// if ($_SERVER["REQUEST_METHOD"] == "DELETE") {

//     // ✅ قراءة البيانات من الـ raw body وتحويلها لمصفوفة
//     parse_str(file_get_contents("php://input"), $_DELETE);

//     if (isset($_DELETE['id']) && !empty($_DELETE['id'])) {
//         $id = intval($_DELETE['id']);

//         // ✅ تحقق أن العميل موجود
//         $checkQuery = "SELECT * FROM customers WHERE id = '$id'";
//         $checkResult = mysqli_query($connection, $checkQuery);

//         if (mysqli_num_rows($checkResult) == 0) {
//             echo json_encode(["message" => "No customer found with this ID"]);
//             exit();
//         }

//         // ✅ تنفيذ عملية الحذف
//         $deleteQuery = "DELETE FROM customers WHERE id = '$id'";
//         $result = mysqli_query($connection, $deleteQuery);

//         if ($result && mysqli_affected_rows($connection) > 0) {
//             echo json_encode(["message" => "Customer deleted successfully"]);
//         } else {
//             echo json_encode(["message" => "Error deleting customer"]);
//         }

//     } else {
//         echo json_encode(["message" => "You must send customer id"]);
//     }
// } else {
//     echo json_encode(["message" => "The method should be DELETE"]);
// }
// ?>

?>


