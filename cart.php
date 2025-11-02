<?php
require 'db_connect.php';
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// tambah produk
if(isset($_POST['add'])){
  $pid = (int)$_POST['product_id'];
  $qty = (int)$_POST['qty'];
  if(isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid] += $qty;
  else $_SESSION['cart'][$pid] = $qty;
}

// update cart
if(isset($_POST['update'])){
  foreach($_POST['qty'] as $pid=>$qty){
    if($qty<=0) unset($_SESSION['cart'][$pid]);
    else $_SESSION['cart'][$pid] = $qty;
  }
}

// ambil produk
$cart = $_SESSION['cart'];
if(empty($cart)){ 
    echo "<p>Keranjang kosong. <a href='index.php'>Belanja</a></p>"; 
    exit; 
}
$ids = implode(",", array_keys($cart));
$res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
$products = [];
while($r = $res->fetch_assoc()) $products[$r['id']]=$r;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang Belanja</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 0;
    }
    header {
      background: #ee4d2d;
      color: white;
      padding: 15px;
      text-align: center;
      font-size: 20px;
      font-weight: bold;
    }
    .container {
      width: 80%;
      margin: 20px auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    table th, table td {
      border-bottom: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }
    table th {
      background: #fafafa;
    }
    input[type="number"] {
      width: 60px;
      padding: 5px;
      text-align: center;
    }
    .total {
      text-align: right;
      font-size: 18px;
      font-weight: bold;
      padding: 10px;
    }
    .actions {
      display: flex;
      justify-content: space-between;
    }
    button {
      background: #ee4d2d;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
    }
    button:hover {
      background: #d44126;
    }
    a.checkout {
      background: #2ecc71;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 5px;
    }
    a.checkout:hover {
      background: #27ae60;
    }
  </style>
</head>
<body>
<header>Keranjang Belanja</header>
<div class="container">
  <form method="post">
    <table>
      <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Qty</th>
        <th>Subtotal</th>
      </tr>
      <?php $total=0; foreach($cart as $pid=>$qty): 
        $p=$products[$pid]; $sub=$p['price']*$qty; $total+=$sub; ?>
      <tr>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td>Rp <?= number_format($p['price'],0,',','.') ?></td>
        <td><input type="number" name="qty[<?= $pid ?>]" value="<?= $qty ?>" min="1"></td>
        <td>Rp <?= number_format($sub,0,',','.') ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
    <div class="total">Total: Rp <?= number_format($total,0,',','.') ?></div>
    <div class="actions">
      <button name="update">Update Keranjang</button>
      <a href="checkout.php" class="checkout">Checkout</a>
    </div>
  </form>
</div>
</body>
</html>
