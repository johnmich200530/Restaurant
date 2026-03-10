    <?php
    require 'config.php';

        $stmt = $restaurant->query("
        SELECT 
        orders.*, 
        customers.first_name, 
        customers.last_name,
        menuitems.dish_name,
        menuitems.price
        FROM orders
        INNER JOIN customers 
        ON orders.customer_id = customers.customer_id
        INNER JOIN menuitems
        ON orders.item_id = menuitems.item_id
        ");

        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $restaurant->query("SELECT * FROM customers");
        $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $restaurant->query("SELECT * FROM menuitems");
        $menuitems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    ?>
