<?php
require_once "login.php"; // الملف اللي فيه الكلاسات بتاعتك

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $role = $_POST["role"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    if ($role === "Client") {
        $address = $_POST["address"];
        $client = new Clint($name, $email, $password, $address);
        $message = $client->register();
    } else {
        $serviceType = $_POST["serviceType"];
        $provider = new Provider($name, $email, $password, $serviceType);
        $message = $provider->register();
    }

        
}
    if (strpos($message, "registered successfully") !== false) {
        echo $message;
        header("Location: login_page.php");
        exit;
    } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Page</title>
  <style>
    body {
      font-family: Arial;
      background: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    form {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
      width: 400px;
    }
    h2 {
      text-align: center;
    }
    label {
      display: block;
      margin-top: 10px;
    }
    input, select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
    }
    button {
      margin-top: 15px;
      width: 100%;
      padding: 10px;
      background: #007bff;
      border: none;
      color: white;
      cursor: pointer;
      border-radius: 5px;
    }
    button:hover {
      background: #0056b3;
    }
    .message {
      text-align: center;
      margin-top: 15px;
      font-weight: bold;
      color: green;
    }
  </style>

  <script>
    function toggleFields() {
      const role = document.getElementById("role").value;
      document.getElementById("clientFields").style.display = role === "Client" ? "block" : "none";
      document.getElementById("providerFields").style.display = role === "Provider" ? "block" : "none";
    }
  </script>
</head>
<body>
  <form method="POST">
    <h2>Register User</h2>

    <label for="role">Select Role:</label>
    <select name="role" id="role" onchange="toggleFields()" required>
      <option value="">-- Choose Role --</option>
      <option value="Client">Client</option>
      <option value="Provider">Provider</option>
    </select>

    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <div id="clientFields" style="display:none;">
      <label>Address:</label>
      <input type="text" name="address">
    </div>

    <div id="providerFields" style="display:none;">
      <label>Service Type:</label>
      <input type="text" name="serviceType">
    </div>

    <button type="submit">Register</button>

    <?php if ($message): ?>
      <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
  </form>
</body>
</html>
