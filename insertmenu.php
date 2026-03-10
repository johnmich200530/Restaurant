    <?php
    require 'config.php';

    if(isset($_POST['add_menu'])){
        
            $Dish = $_POST['dish_name'];
            $Price = $_POST['price'];
            $Category = $_POST['category'];
    
            $stmt = $restaurant->prepare("INSERT INTO menuitems (dish_name, price, category) VALUES (?, ?, ?)");
            $stmt->execute([$Dish, $Price, $Category]);
            
    
            $item_id = $restaurant->lastInsertId();
    
            echo "Menu item added successfully!";
    }
    ?>