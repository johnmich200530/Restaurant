<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';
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
  $editCustomer = null;
  if (isset($_GET['edit'])) {
    $customer_id = $_GET['edit'];
    $stmt = $restaurant->prepare("SELECT * FROM customers WHERE customer_id = ?");
    $stmt->execute([$customer_id]);
    $editCustomer = $stmt->fetch(PDO::FETCH_ASSOC);
  }
  ?>

  <!-- FORM CARD -->
  <div class="card">
    <nav class="nav">

    <a class="Order" href="order.php">Orders</a>
    <a class="Customer" href="customer.php">Customer</a>
    <a class="Menu" href="menu.php">Menu</a>
    </nav>

    <h2><?= $editCustomer ? 'Update Customer' : 'Customer' ?></h2>

    <form method="POST">
      <?php if (!empty($editCustomer)): ?>
        <input type="hidden" name="customers_id" value="<?= $editCustomer['customer_id'] ?>">
      <?php endif; ?>

      <div class="form-group">
        <label>First Name</label>
        <input type="text" name="first_name"  placeholder="Enter your first name"
          value="<?= $editCustomer['first_name'] ?? '' ?>" required>
        <label>Last Name</label>
        <input type="text" name="last_name"  placeholder="Enter your last name"
          value="<?= $editCustomer['last_name'] ?? '' ?>" required>
        <label>Phone Number</label>
        <input type="text" name="phone_number"  placeholder="Enter your phone number"
          value="<?= $editCustomer['phone_number'] ?? '' ?>" required>
      </div>

      <div class="btn-group">
        <?php if (!empty($editCustomer)): ?>
          <button type="submit" name="update" class="btn primary">Update</button>
          <a href="customer.php" class="btn cancel">Cancel</a>
        <?php else: ?>
          <button type="submit" name="add_customer" class="btn primary">Add Customer</button>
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
          <th>Name</th>
          <th>Phone Number</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $customer): ?>
        <tr>
          <td><?= $customer['customer_id'] ?></td>
          <td><?= $customer['first_name'] . ' ' . $customer['last_name'] ?></td>
          <td><?= $customer['phone_number'] ?></td>
          <td>
            <a href="?edit=<?= $customer['customer_id'] ?>" class="action edit">Edit</a>
            <a href="?delete=<?= $customer['customer_id'] ?>" class="action delete">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>

</div>

</body>
</html>