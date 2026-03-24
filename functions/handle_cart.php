<?php
session_start();
// We need to access session. db.php does that.
// But this file might be called directly via POST.
include('../config/db.php');

if(isset($_SESSION['auth'])){
    $user_id = $_SESSION['auth_user']['user_id'];
    
    if(isset($_POST['scope'])){
        $scope = $_POST['scope'];
        switch ($scope) {
            case 'add':
                $prod_id = $_POST['prod_id'];
                $prod_qty = $_POST['prod_qty'];
                
                $chk_existing_cart = $pdo->prepare("SELECT * FROM carts WHERE product_id=:prod_id AND user_id=:user_id");
                $chk_existing_cart->execute([':prod_id'=>$prod_id, ':user_id'=>$user_id]);
                
                if($chk_existing_cart->rowCount() > 0){
                    echo "existing";
                } else {
                    $insert_query = $pdo->prepare("INSERT INTO carts (user_id, product_id, prod_qty) VALUES (:user_id, :prod_id, :prod_qty)");
                    $insert_query->execute([':user_id'=>$user_id, ':prod_id'=>$prod_id, ':prod_qty'=>$prod_qty]);
                    echo "added";
                }
                break;
                
            case 'update':
                $prod_id = $_POST['prod_id'];
                $prod_qty = $_POST['prod_qty'];
                
                $chk_existing_cart = $pdo->prepare("SELECT * FROM carts WHERE product_id=:prod_id AND user_id=:user_id");
                $chk_existing_cart->execute([':prod_id'=>$prod_id, ':user_id'=>$user_id]);
                
                if($chk_existing_cart->rowCount() > 0){
                    $update_query = $pdo->prepare("UPDATE carts SET prod_qty=:prod_qty WHERE product_id=:prod_id AND user_id=:user_id");
                    $update_query->execute([':prod_qty'=>$prod_qty, ':prod_id'=>$prod_id, ':user_id'=>$user_id]);
                    echo "updated";
                } else {
                     echo "error";
                }
                break;
                
            case 'remove':
                $prod_id = $_POST['prod_id'];
                $chk_existing_cart = $pdo->prepare("SELECT * FROM carts WHERE product_id=:prod_id AND user_id=:user_id");
                $chk_existing_cart->execute([':prod_id'=>$prod_id, ':user_id'=>$user_id]);
                
                if($chk_existing_cart->rowCount() > 0){
                    $delete_query = $pdo->prepare("DELETE FROM carts WHERE product_id=:prod_id AND user_id=:user_id");
                    $delete_query->execute([':prod_id'=>$prod_id, ':user_id'=>$user_id]);
                    echo "deleted";
                } else {
                    echo "error";
                }
                break;
                
            default:
                echo 500;
        }
    }
}
else
{
    if(isset($_POST['scope'])){
        $scope = $_POST['scope'];
        switch ($scope) {
            case 'add':
                $prod_id = $_POST['prod_id'];
                $prod_qty = $_POST['prod_qty'];
                
                if(isset($_SESSION['cart'][$prod_id])){
                    $_SESSION['cart'][$prod_id] += $prod_qty;
                    echo "existing";
                } else {
                    $_SESSION['cart'][$prod_id] = $prod_qty;
                    echo "added";
                }
                break;
                
            case 'update':
                $prod_id = $_POST['prod_id'];
                $prod_qty = $_POST['prod_qty'];
                if(isset($_SESSION['cart'][$prod_id])){
                    $_SESSION['cart'][$prod_id] = $prod_qty;
                    echo "updated";
                } else {
                     echo "error";
                }
                break;
                
            case 'remove':
                $prod_id = $_POST['prod_id'];
                if(isset($_SESSION['cart'][$prod_id])){
                    unset($_SESSION['cart'][$prod_id]);
                    echo "deleted";
                } else {
                    echo "error";
                }
                break;
                
            default:
                echo 500;
        }
    }
}

if(isset($_POST['add_to_cart_btn'])) {
    $product_id = $_POST['product_id'];
    $prod_qty = isset($_POST['prod_qty']) ? $_POST['prod_qty'] : 1 ;
    
    if(isset($_SESSION['auth'])){
        $user_id = $_SESSION['auth_user']['user_id'];
        
        $chk_existing_cart = $pdo->prepare("SELECT * FROM carts WHERE product_id=:prod_id AND user_id=:user_id");
        $chk_existing_cart->execute([':prod_id'=>$product_id, ':user_id'=>$user_id]);
        
        if($chk_existing_cart->rowCount() > 0){
            $_SESSION['message'] = "Product already in cart";
        } else {
            $insert_query = $pdo->prepare("INSERT INTO carts (user_id, product_id, prod_qty) VALUES (:user_id, :prod_id, :prod_qty)");
            $insert_query->execute([':user_id'=>$user_id, ':prod_id'=>$product_id, ':prod_qty'=>$prod_qty]);
            $_SESSION['message'] = "Product added to cart";
        }
    } else {
        if(isset($_SESSION['cart'][$product_id])){
            $_SESSION['cart'][$product_id] += $prod_qty;
            $_SESSION['message'] = "Product quantity updated in cart";
        } else {
            $_SESSION['cart'][$product_id] = $prod_qty;
            $_SESSION['message'] = "Product added to cart";
        }
    }
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();   
}


?>

