<?php
require 'config.php';
session_start();
$db = db_connect();
$products = $db->query('SELECT id,name,description,price,stock FROM products')->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Products</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Products</h2>
<?php if(!isset($_SESSION['user'])): ?>
  <p><em>You can browse products but must login to checkout.</em></p>
<?php endif; ?>
<div id="product-list">
  <?php foreach($products as $p): ?>
    <div class="product" data-id="<?=$p['id']?>" data-price="<?=$p['price']?>" data-stock="<?=$p['stock']?>">
      <h3><?=htmlspecialchars($p['name'])?></h3>
      <p><?=htmlspecialchars($p['description'])?></p>
      <p>Price: R<?=number_format($p['price'],2)?></p>
      <p>Stock: <?=$p['stock']?></p>
      <label>Qty<input type="number" class="qty" min="1" max="<?=$p['stock']?>" value="1"></label>
      <button class="add-to-cart">Add to cart</button>
    </div>
  <?php endforeach; ?>
</div>

<div id="cart">
  <h3>Cart</h3>
  <div id="cart-items"></div>
  <div id="cart-total">Total: R0.00</div>
  <button id="checkout-btn">Checkout</button>
</div>

<script src="assets/cart.js"></script>
</body></html>
