    <?php
    require 'config.php';

    if(isset($_POST['add_customer'])){

        $firstname = $_POST['first_name'];
        $lastname = $_POST['last_name'];
        $phone = $_POST['phone_number'];

        $stmt = $restaurant->prepare("INSERT INTO customers (first_name,last_name,phone_number) VALUES (?, ?, ?)");
        $stmt->execute([$firstname,$lastname , $phone]);
        

        $customer_id = $restaurant->lastInsertId();

        echo "Customer added successfully!";
    }
    ?>