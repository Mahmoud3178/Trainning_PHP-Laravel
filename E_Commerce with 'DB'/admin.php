<?php

require_once("connection.php");

$query = "SELECT * FROM users";

$result = mysqli_query($connection, $query);


if (mysqli_num_rows($result) > 0) {
$customers=mysqli_fetch_all($result, MYSQLI_ASSOC);
    
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers List</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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

    <h2 class="text-center">Customers List</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= htmlspecialchars($customer['id']); ?></td>
                            <td><?= htmlspecialchars($customer['name']); ?></td>
                            <td><?= htmlspecialchars($customer['email']); ?></td>
                            <td>
                                <a href="delet_customer.php?id=<?= $customer['id']; ?>" class="btn delete-btn" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center fw-bold fs-4 text-danger py-4">
                            🚫 لا يوجد مستخدمين حالياً
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
