<?php 
session_start();
include('../config/db.php');
include('../includes/header.php'); 
?>

<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
            <a href="<?= BASE_URL ?>index.php" class="text-white text-decoration-none">Home</a> / 
            Cart
        </h6>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="card shadow">
            <div class="card-body">
                <div class="row items_header font-weight-bold">
                    <div class="col-md-2">Product</div>
                    <div class="col-md-3">Name</div>
                    <div class="col-md-2">Price</div>
                    <div class="col-md-2">Quantity</div>
                    <div class="col-md-2">Total</div>
                    <div class="col-md-1">Action</div>
                </div>
                <hr>
                
                <?php
                $cart_data = [];
                $total_price = 0;

                if(isset($_SESSION['auth'])){
                    $user_id = $_SESSION['auth_user']['user_id'];
                    $query = "SELECT c.prod_qty, p.* FROM carts c JOIN products p ON c.product_id = p.id WHERE c.user_id = :user_id";
                    $stmt = $pdo->prepare($query);
                    $stmt->execute([':user_id' => $user_id]);
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach($results as $row){
                         $cart_data[] = [
                             'product' => $row,
                             'qty' => $row['prod_qty'],
                             'pid' => $row['id']
                         ];
                    }
                } else {
                    $items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
                    foreach($items as $pid => $qty){
                         $prod_stmt = $pdo->prepare("SELECT * FROM products WHERE id=:id");
                         $prod_stmt->execute([':id'=>$pid]);
                         $product = $prod_stmt->fetch(PDO::FETCH_ASSOC);
                         if($product){
                             $cart_data[] = [
                                 'product' => $product,
                                 'qty' => $qty,
                                 'pid' => $pid
                             ];
                         }
                    }
                }

                if(count($cart_data) > 0){
                    foreach($cart_data as $item){
                        $product = $item['product'];
                        $qty = $item['qty'];
                        $pid = $item['pid'];

                        $line_total = $product['selling_price'] * $qty;
                        $total_price += $line_total;
                        ?>
                        <div class="row align-items-center product_data border-bottom pb-2 pt-2">
                             <div class="col-md-2">
                                <img src="<?= BASE_URL ?>assets/images/<?= $product['image']; ?>" alt="<?= $product['name']; ?>" width="80px">
                            </div>
                            <div class="col-md-3">
                                <h5><?= $product['name']; ?></h5>
                            </div>
                            <div class="col-md-2">
                                <h5>&#8377;<?= $product['selling_price']; ?></h5>
                            </div>
                            <div class="col-md-2">
                                <div class="input-group" style="width:120px;">
                                    <button class="input-group-text updateQty decrement-btn" data-pid="<?= $pid ?>">-</button>
                                    <input type="text" class="form-control text-center bg-white input-qty" value="<?= $qty ?>" disabled>
                                    <button class="input-group-text updateQty increment-btn" data-pid="<?= $pid ?>">+</button>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <h5>&#8377;<?= $line_total; ?></h5>
                            </div>
                            <div class="col-md-1">
                                <button class="btn btn-danger btn-sm remove-btn" data-pid="<?= $pid ?>"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='text-center p-3'>Your cart is empty</div>";
                }
                ?>
                
                <div class="float-end mt-3">
                    <?php if(count($cart_data) > 0): ?>
                        <h5>Total Price: &#8377;<?= $total_price; ?></h5>
                        <a href="checkout.php" class="btn btn-outline-primary">Proceed to Checkout</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('.increment-btn').click(function (e) {
            e.preventDefault();
            var qty = $(this).closest('.product_data').find('.input-qty').val();
            var value = parseInt(qty, 10);
            value = isNaN(value) ? 0 : value;
            if (value < 10) {
                value++;
                $(this).closest('.product_data').find('.input-qty').val(value);
                
                var pid = $(this).data('pid');
                updateCart(pid, value);
            }
        });

        $('.decrement-btn').click(function (e) {
            e.preventDefault();
            var qty = $(this).closest('.product_data').find('.input-qty').val();
            var value = parseInt(qty, 10);
            value = isNaN(value) ? 0 : value;
            if (value > 1) {
                value--;
                $(this).closest('.product_data').find('.input-qty').val(value);
                
                var pid = $(this).data('pid');
                updateCart(pid, value);
            }
        });
        
        $('.remove-btn').click(function(e) { 
             e.preventDefault();
             var pid = $(this).data('pid');
             $.ajax({
                 method: "POST",
                 url:  "<?= BASE_URL ?>functions/handle_cart.php",
                 data: {
                     "scope": "remove",
                     "prod_id": pid
                 },
                 success: function(response){
                     location.reload();
                 }
             });
        });

        function updateCart(prod_id, prod_qty){
             $.ajax({
                 method: "POST",
                 url:  "<?= BASE_URL ?>functions/handle_cart.php",
                 data: {
                     "scope": "update",
                     "prod_id": prod_id,
                     "prod_qty": prod_qty
                 },
                 success: function(response){
                     // Reload to update prices
                     location.reload();
                 }
             });
        }
    });
</script>

<?php include('../includes/footer.php'); ?>
