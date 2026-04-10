<?php
require 'config.php';
session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Smart Retail System - Home</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header><h1>Smart Retail System </h1>
  <nav>
    <?php if(isset($_SESSION['user'])): ?>
      Hello, <?=htmlspecialchars($_SESSION['user']['fullname'])?> |
      <a href="products.php">Products</a> |
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="register.php">Register</a> |
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
  </header>

  <main>
    <h2>Welcome</h2>
    <p><a href="products.php">Browse Products</a></p>
  </main>
</body>
</html>
