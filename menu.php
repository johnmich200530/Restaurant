<?php
require 'insertmenu.php';
require 'updatemenu.php';
require 'deletemenu.php';
require 'selectmenu.php';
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
  $editMenu= null;
  if (isset($_GET['edit'])) {
    $item_id = $_GET['edit'];
    $stmt = $restaurant->prepare("SELECT * FROM menuitems WHERE item_id = ?");
    $stmt->execute([$item_id]);
    $editMenu = $stmt->fetch(PDO::FETCH_ASSOC);
  }
  ?>

  <!-- FORM CARD -->
  <div class="card">
     <nav class="nav">
  <a class="Order" href="order.php">Orders</a>
  <a class="Customer" href="customer.php">Customer</a>
  <a class="Menu" href="menu.php">Menu</a>
  </nav>
    <h2><?= $editMenu ? 'Update Menuitems' : 'Menu Item' ?></h2>

    <form method="POST">
      <?php if (!empty($editMenu)): ?>
        <input type="hidden" name="item_id" value="<?= $editMenu['item_id'] ?>">
      <?php endif; ?>

      <div class="form-group">
        <label>Dish Name</label>
        <input type="text" name="dish_name" placeholder="Enter dish name"
          value="<?= $editMenu['dish_name'] ?? '' ?>" required>

        <label>Price</label>
        <input type="text" name="price" placeholder="Enter price"
          value="<?= $editMenu['price'] ?? '' ?>" required>

        <label>Category</label>
        <input type="text" name="category" placeholder="Enter category"
          value="<?= $editMenu['category'] ?? '' ?>" required>
      </div>

      <div class="btn-group">
        <?php if (!empty($editMenu)): ?>
          <button type="submit" name="update" class="btn primary">Update</button>
          <a href="customer.php" class="btn cancel">Cancel</a>
        <?php else: ?>
          <button type="submit" name="add_menu" class="btn primary">Add Item</button>
        <?php endif; ?>
      </div>
    </form>
  </div>


  <!-- TABLE CARD -->
  <div class="card">
    <h2>Menu Items List</h2>

    <table>
      <thead>
        <tr>
          <th>Dish Name</th>
          <th>Price</th>
          <th>Category</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($menuitems as $menu): ?>
        <tr>
          <td><?= $menu['dish_name'] ?></td>
          <td>$<?= number_format($menu['price'],2) ?></td>
          <td><?= $menu['category'] ?></td>
          <td>
            <a href="?edit=<?= $menu['item_id'] ?>" class="action edit">Edit</a>
            <a href="?delete=<?= $menu['item_id'] ?>" class="action delete">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>

</div>

</body>
</html>