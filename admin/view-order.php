<?php 
include('includes/header.php'); 
include('../config/db.php');

if(isset($_GET['t']))
{
    $tracking_no = $_GET['t'];
    
    $order_query = "SELECT * FROM orders WHERE tracking_no=:tracking_no LIMIT 1";
    $stmt = $pdo->prepare($order_query);
    $stmt->execute([':tracking_no' => $tracking_no]);
    
    if($stmt->rowCount() > 0)
    {
        $order_data = $stmt->fetch(PDO::FETCH_ASSOC);
        $order_id = $order_data['id'];
        ?>
        <div class="container-fluid pt-4 px-4">
            <div class="row g-4">
                <div class="col-12">
                    <div class="bg-light rounded h-100 p-4 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0 text-primary">
                                <i class="fa fa-shopping-cart"></i> View Order Details
                            </h4>
                            <a href="orders.php" class="btn btn-danger btn-sm"><i class="fa fa-reply"></i> Back</a>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Delivery Details</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered border-primary">
                                        <tbody>
                                            <tr>
                                                <th width="30%">Name</th>
                                                <td><?= $order_data['name']; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Email</th>
                                                <td><?= $order_data['email']; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Phone</th>
                                                <td><?= $order_data['phone']; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Tracking No</th>
                                                <td><?= $order_data['tracking_no']; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Address</th>
                                                <td>
                                                    <?= $order_data['address']; ?><br>
                                                    <?= $order_data['city']; ?>, <?= $order_data['state']; ?> - <?= $order_data['zip_code']; ?>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5>Order Items</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered border-success align-middle text-center">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $order_items_query = "SELECT o.*, p.name, p.image FROM order_items o JOIN products p ON o.product_id = p.id WHERE o.order_id = :order_id";
                                            $items_stmt = $pdo->prepare($order_items_query);
                                            $items_stmt->execute([':order_id' => $order_id]);
                                            
                                            if($items_stmt->rowCount() > 0)
                                            {
                                                foreach($items_stmt->fetchAll(PDO::FETCH_ASSOC) as $item)
                                                {
                                                    ?>
                                                    <tr>
                                                        <td class="text-start">
                                                            <img src="../assets/images/<?= $item['image']; ?>" width="50px" height="50px" alt="Product Image" class="me-2 rounded">
                                                            <?= $item['name']; ?>
                                                        </td>
                                                        <td>&#8377;<?= $item['price']; ?></td>
                                                        <td><?= $item['qty']; ?></td>
                                                        <td>&#8377;<?= $item['price'] * $item['qty']; ?></td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card p-3 shadow-sm border-0 bg-white">
                                    <h4 class="d-flex justify-content-between">
                                        <span>Grand Total:</span> 
                                        <span class="text-success fw-bold">&#8377;<?= $order_data['total_price']; ?></span>
                                    </h4>
                                    <h6 class="text-muted">Payment Mode: <?= $order_data['payment_mode']; ?></h6>
                                    
                                    <hr>
                                    
                                    <form action="code.php" method="POST">
                                        <input type="hidden" name="tracking_no" value="<?= $order_data['tracking_no']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Update Status</label>
                                            <select name="order_status" class="form-select border-primary">
                                                <option value="0" <?= $order_data['status'] == 0 ? "selected":"" ?>>Pending</option>
                                                <option value="1" <?= $order_data['status'] == 1 ? "selected":"" ?>>Completed</option>
                                                <option value="2" <?= $order_data['status'] == 2 ? "selected":"" ?>>Cancelled</option>
                                            </select>
                                        </div>
                                        <button type="submit" name="update_order_btn" class="btn btn-primary w-100"><i class="fa fa-save"></i> Update Order Status</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    else
    {
        echo "<h4>Order Not Found</h4>";
    }
}
else
{
    echo "<h4>Tracking Number Missing</h4>";
}

include('includes/footer.php'); 
?>
