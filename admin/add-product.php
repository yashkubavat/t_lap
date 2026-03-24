<?php 
include('includes/header.php'); 
include('../config/db.php');
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Add Product</h4>
                </div>
                <div class="card-body">
                    <form action="code.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label>Select Category</label>
                                <select name="category_id" class="form-select">
                                    <option selected>Select Category</option>
                                    <?php
                                    $categories = $pdo->query("SELECT * FROM categories");
                                    foreach($categories as $item){
                                        echo "<option value='".$item['id']."'>".$item['name']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Slug</label>
                                <input type="text" name="slug" class="form-control" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label>Small Description</label>
                                <textarea name="small_description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Original Price</label>
                                <input type="number" name="original_price" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Selling Price</label>
                                <input type="number" name="selling_price" class="form-control" required>
                            </div>
                             <div class="col-md-12 mb-3">
                                <label>Upload Image</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Quantity</label>
                                <input type="number" name="qty" class="form-control" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Status</label> <br>
                                <input type="checkbox" name="status"> Hidden
                            </div>
                             <div class="col-md-3 mb-3">
                                <label>Trending</label> <br>
                                <input type="checkbox" name="trending"> Yes
                            </div>
                            <div class="col-md-12 mb-3">
                                <button type="submit" class="btn btn-primary" name="add_product_btn">Save Product</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
