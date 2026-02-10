<?php
    require_once("connection.php");

    if(!isset($_GET['id'])){ // بجيب الا دي مع الايند بوينت
        echo json_encode('message => you must send id');
    }
    else{
        $id = $_GET['id'];  // ببعت الاي مع الايند بوينت
        $query="SELECT * FROM customers WHERE id=$id;";
        $result = mysqli_query($connection, $query);

        if(mysqli_num_rows($result)> 0){

        $customer=mysqli_fetch_assoc($result);
        echo json_encode($customer);
        }else{
        echo json_encode('{message => No Data Found}');

        }

    }




