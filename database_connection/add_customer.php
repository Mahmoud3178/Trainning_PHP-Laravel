<?php
require_once("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام البيانات من الفورم الي تحت هنا في الصفحه
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $ip_address = $_POST['ip_address'];
    $country = $_POST['country'];
    $city = $_POST['city'];

    $query = "INSERT INTO customers (first_name, last_name, email, gender, ip_address, country, city)
              VALUES ('$first_name', '$last_name', '$email', '$gender', '$ip_address', '$country', '$city')";

    $result = mysqli_query($connection, $query);

    if ($result) {
        echo "<script>alert('✅ Customer added successfully!'); window.location.href='customers.php';</script>";// عشان ميودكش علي طول كدا اجسم من الهيدر لوكاشن
    } else {
        echo "<script>alert('❌ Error: " . mysqli_error($connection) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Customer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 40px;
        }
        h2 {
            color: #2f3640;
            text-align: center;
        }
        form {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #353b48;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #dcdde1;
            border-radius: 5px;
        }
        button {
            background-color: #0097e6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            opacity: 0.9;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #273c75;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Add New Customer</h2>

<!--  ده الفورم اللي بتكلم عنه -->
<form method="POST">
    <label>First Name:</label>
    <input type="text" name="first_name" required>

    <label>Last Name:</label>
    <input type="text" name="last_name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Gender:</label>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>

    <label>IP Address:</label>
    <input type="text" name="ip_address" required>

    <label>Country:</label>
    <input type="text" name="country" required>

    <label>City:</label>
    <input type="text" name="city" required>

    <button type="submit">+ Add Customer</button>
</form>

<a href="customers.php" class="back-link">← Back to Customers</a>

</body>
</html>
