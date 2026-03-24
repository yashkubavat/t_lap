<?php
session_start();
include('config/db.php');
include('includes/header.php');

if(!isset($_SESSION['auth'])){
    header('Location: index.php');
    exit();
}
?>

<div class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-12 mb-3">
                <?php if(isset($_SESSION['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Hey!</strong> <?= $_SESSION['message']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>
                <h4>User Profile</h4>
            </div>
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5>User Details</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Name:</strong> <?= $_SESSION['auth_user']['name']; ?></p>
                        <p class="mb-1"><strong>Email:</strong> <?= $_SESSION['auth_user']['email']; ?></p>
                        <p class="mb-1"><strong>Role:</strong> <?= $_SESSION['auth_user']['role']; ?></p>
                        <hr>
                        <a href="logout.php" class="btn btn-danger w-100">Logout</a>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5>Order History</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tracking No</th>
                                    <th>Price</th>
                                    <th>Date</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $uid = $_SESSION['auth_user']['user_id'];
                                $orders_query = "SELECT * FROM orders WHERE user_id='$uid' ORDER BY id DESC";
                                $orders = $pdo->query($orders_query);
                                if($orders->rowCount() > 0){
                                    foreach($orders as $item){
                                        ?>
                                        <tr>
                                            <td><?= $item['id']; ?></td>
                                            <td><?= $item['tracking_no']; ?></td>
                                            <td>&#8377;<?= $item['total_price']; ?></td>
                                            <td><?= $item['created_at']; ?></td>
                                            <td>
                                                <a href="view-order.php?t=<?= $item['tracking_no']; ?>" class="btn btn-primary btn-sm">View details</a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='5'>No orders found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
