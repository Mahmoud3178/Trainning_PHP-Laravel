<?php
session_start();
include("main.php");
// تأكد إن المستخدم داخل بالفعل
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$books = json_decode(file_get_contents("books.json"), true) ?? [];
// لو المستخدم ضغط زر "احجز"
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $bookId = $_POST['book_id'];
    $booking = new Booking($user['id']/* كدا بقولو الid بتاعو بس  */, $bookId);
    $message = $booking->save();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book List</title>
  <style>
    body { font-family: Arial; background: #f5f5f5; padding: 20px; }
    .book { background: #fff; border-radius: 8px; padding: 15px; margin-bottom: 15px; box-shadow: 0 0 5px #ccc; }
    h2 { text-align: center; }
    form { display: inline; }
    button { background: #007bff; border: none; padding: 8px 15px; color: white; border-radius: 5px; cursor: pointer; }
    button:hover { background: #0056b3; }
    .msg { text-align: center; color: green; font-weight: bold; }
  </style>
</head>
<body>
<form action="logout.php" method="POST"> 
  <button type="submit" style="background:#dc3545;color:white;padding:8px 12px;border:none;border-radius:6px;cursor:pointer;">
    🚪 Logout
  </button>
</form>
  <h2>📚 Welcome, <?= htmlspecialchars($user['name']) ?>! Browse Available Books</h2>

  <?php if ($message): ?>
    <div class="msg"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <?php foreach ($books as $book): ?>
    <div class="book">
      <h3><?= htmlspecialchars($book['title']) ?></h3>
      <p>Author: <?= htmlspecialchars($book['author']) ?></p>
      <p>Price: <?= htmlspecialchars($book['price']) ?> EGP</p>

      <form method="POST">
        <input type="hidden" name="book_id" value="<?= htmlspecialchars($book['id']) ?>">
        <button type="submit">احجز</button>
      </form>
    </div>
  <?php endforeach; ?>

</body>
</html>