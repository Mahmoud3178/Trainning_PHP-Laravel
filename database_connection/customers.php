<?php

require_once("connection.php");

$query="SELECT * FROM customers;";
$result = mysqli_query($connection, $query);


$customers=mysqli_fetch_all($result, MYSQLI_ASSOC);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers List</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #273c75;
            color: white;
        }
        tr:hover {
            background-color: #f1f2f6;
        }
        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        .update-btn {
            background-color: #44bd32;
        }
        .delete-btn {
            background-color: #e84118;
        }
        .add-btn {
            background-color: #0097e6;
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .table-container {
            overflow-x: auto;
        }
    </style>
</head>
<body>

    <h2>Customers List</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>IP Address</th>
                    <th>Country</th>
                    <th>City</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?= htmlspecialchars($customer['id']); ?></td>
                        <td><?= htmlspecialchars($customer['first_name']); ?></td>
                        <td><?= htmlspecialchars($customer['last_name']); ?></td>
                        <td><?= htmlspecialchars($customer['email']); ?></td>
                        <td><?= htmlspecialchars($customer['gender']); ?></td>
                        <td><?= htmlspecialchars($customer['ip_address']); ?></td>
                        <td><?= htmlspecialchars($customer['country']); ?></td>
                        <td><?= htmlspecialchars($customer['city']); ?></td>
                        <td>
                            <a href="update.php?id=<?= $customer['id']; ?>" class="btn update-btn">Update</a>
                            <a href="delete.php?id=<?= $customer['id']; ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this customer?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <a href="add_customer.php" class="btn add-btn">+ Add Customer</a>

</body>
</html>
