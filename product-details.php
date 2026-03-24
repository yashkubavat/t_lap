<?php
session_start();
include('config/db.php');
include('includes/header.php');

if(isset($_GET['slug'])){
    $slug = $_GET['slug'];
    $slug_stmt = $pdo->prepare("SELECT * FROM products WHERE slug=:slug AND status='0' LIMIT 1");
    $slug_stmt->execute([':slug'=>$slug]);

    if($slug_stmt->rowCount() > 0){
        $product = $slug_stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "<div class='py-5'><div class='container'><h4>Product Not Found</h4></div></div>";
        include('includes/footer.php');
        exit();
    }
} else {
    echo "<div class='py-5'><div class='container'><h4>Something went wrong</h4></div></div>";
    include('includes/footer.php');
    exit();
}
?>

<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
            <a href="index.php" class="text-white text-decoration-none">Home</a> / 
            <a href="products.php" class="text-white text-decoration-none">Products</a> / 
            <?= $product['name']; ?>
        </h6>
    </div>
</div>

<div class="bg-light py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="shadow text-center p-3 bg-white">
                    <img src="assets/images/<?= $product['image']; ?>" alt="<?= $product['name']; ?>" class="w-100 product-img" style="height: 350px;">
                </div>
            </div>
            <div class="col-md-8">
                <h4 class="fw-bold"><?= $product['name']; ?> 
                    <span class="float-end badge bg-danger"><?php if($product['trending']) echo "Trending"; ?></span>
                </h4>
                <hr>
                <p><?= $product['small_description']; ?></p>
                <div class="row">
                    <div class="col-md-6">
                        <h4>
                            <span class="text-success fw-bold">&#8377;<?= $product['selling_price']; ?></span>
                            <small class="text-decoration-line-through text-danger">&#8377;<?= $product['original_price']; ?></small>
                        </h4>
                    </div>
                    <div class="col-md-6">
                         <?php if($product['qty'] > 0){ echo '<label class="badge bg-success">In Stock</label>'; } else { echo '<label class="badge bg-danger">Out of Stock</label>'; } ?>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-4">
                        <form action="functions/handle_cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                            <div class="input-group mb-3" style="width:130px">
                                <button class="input-group-text decrement-btn">-</button>
                                <input type="text" class="form-control text-center bg-white input-qty" name="prod_qty" value="1" disabled>
                                <input type="hidden" name="prod_qty_hidden" class="input-qty-hidden" value="1">
                                <button class="input-group-text increment-btn">+</button>
                            </div>
                    </div>
                    <div class="col-md-8"> 
                            <button class="btn btn-primary px-4" type="submit" name="add_to_cart_btn"> <i class="fa fa-shopping-cart"></i> Add to Cart</button>
                            <!-- <button class="btn btn-danger px-4" disabled> <i class="fa fa-heart"></i> Wishlist</button>  -->
                        </form>
                    </div>
                </div>

                <hr>
                <h5>Description:</h5>
                <p><?= $product['description']; ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Related Products (Same Category) -->
<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Related Products</h4>
                <div class="owl-carousel">
                    <?php
                    $cat_id = $product['category_id'];
                    $related_q = "SELECT * FROM products WHERE category_id = '$cat_id' AND id != '".$product['id']."' LIMIT 4";
                    $related_stmt = $pdo->query($related_q);
                    if($related_stmt->rowCount()>0){
                        foreach($related_stmt as $ritem){
                             ?>
                                <div class="col-md-3 mb-3">
                                    <div class="card shadow-sm h-100">
                                        <a href="product-details.php?slug=<?= $ritem['slug']; ?>">
                                            <img src="assets/images/<?= $ritem['image']; ?>" class="w-100 product-img pt-2" style="height:150px;">
                                        </a>
                                        <div class="card-body text-center">
                                            <h6><?= $ritem['name']; ?></h6>
                                            <span class="text-success fw-bold">&#8377;<?= $ritem['selling_price']; ?></span>
                                        </div>
                                    </div>
                                </div>
                             <?php
                        }
                    } else {
                        echo "<p>No related products found.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Simple JS for quantity increment/decrement
    // Since input is disabled, we need to update a hidden input or remove disabled on submit?
    // Actually, disabled inputs are NOT sent in POST.
    // So I added a hidden input `prod_qty_hidden` to send the value, or I should use `readonly` instead of `disabled`.
    // I'll check "assets/js/custom.js" or inline script.
    
    // I'll add inline script here for simplicity or creates assets/js/custom.js
    
    document.addEventListener('DOMContentLoaded', function() {
        const incrementBtns = document.querySelectorAll('.increment-btn');
        const decrementBtns = document.querySelectorAll('.decrement-btn');

        incrementBtns.forEach(btn => {
            btn.addEventListener('click', function(e){
                e.preventDefault();
                let parent = this.closest('.input-group');
                let inp = parent.querySelector('.input-qty');
                let hiddenInp = parent.querySelector('.input-qty-hidden');
                let val = parseInt(inp.value);
                val = isNaN(val) ? 0 : val;
                if(val < 10){
                    val++;
                    inp.value = val;
                    hiddenInp.value = val;
                }
            });
        });

        decrementBtns.forEach(btn => {
            btn.addEventListener('click', function(e){
                e.preventDefault();
                let parent = this.closest('.input-group');
                let inp = parent.querySelector('.input-qty');
                let hiddenInp = parent.querySelector('.input-qty-hidden');
                let val = parseInt(inp.value);
                val = isNaN(val) ? 0 : val;
                if(val > 1){
                    val--;
                    inp.value = val;
                    hiddenInp.value = val;
                }
            });
        });
    });
</script>

<?php include('includes/footer.php'); ?>
