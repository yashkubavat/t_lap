<?php
session_start();
include('../config/db.php');

if(isset($_SESSION['auth'])){
    if(isset($_POST['place_order_btn'])){
        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
        $pincode = filter_var($_POST['pincode'], FILTER_SANITIZE_STRING);
        $city = filter_var($_POST['city'], FILTER_SANITIZE_STRING);
        $state = filter_var($_POST['state'], FILTER_SANITIZE_STRING);
        $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
        $payment_mode = $_POST['payment_mode'];
        $payment_id = isset($_POST['payment_id']) ? $_POST['payment_id'] : ''; // if online payment
        
        $user_id = $_SESSION['auth_user']['user_id'];
        $tracking_no = "ORD" . rand(1111,9999) . substr($phone, 2);
        
        $total_price = 0;

$cart_stmt = $pdo->prepare("
    SELECT c.product_id, c.prod_qty, p.selling_price
    FROM carts c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = :uid
");
$cart_stmt->execute([':uid' => $user_id]);
$cart_items = $cart_stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($cart_items as $item){
    $total_price += $item['selling_price'] * $item['prod_qty'];
}

        $query = "INSERT INTO orders (tracking_no, user_id, name, email, phone, address, city, state, zip_code, total_price, payment_mode) VALUES (:tracking_no, :user_id, :name, :email, :phone, :address, :city, :state, :zip_code, :total_price, :payment_mode)";
        $stmt = $pdo->prepare($query);
        $data = [
            ':tracking_no' => $tracking_no,
            ':user_id' => $user_id,
            ':name' => $name, 
            ':email' => $email,
            ':phone' => $phone, 
            ':address' => $address, 
            ':city' => $city, 
            ':state' => $state, 
            ':zip_code' => $pincode, 
            ':total_price' => $total_price, 
            ':payment_mode' => $payment_mode
        ];
        
        $stmt->execute($data);
        $order_id = $pdo->lastInsertId();
        
        // Insert Items
        // Get cart items from database for logged-in user
$cart_stmt = $pdo->prepare("
    SELECT c.product_id, c.prod_qty, p.selling_price
    FROM carts c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = :uid
");
$cart_stmt->execute([':uid' => $user_id]);
$cart_items = $cart_stmt->fetchAll(PDO::FETCH_ASSOC);

// Insert each cart item into order_items table
foreach($cart_items as $item){

    $insert_items = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, qty, price)
        VALUES (:order_id, :product_id, :qty, :price)
    ");

    $insert_items->execute([
        ':order_id'   => $order_id,
        ':product_id' => $item['product_id'],
        ':qty'        => $item['prod_qty'],
        ':price'      => $item['selling_price']
    ]);
}

        //unset($_SESSION['cart']);
        // $_SESSION['message'] = "Order placed successfully";
        echo "<script>confirm('Order placed successfully');</script>";
        $clear = $pdo->prepare("DELETE FROM carts WHERE user_id = :uid");
$clear->execute([':uid' => $user_id]);

        header('Location: ../profile.php'); // Redirect to profile to see orders
        exit();

    }
} else {
    header('Location: ../index.php');
}
?>
