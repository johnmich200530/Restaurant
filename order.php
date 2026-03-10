<?php
require 'insertorder.php';
require 'updateorder.php';
require 'deleteorder.php';
require 'selectorder.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurant</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
 
<div class="container">
  <h1>Restaurant</h1>
 
  <?php
  $editOrder = null;
  if (isset($_GET['edit'])) {
    $order_id = $_GET['edit'];
    $stmt = $restaurant->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $editOrder = $stmt->fetch(PDO::FETCH_ASSOC);
  }
  ?>

  <!-- FORM CARD -->
  <div class="card">
  <nav class="nav">
  <a class="Order" href="order.php">Orders</a>
  <a class="Customer" href="customer.php">Customer</a>
  <a class="Menu" href="menu.php">Menu</a>
  </nav>
    <h2><?= $editOrder ? 'Update Order' : 'Order' ?></h2>

    <form method="POST">
      <?php if (!empty($editOrder)): ?>
        <input type="hidden" name="order_id" value="<?= $editOrder['order_id'] ?>">
      <?php endif; ?>

      <div class="form-group">
      <label>Customer</label>
      <select name="customer_id" required>
      <option value="option">Select Customer</option>
      <?php foreach($customers as $customer): ?>
      <option value="<?= $customer['customer_id'] ?>" <?= ($editOrder && $editOrder['customer_id'] == $customer['customer_id']) ? 'selected' : '' ?>  >
      <?= $customer['first_name'] . ' ' . $customer['last_name'] ?>
      </option>
      <?php endforeach; ?>
      </select>

      <label>Dish Name</label>
      <select name="item_id" required>
      <option value="option">Select Dish</option>
      <?php foreach($menuitems as $menu): ?>
      <option value="<?= $menu['item_id'] ?>">
      <?= $menu['dish_name'] ?>
      </option>
      <?php endforeach; ?>
      </select>

      <label>Quantity</label>
      <input type="number" name="quantity" min="1" required>
      </div>

      <div class="btn-group">
        <?php if (!empty($editOrder)): ?>
          <button type="submit" name="update" class="btn primary">Update</button>
          <a href="customer.php" class="btn cancel">Cancel</a>
        <?php else: ?>
          <button type="submit" name="add_order" class="btn primary">Add Order</button>
        <?php endif; ?>
      </div>
    </form>
  </div>


  <!-- TABLE CARD -->
  <div class="card">
    <h2>Customer List</h2>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Customer</th>
          <th>Dish</th>
          <th>total</th>
          <th>date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
          <td><?= $order['order_id'] ?></td>
          <td><?= $order['first_name'] . ' ' . $order['last_name'] ?></td>
          <td><?= $order['dish_name'] ?></td>
          <td>$<?= number_format($order['price'] * $order['quantity'], 2) ?></td>
          <td><?= date('Y-m-d H:i', strtotime($order['order_date'])) ?></td>
          <td>
            <a href="?edit=<?= $order['order_id'] ?>" class="action edit">Edit</a>
            <a href="?delete=<?= $order['order_id'] ?>" class="action delete">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>

</div>

</body>
</html>