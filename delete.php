    <?php
    require 'config.php';
    if(isset($_GET['delete'])){
        $customers_id = $_GET['delete'];

        $stmt = $restaurant->prepare("DELETE FROM customers WHERE customer_id = ?");
        $stmt->execute([$customers_id]);

    }
    ?>