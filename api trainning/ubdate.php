<?php
require_once("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "PUT") { // عشان هي put في الapi

    // استقبل البيانات من الـ raw body (JSON)
    $data = json_decode(file_get_contents("php://input"), true);

    if (
        isset($data['id']) && !empty($data['id']) &&
        isset($data['first_name']) && !empty($data['first_name']) &&
        isset($data['last_name']) && !empty($data['last_name']) &&
        isset($data['email']) && !empty($data['email']) &&
        isset($data['gender']) && !empty($data['gender']) &&
        isset($data['ip_address']) && !empty($data['ip_address']) &&
        isset($data['country']) && !empty($data['country']) &&
        isset($data['city']) && !empty($data['city'])
    ) {
        $id = $data['id'];
        $first_name = $data['first_name'];
        $last_name = $data['last_name'];
        $email = $data['email'];
        $gender = $data['gender'];
        $ip_address = $data['ip_address'];
        $country = $data['country'];
        $city = $data['city'];
        //  تحقق إن الـ ID فعلاً موجود في قاعدة البيانات
        $checkIdQuery = "SELECT * FROM customers WHERE id = '$id'";
        $checkIdResult = mysqli_query($connection, $checkIdQuery);

        if (mysqli_num_rows($checkIdResult) == 0) {
            echo json_encode(["message" => "No customer found with this ID"]);
            exit();
        }
        // التحقق أن الإيميل المستخدم في التعديل مش مستخدم من عميل آخر
        $checkQuery = "SELECT * FROM customers WHERE email = '$email' AND id != '$id'";
        $checkResult = mysqli_query($connection, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            echo json_encode(["message" => " This email is already used by another customer"]);
        } else {
            $updateQuery = "
                UPDATE customers
                SET 
                    first_name = '$first_name',
                    last_name = '$last_name',
                    email = '$email',
                    gender = '$gender',
                    ip_address = '$ip_address',
                    country = '$country',
                    city = '$city'
                WHERE id = '$id'
            ";

            $result = mysqli_query($connection, $updateQuery);

            if ($result) {
                echo json_encode(["message" => " Customer updated successfully"]);
            } else {
                echo json_encode(["message" => " Error updating customer: " . mysqli_error($connection)]);
            }
        }
    } else {
        echo json_encode(["message" => " You must send all required fields"]);
    }
} else {
    echo json_encode(["message" => " The method should be PUT"]);
}

// TO FORM DATA NOT ROW

// <?php
// require_once("connection.php");

// if ($_SERVER["REQUEST_METHOD"] == "PUT") {

//     // ✅ قراءة البيانات من php://input وتحويلها لنفس شكل $_POST
//     parse_str(file_get_contents("php://input"), $_PUT);

//     if (
//         isset($_PUT['id']) && !empty($_PUT['id']) &&
//         isset($_PUT['first_name']) && !empty($_PUT['first_name']) &&
//         isset($_PUT['last_name']) && !empty($_PUT['last_name']) &&
//         isset($_PUT['email']) && !empty($_PUT['email']) &&
//         isset($_PUT['gender']) && !empty($_PUT['gender']) &&
//         isset($_PUT['ip_address']) && !empty($_PUT['ip_address']) &&
//         isset($_PUT['country']) && !empty($_PUT['country']) &&
//         isset($_PUT['city']) && !empty($_PUT['city'])
//     ) {
//         $id = intval($_PUT['id']);
//         $first_name = $_PUT['first_name'];
//         $last_name = $_PUT['last_name'];
//         $email = $_PUT['email'];
//         $gender = $_PUT['gender'];
//         $ip_address = $_PUT['ip_address'];
//         $country = $_PUT['country'];
//         $city = $_PUT['city'];

//         // ✅ تحقق إن الـ ID فعلاً موجود
//         $checkIdQuery = "SELECT * FROM customers WHERE id = '$id'";
//         $checkIdResult = mysqli_query($connection, $checkIdQuery);

//         if (mysqli_num_rows($checkIdResult) == 0) {
//             echo json_encode(["message" => "No customer found with this ID"]);
//             exit();
//         }

//         // ✅ تحقق أن الإيميل مش مستخدم من عميل آخر
//         $checkQuery = "SELECT * FROM customers WHERE email = '$email' AND id != '$id'";
//         $checkResult = mysqli_query($connection, $checkQuery);

//         if (mysqli_num_rows($checkResult) > 0) {
//             echo json_encode(["message" => "This email is already used by another customer"]);
//             exit();
//         }

//         // ✅ تنفيذ التحديث
//         $updateQuery = "
//             UPDATE customers
//             SET 
//                 first_name = '$first_name',
//                 last_name = '$last_name',
//                 email = '$email',
//                 gender = '$gender',
//                 ip_address = '$ip_address',
//                 country = '$country',
//                 city = '$city'
//             WHERE id = '$id'
//         ";

//         $result = mysqli_query($connection, $updateQuery);

//         if ($result && mysqli_affected_rows($connection) > 0) {
//             echo json_encode(["message" => "Customer updated successfully"]);
//         } else {
//             echo json_encode(["message" => "No changes made or error updating customer"]);
//         }

//     } else {
//         echo json_encode(["message" => "You must send all required fields"]);
//     }
// } else {
//     echo json_encode(["message" => "The method should be PUT"]);
// }
// ?>

?>
