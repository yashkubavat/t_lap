<?php
session_start();
include('../config/db.php');

if(isset($_POST['add_product_btn'])){
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $slug = $_POST['slug'];
    $small_description = $_POST['small_description'];
    $description = $_POST['description'];
    $original_price = $_POST['original_price'];
    $selling_price = $_POST['selling_price'];
    $qty = $_POST['qty'];
    $status = isset($_POST['status']) ? '1' : '0';
    $trending = isset($_POST['trending']) ? '1' : '0';
    
    $image = $_FILES['image']['name'];
    $limit = 50000;
    
    // Store image in assets/images/
    $path = "../assets/images"; 
    $image_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time().'.'.$image_ext;

    // Insert Query
    $query = "INSERT INTO products (category_id, name, slug, small_description, description, original_price, selling_price, image, qty, status, trending) 
              VALUES (:category_id, :name, :slug, :small_description, :description, :original_price, :selling_price, :image, :qty, :status, :trending)";
    
    $stmt = $pdo->prepare($query);
    $data = [
        ':category_id' => $category_id,
        ':name' => $name,
        ':slug' => $slug,
        ':small_description' => $small_description,
        ':description' => $description,
        ':original_price' => $original_price,
        ':selling_price' => $selling_price,
        ':image' => $filename,
        ':qty' => $qty,
        ':status' => $status,
        ':trending' => $trending
    ];
    
    if($stmt->execute($data)){
        move_uploaded_file($_FILES['image']['tmp_name'], $path.'/'.$filename);
        $_SESSION['message'] = "Product Added Successfully";
        echo "<script>window.location.href='add-product.php';
        confirm('Product Added Successfully');</script>";
        // header('Location: add-product.php');
    } else {
        $_SESSION['message'] = "Something went wrong";
        header('Location: add-product.php');
    }
}
else if(isset($_POST['update_product_btn']))
{
    $product_id = $_POST['product_id'];
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $slug = $_POST['slug'];
    $small_description = $_POST['small_description'];
    $description = $_POST['description'];
    $original_price = $_POST['original_price'];
    $selling_price = $_POST['selling_price'];
    $qty = $_POST['qty'];
    $status = isset($_POST['status']) ? '1':'0';
    $trending = isset($_POST['trending']) ? '1':'0';

    $path = "../assets/images";
    $new_image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if($new_image != "")
    {
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $update_filename = time().'.'.$image_ext;
    }
    else
    {
        $update_filename = $old_image;
    }

    $update_query = "UPDATE products SET category_id=:category_id, name=:name, slug=:slug, small_description=:small_description, description=:description, original_price=:original_price, selling_price=:selling_price, image=:image, qty=:qty, status=:status, trending=:trending WHERE id=:product_id";
    
    $stmt = $pdo->prepare($update_query);
    $data = [
        ':category_id' => $category_id,
        ':name' => $name,
        ':slug' => $slug,
        ':small_description' => $small_description,
        ':description' => $description,
        ':original_price' => $original_price,
        ':selling_price' => $selling_price,
        ':image' => $update_filename,
        ':qty' => $qty,
        ':status' => $status,
        ':trending' => $trending,
        ':product_id' => $product_id
    ];

    if($stmt->execute($data))
    {
        if($new_image != "")
        {
            move_uploaded_file($_FILES['image']['tmp_name'], $path.'/'.$update_filename);
            if(file_exists("../assets/images/".$old_image)){
                unlink("../assets/images/".$old_image);
            }
        }
        $_SESSION['message'] = "Product Updated Successfully";
        echo "<script>window.location.href='products.php';
        confirm('Product Updated Successfully');</script>";
        // header('Location: products.php?id='.$product_id);
    }
    else
    {
        $_SESSION['message'] = "Something went wrong";
        header('Location: edit-product.php?id='.$product_id);
    }
}
else if(isset($_POST['delete_product_btn'])){
    $product_id = $_POST['product_id'];
    
    $product_query = "SELECT image FROM products WHERE id='$product_id' ";
    $product_query_run = $pdo->query($product_query);
    $product_data = $product_query_run->fetch();
    $image = $product_data['image'];
    
    $delete_query = "DELETE FROM products WHERE id='$product_id' ";
    $delete_query_run = $pdo->query($delete_query);
    
    if($delete_query_run){
        if(file_exists("../assets/images/".$image)){
            unlink("../assets/images/".$image);
        }
        $_SESSION['message'] = "Product Deleted Successfully";
        header('Location: products.php');
    } else {
        $_SESSION['message'] = "Something went wrong";
        header('Location: products.php');
    }
}
else if(isset($_POST['update_order_btn'])){
    $tracking_no = $_POST['tracking_no'];
    $order_status = $_POST['order_status'];

    $update_order_query = "UPDATE orders SET status=:status WHERE tracking_no=:tracking_no";
    $stmt = $pdo->prepare($update_order_query);
    
    if($stmt->execute([':status' => $order_status, ':tracking_no' => $tracking_no])){
        // $_SESSION['message'] = "Order Status Updated Successfully";
        echo "<script>window.location.href='view-order.php?t=$tracking_no'
        confirm('Order Status Updated Successfully')</script>";
        // header("Location: view-order.php?t=".$tracking_no);
    } else {
        $_SESSION['message'] = "Something went wrong";
        header("Location: view-order.php?t=".$tracking_no);
    }
}
?>
