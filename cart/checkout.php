<?php
session_start();
include('../config/db.php');
include('../includes/header.php');

$stmt = $pdo->prepare("
    SELECT c.product_id, c.prod_qty, p.name, p.selling_price
    FROM carts c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = :uid
");
$stmt->execute([':uid' => $user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(count($cart_items) == 0){
    header('Location: ../index.php');
    exit();
}


if(!isset($_SESSION['auth'])){
    $_SESSION['message'] = "Login to continue checkout";
    header('Location: ../auth/login.php');
    exit();
}


$user_data = [];
if(isset($_SESSION['auth_user'])){
    $user_data = $_SESSION['auth_user']; // name, email
    // Fetch full address if we had it in users table? We don't have address column in users table schema I created.
    // So user must enter address.
}
?>

<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
             <a href="<?= BASE_URL ?>index.php" class="text-white text-decoration-none">Home</a> / 
             <a href="<?= BASE_URL ?>cart/cart.php" class="text-white text-decoration-none">Cart</a> /
             Checkout
        </h6>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <form action="../functions/place_order.php" method="POST">
            <div class="row">
                <div class="col-md-7">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5>Basic Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Name</label>
                                    <input type="text" name="name" required class="form-control" value="<?= isset($user_data['name'])?$user_data['name']:''; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" required class="form-control" value="<?= isset($user_data['email'])?$user_data['email']:''; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Phone</label>
                                    <input type="text" name="phone" required class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Zip Code</label>
                                    <input type="text" name="pincode" required class="form-control">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label>Address</label>
                                    <textarea name="address" required class="form-control" rows="3"></textarea>
                                </div>
                                 <div class="col-md-6 mb-3">
                                    <label>City</label>
                                    <input type="text" name="city" required class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>State</label>
                                    <input type="text" name="state" required class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                     <div class="card shadow">
                        <div class="card-header">
                            <h5>Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <?php
$total = 0;
foreach($cart_items as $item){
    $price = $item['selling_price'] * $item['prod_qty'];
    $total += $price;
?>
    <div class="d-flex align-items-center justify-content-between mb-2">
        <h6><?= $item['name']; ?> (x<?= $item['prod_qty']; ?>)</h6>
        <h6>&#8377;<?= $price; ?></h6>
    </div>
<?php } ?>

                            <hr>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h5 class="fw-bold">Grand Total</h5>
                                <h5 class="fw-bold">&#8377;<?= $total; ?></h5>
                            </div>
                            <div class="form-check d-flex align-items-center mb-3">
    <input class="form-check-input me-2" type="radio" name="payment_mode" id="cod" value="COD" checked required>
    <label class="form-check-label" for="cod">
        <i class="fa fa-money-bill-wave text-success me-1"></i>
        <strong>Cash on Delivery</strong>
    </label>
</div>

                            <button type="submit" name="place_order_btn" class="btn btn-primary w-100">Confirm and Place Order</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
