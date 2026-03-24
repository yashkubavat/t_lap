<?php
session_start();
include('config/db.php');
include('includes/header.php');
?>

<div class="py-5 bg-dark">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-white display-4 fw-bold">Welcome to Laptop Store</h2>
                <p class="text-white lead">High performance laptops and accessories at the best prices.</p>
                <a href="products.php" class="btn btn-primary btn-lg">Shop Now <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Support Info -->
<div class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <h4><i class="fa fa-truck text-primary"></i> Fast Delivery</h4>
                <p>We deliver within 2-3 days.</p>
            </div>
            <div class="col-md-3">
                <h4><i class="fa fa-check text-primary"></i> Quality Product</h4>
                <p>100% Genuine products.</p>
            </div>
            <div class="col-md-3">
                <h4><i class="fa fa-undo text-primary"></i> Easy Return</h4>
                <p>7 Days return policy.</p>
            </div>
             <div class="col-md-3">
                <h4><i class="fa fa-phone text-primary"></i> 24/7 Support</h4>
                <p>We are always here to help.</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Categories -->
<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4 class="mb-4">Featured Categories</h4>
            </div>
            <?php
            $category_query = "SELECT * FROM categories WHERE popular='1' AND status='0' LIMIT 4";
            $category_stmt = $pdo->prepare($category_query);
            $category_stmt->execute();
            
            if($category_stmt->rowCount() > 0):
                $categories = $category_stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($categories as $item):
            ?>
            <div class="col-md-4 mb-3">
                <a href="products.php?category=<?= $item['slug']; ?>" class="text-decoration-none text-dark">
                    <div class="card shadow">
                        <div class="card-body">
                           <img src="assets/images/<?= $item['image']; ?>" alt="<?= $item['name']; ?>" class="w-100 mb-2" style="height:200px; object-fit:cover; background-color: #eee;">
                           <h4 class="text-center"><?= $item['name']; ?></h4> 
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; else: ?>
                <div class="col-md-12"><p>No Featured Categories found.</p></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4 class="mb-4">Trending Products</h4>
            </div>
             <?php
            $products_query = "SELECT * FROM products WHERE trending='1' AND status='0' LIMIT 4";
            $products_stmt = $pdo->prepare($products_query);
            $products_stmt->execute();
            
            if($products_stmt->rowCount() > 0):
                $products = $products_stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($products as $item):
            ?>
            <div class="col-md-3 mb-3">
                <div class="card shadow h-100">
                    <div class="card-body"> <!-- Link to product details -->
                         <a href="product-details.php?slug=<?= $item['slug']; ?>">
                            <img src="assets/images/<?= $item['image']; ?>" alt="<?= $item['name']; ?>" class="w-100 product-img">
                         </a>
                         <h5 class="text-center mt-3"><?= $item['name']; ?></h5>
                    </div>
                </div>
            </div>
            <?php endforeach; else: ?>
                <div class="col-md-12"><p>No Trending Products found.</p></div>
            <?php endif; ?>
        </div>
         <div class="row">
            <div class="col-md-12 text-end">
                <a href="products.php" class="btn btn-outline-primary">View All Products</a>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
