<?php
require_once("connection.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM customers WHERE id = $id";
    $result = mysqli_query($connection, $query);

    $customer = mysqli_fetch_assoc($result); // دي بتجيب عميل واحد 


    if (!$customer) {
        die("❌ Customer not found!");
    }
} else {
    die("❌ No customer ID provided.");
}

// لو المستخدم ضغط على زر التحديث (Submit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $ip_address = $_POST['ip_address'];
    $country = $_POST['country'];
    $city = $_POST['city'];

    // ✅ 4. تنفيذ جملة التحديث
    $update_query = "UPDATE customers SET
            first_name = '$first_name',jg
            last_name = '$last_name',
            email = '$email',
            gender = '$gender',
            ip_address = '$ip_address',
            country = '$country',
            city = '$city'
        WHERE id = $id
    ";

    $update_result = mysqli_query($connection, $update_query);

    if ($update_result) {
        echo "<script>alert('✅ Customer updated successfully!'); window.location.href='customers.php';</script>";// عشان ميودكش علي طول كدا اجسم من الهيدر لوكاشن
        exit;
    } else {
        echo "<script>alert('❌ Error: " . mysqli_error($connection) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Customer</title>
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
            background-color: #44bd32;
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

<h2>Update Customer</h2>

<form method="POST">
    <label>First Name:</label>
    <input type="text" name="first_name" value="<?= htmlspecialchars($customer['first_name']) ?>" required> 

    <!-- حطيب فاليو كدا عشان يجيب بينات صاحب ال اي دي في الفورم -->

    <label>Last Name:</label>
    <input type="text" name="last_name" value="<?= htmlspecialchars($customer['last_name']) ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>" required>

    <label>Gender:</label>
    <select name="gender" required>
        <option value="Male" <?= $customer['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $customer['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
    </select>

    <label>IP Address:</label>
    <input type="text" name="ip_address" value="<?= htmlspecialchars($customer['ip_address']) ?>" required>

    <label>Country:</label>
    <input type="text" name="country" value="<?= htmlspecialchars($customer['country']) ?>" required>

    <label>City:</label>
    <input type="text" name="city" value="<?= htmlspecialchars($customer['city']) ?>" required>

    <button type="submit">Update Customer</button>
</form>

<a href="customers.php" class="back-link">← Back to Customers</a>

</body>
</html>
