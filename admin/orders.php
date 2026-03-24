<?php 
include('includes/header.php'); 
include('../config/db.php');
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="text-white mb-0">Orders</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tracking No</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
                            if($orders->rowCount() > 0){
                                foreach($orders as $item){
                                    ?>
                                    <tr>
                                        <td><?= $item['id']; ?></td>
                                        <td><?= $item['tracking_no']; ?></td>
                                        <td><?= $item['name']; ?></td>
                                        <td><?= $item['total_price']; ?></td>
                                        <td><?= date('d-m-Y', strtotime($item['created_at'])); ?></td>
                                        <td>
                                            <?php 
                                            if($item['status'] == 0){
                                                echo '<span class="badge bg-warning text-dark">Pending</span>';
                                            } else if($item['status'] == 1){
                                                echo '<span class="badge bg-success">Completed</span>';
                                            } else {
                                                echo '<span class="badge bg-danger">Cancelled</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="view-order.php?t=<?= $item['tracking_no']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='7'>No orders found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
