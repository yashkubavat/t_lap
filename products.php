<?php
session_start();
include('config/db.php');

$category_slug = isset($_GET['category']) ? $_GET['category'] : '';
$min_price = isset($_GET['min']) ? $_GET['min'] : '';
$max_price = isset($_GET['max']) ? $_GET['max'] : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

include('includes/header.php');
?>

<div class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                
                <!-- Search -->
                <div class="card shadow mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Search</h5>
                    </div>
                    <div class="card-body">
                        <form action="products.php" method="GET">
                            <?php if($category_slug) { echo '<input type="hidden" name="category" value="'.$category_slug.'">'; } ?>
                             <?php if($min_price) { echo '<input type="hidden" name="min" value="'.$min_price.'">'; } ?>
                             <?php if($max_price) { echo '<input type="hidden" name="max" value="'.$max_price.'">'; } ?>
                             <?php if($sort_by) { echo '<input type="hidden" name="sort" value="'.$sort_by.'">'; } ?>
                            <div class="input-group">
                                <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" class="form-control" placeholder="Search...">
                                <button type="submit" class="btn btn-outline-secondary"><i class="fa fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Price Filter -->
                <div class="card shadow mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Price Range</h5>
                    </div>
                    <div class="card-body">
                        <form action="products.php" method="GET">
                            <?php if($category_slug) { echo '<input type="hidden" name="category" value="'.$category_slug.'">'; } ?>
                            <?php if($search) { echo '<input type="hidden" name="search" value="'.$search.'">'; } ?>
                            <?php if($sort_by) { echo '<input type="hidden" name="sort" value="'.$sort_by.'">'; } ?>
                            
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label">Min</label>
                                    <input type="number" name="min" value="<?= $min_price ?>" class="form-control" placeholder="&#8377;0">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Max</label>
                                    <input type="number" name="max" value="<?= $max_price ?>" class="form-control" placeholder="&#8377;1000000">
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="submit" class="btn btn-primary w-100 btn-sm">Filter</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Categories -->
                <div class="card shadow mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Categories</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="products.php" class="text-dark text-decoration-none fw-bold">All Products</a>
                            </li>
                            <?php
                            $cat_query = "SELECT * FROM categories WHERE status='0'";
                            $cat_run = $pdo->query($cat_query);
                            if($cat_run->rowCount() > 0){
                                foreach($cat_run as $citem){
                                    $active = ($category_slug == $citem['slug']) ? 'active bg-light' : '';
                                    echo '<li class="list-group-item '.$active.'">
                                            <a href="products.php?category='.$citem['slug'].'" class="text-dark text-decoration-none">'.$citem['name'].'</a>
                                          </li>';
                                }
                            } else {
                                echo '<li class="list-group-item">No Categories</li>';
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-md-9">
                <div class="card shadow">
                    <div class="card-body">
                        <div class="row align-items-center mb-3">
                            <div class="col-md-6">
                                <h4 class="mb-0">
                                    <?php 
                                    if($category_slug) {
                                        // Get Cat Name
                                        $cat_n_stmt = $pdo->prepare("SELECT name FROM categories WHERE slug=:slug");
                                        $cat_n_stmt->execute([':slug' => $category_slug]);
                                        if($cat_n_stmt->rowCount() > 0) echo $cat_n_stmt->fetch()['name']; else echo "Products";
                                    } else {
                                        echo "All Products";
                                    }
                                    ?>
                                </h4>
                            </div>
                            <div class="col-md-6">
                                <form action="products.php" method="GET" class="float-md-end">
                                    <?php if($category_slug) { echo '<input type="hidden" name="category" value="'.$category_slug.'">'; } ?>
                                    <?php if($search) { echo '<input type="hidden" name="search" value="'.$search.'">'; } ?>
                                    <?php if($min_price) { echo '<input type="hidden" name="min" value="'.$min_price.'">'; } ?>
                                    <?php if($max_price) { echo '<input type="hidden" name="max" value="'.$max_price.'">'; } ?>
                                    
                                    <div class="input-group" style="width: 200px;">
                                        <label class="input-group-text">Sort</label>
                                        <select name="sort" class="form-select" onchange="this.form.submit()">
                                            <option value="new" <?= $sort_by == 'new' ? 'selected':'' ?>>Newest</option>
                                            <option value="price_low" <?= $sort_by == 'price_low' ? 'selected':'' ?>>Price: Low-High</option>
                                            <option value="price_high" <?= $sort_by == 'price_high' ? 'selected':'' ?>>Price: High-Low</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <?php
                            $query = "SELECT * FROM products WHERE status='0'";
                            $params = [];

                            // Filter: Category
                            if($category_slug){
                                $cid_stmt = $pdo->prepare("SELECT id FROM categories WHERE slug=:slug");
                                $cid_stmt->execute([':slug' => $category_slug]);
                                if($cid_stmt->rowCount() > 0){
                                    $cid = $cid_stmt->fetch()['id'];
                                    $query .= " AND category_id = :cid";
                                    $params[':cid'] = $cid;
                                } else {
                                     $query .= " AND category_id = 0"; 
                                }
                            }
                            
                            // Filter: Search
                            if($search){
                                $query .= "AND name LIKE :search OR small_description LIKE :search
                                OR description LIKE :search";
                                $params[':search'] = "%$search%";
                            }

                            // Filter: Price
                            if($min_price != ''){
                                $query .= " AND selling_price >= :min";
                                $params[':min'] = $min_price;
                            }
                            if($max_price != ''){
                                $query .= " AND selling_price <= :max";
                                $params[':max'] = $max_price;
                            }

                            // Sort Order
                            if($sort_by == 'price_low'){
                                $query .= " ORDER BY selling_price ASC";
                            } elseif($sort_by == 'price_high'){
                                $query .= " ORDER BY selling_price DESC";
                            } else {
                                $query .= " ORDER BY created_at DESC"; // Default new
                            }

                            $stmt = $pdo->prepare($query);
                            $stmt->execute($params);

                            if($stmt->rowCount() > 0){
                                foreach($stmt as $item){
                                    ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100 border-0 shadow-sm product-card">
                                            <a href="product-details.php?slug=<?= $item['slug']; ?>">
                                                <img src="assets/images/<?= $item['image']; ?>" class="w-100 product-img" alt="<?= $item['name']; ?>">
                                            </a>
                                            <div class="card-body text-center">
                                                <h5 class="fw-bold text-truncate" title="<?= $item['name']; ?>"><?= $item['name']; ?></h5>
                                                <div class="mb-2">
                                                     <span class="text-muted text-decoration-line-through me-2">&#8377;<?= $item['original_price']; ?></span>
                                                     <span class="fw-bold text-success fs-5">&#8377;<?= $item['selling_price']; ?></span>
                                                </div>
                                                <div class="d-grid gap-2">
                                                    <a href="product-details.php?slug=<?= $item['slug']; ?>" class="btn btn-outline-primary btn-sm">View</a>
                                                    
                                                    <!-- Optional Add to Cart directly (using form to avoid JS complex) -->
                                                    <form action="functions/handle_cart.php" method="POST">
                                                        <input type="hidden" name="product_id" value="<?= $item['id']; ?>">
                                                        <input type="hidden" name="prod_qty" value="1">
                                                        <button type="submit" name="add_to_cart_btn" class="btn btn-primary btn-sm w-100">Add to Cart</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<div class="col-md-12"><div class="alert alert-info py-5 text-center">No products found matching your criteria.</div></div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
