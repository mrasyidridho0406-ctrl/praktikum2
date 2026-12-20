<?php
// OPSIONAL: hanya dipakai jika dijalankan di server PHP (XAMPP / php -S localhost:8000).
// Versi HTML+JS (hasil_pizza.html) sudah cukup untuk hosting statis.
function h($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
$toppings = isset($_POST['toppings']) ? implode(', ', array_map('h', $_POST['toppings'])) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Thank You | Black Goose Bistro</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="thanks">
    <h1>THANK YOU</h1>
    <p>Thank you for ordering from Black Goose Bistro. We have received the following information about your order:</p>
    <h2>Your Information</h2>
    <div class="isi">
      <div><b>Name:</b> <?= h($_POST['customername'] ?? '') ?></div>
      <div><b>Address:</b> <?= h($_POST['address'] ?? '') ?></div>
      <div><b>Telephone number:</b> <?= h($_POST['telephone'] ?? '') ?></div>
      <div><b>Email Address:</b> <?= h($_POST['email'] ?? '') ?></div>
    </div>
    <p><b>Delivery instructions:</b> <?= h($_POST['instructions'] ?? '') ?></p>
    <h2>Your pizza</h2>
    <div class="isi">
      <div><b>Crust:</b> <?= h($_POST['crust'] ?? '') ?></div>
      <div><b>Toppings:</b> <?= $toppings ?></div>
      <div><b>Number:</b> <?= h($_POST['number'] ?? '') ?></div>
    </div>
    <footer>This site is for educational purposes only. No pizzas will be delivered.</footer>
  </div>
</body>
</html>
