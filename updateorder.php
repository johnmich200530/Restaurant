    <?php
    require 'config.php';
    date_default_timezone_set('Asia/Manila');
    if(isset($_POST['update'])){
        $order_id = $_POST['order_id'];
        $customer_id  = $_POST['customer_id'];
        $item_id = $_POST['item_id'];
        $quantity = $_POST['quantity'];

        $stmt = $restaurant->prepare("UPDATE orders SET customer_id =?, item_id =?, order_date =?, quantity =? where order_id =?");
        $stmt->execute([$customer_id, $item_id, date('Y-m-d H:i:s'), $quantity, $order_id]);

        echo "Order updated successfully!";
    }