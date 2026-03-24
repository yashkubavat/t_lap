<?php
session_start();
include('config/db.php');
include('includes/header.php');

if(!isset($_SESSION['auth'])){
    header('Location: ../auth/login.php');
    exit();
}

if(isset($_GET['t'])){
    $tracking_no = $_GET['t'];
    $uid = $_SESSION['auth_user']['user_id'];
    
    $order_query = "SELECT * FROM orders WHERE tracking_no=:t AND user_id=:uid";
    $order_stmt = $pdo->prepare($order_query);
    $order_stmt->execute([':t'=>$tracking_no, ':uid'=>$uid]);
    
    if($order_stmt->rowCount() > 0){
        $order_data = $order_stmt->fetch(PDO::FETCH_ASSOC);
        $order_id = $order_data['id'];
        ?>
        <div class="py-5 bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0">Order View
                                    <a href="profile.php" class="btn btn-warning float-end">Back</a>
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4>Delivery Details</h4>
                                        <hr>
                                        <div class="row">
                                             <div class="col-md-12 mb-2">
                                                 <label class="fw-bold">Name</label>
                                                 <div class="border p-1"><?= $order_data['name']; ?></div>
                                             </div>
                                             <div class="col-md-12 mb-2">
                                                 <label class="fw-bold">Email</label>
                                                 <div class="border p-1"><?= $order_data['email']; ?></div>
                                             </div>
                                             <div class="col-md-12 mb-2">
                                                 <label class="fw-bold">Phone</label>
                                                 <div class="border p-1"><?= $order_data['phone']; ?></div>
                                             </div>
                                              <div class="col-md-12 mb-2">
                                                 <label class="fw-bold">Tracking No</label>
                                                 <div class="border p-1"><?= $order_data['tracking_no']; ?></div>
                                             </div>
                                              <div class="col-md-12 mb-2">
                                                 <label class="fw-bold">Address</label>
                                                 <div class="border p-1">
                                                     <?= $order_data['address']; ?>, 
                                                     <?= $order_data['city']; ?>, 
                                                     <?= $order_data['state']; ?>, 
                                                     <?= $order_data['zip_code']; ?>
                                                 </div>
                                             </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h4>Order Details</h4>
                                        <hr>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Price</th>
                                                    <th>Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $order_query = "SELECT o.qty as order_qty, p.name, p.image, o.price as order_price FROM order_items o, products p WHERE o.order_id='$order_id' AND p.id=o.product_id";
                                                $order_items = $pdo->query($order_query);
                                                
                                                foreach($order_items as $item){
                                                    ?>
                                                    <tr>
                                                        <td class="align-middle">
                                                            <img src="assets/images/<?= $item['image']; ?>" width="50px">
                                                            <?= $item['name']; ?>
                                                        </td>
                                                        <td class="align-middle">&#8377;<?= $item['order_price']; ?></td>
                                                        <td class="align-middle"><?= $item['order_qty']; ?></td>
                                                    </tr>
                                                    <?php
                                                }
                                                ?>
                                                <tr>
                                                    <td colspan="2" class="fw-bold text-end">Grand Total:</td>
                                                    <td class="fw-bold text-end">&#8377;<?= $order_data['total_price']; ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3">Status: 
                                                        <?php 
                                                            if($order_data['status'] == 0) echo "Pending"; 
                                                            else if($order_data['status'] == 1) echo "Completed"; 
                                                            else echo "Cancelled"; 
                                                        ?>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } else {
        echo "<div class='py-5'><h4>Order not found</h4></div>";
    }
} else {
    echo "<div class='py-5'><h4>Something went wrong</h4></div>";
}

include('includes/footer.php');
?>
