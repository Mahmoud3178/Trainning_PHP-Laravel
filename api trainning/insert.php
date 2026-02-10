<?php
require_once("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // دخ يعني البينات دي اجباري تخش
    if (isset($_POST['first_name'])&&!empty($_POST['first_name'])
            && isset($_POST['last_name'])&&!empty($_POST['last_name'])
            && isset($_POST['email'])&&!empty($_POST['email'])
            && isset($_POST['gender'])&&!empty($_POST['gender'])
            && isset($_POST['ip_address'])&&!empty($_POST['ip_address'])
            && isset($_POST['country'])&&!empty($_POST['country'])
            && isset($_POST['city'])&&!empty($_POST['city'])

        ) {
            // الابي اي بتاعت البوست لازم يكون فيها كدا الا لو عاوز تدخل البينات ك رو مش فورم داتا في بوست مان هتعملو 
            //$data = json_decode(file_get_contents('php//input'),true);
            //وفي كل $_post[''حاجه ] => هتتغير ل $data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $ip_address = $_POST['ip_address'];
    $country = $_POST['country'];
    $city = $_POST['city'];

    // عشان محدش ياخد نفس الايميل
       $checkQuery = "SELECT * FROM customers WHERE email = '$email'";
        $checkResult = mysqli_query($connection, $checkQuery);
        if (mysqli_num_rows($checkResult) > 0) {
                    echo json_encode("message => this email used by someone ");

        }else{
                $query = "INSERT INTO customers (`first_name`, `last_name`, `email`, `gender`, `ip_address`, `country`, `city`)
    VALUES ('$first_name', '$last_name', '$email', '$gender', '$ip_address', '$country', '$city')";
        $result = mysqli_query($connection, $query);

        if($result){
        echo json_encode("message => you added customer succsessful ");

                }
        }


    }else{
            echo json_encode("message => you must send frist_name, last_name, email,gender, ipaddress, city, gender");

    }
}else{
    echo json_encode("message => the method should be post ");
}
