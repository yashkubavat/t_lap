<?php 
include('includes/header.php'); 
include('../config/db.php');
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <?php
            if(isset($_GET['id']))
            {
                $id = $_GET['id'];
                $query = "SELECT * FROM products WHERE id='$id' ";
                $query_run = $pdo->query($query);
                
                if($query_run->rowCount() > 0)
                {
                    $data = $query_run->fetch();
                    ?>
                    <div class="card">
                        <div class="card-header">
                            <h4>Edit Product
                                <a href="products.php" class="btn btn-primary float-end">Back</a>
                            </h4>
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
                                                ?>
                                                <option value="<?= $item['id']; ?>" <?= $data['category_id'] == $item['id'] ? 'selected':'' ?> >
                                                    <?= $item['name']; ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <input type="hidden" name="product_id" value="<?= $data['id']; ?>">
                                    <div class="col-md-6 mb-3">
                                        <label>Name</label>
                                        <input type="text" name="name" value="<?= $data['name']; ?>" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Slug</label>
                                        <input type="text" name="slug" value="<?= $data['slug']; ?>" class="form-control" required>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label>Small Description</label>
                                        <textarea name="small_description" class="form-control" rows="3"><?= $data['small_description']; ?></textarea>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label>Description</label>
                                        <textarea name="description" class="form-control" rows="3"><?= $data['description']; ?></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Original Price</label>
                                        <input type="number" name="original_price" value="<?= $data['original_price']; ?>" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Selling Price</label>
                                        <input type="number" name="selling_price" value="<?= $data['selling_price']; ?>" class="form-control" required>
                                    </div>
                                     <div class="col-md-12 mb-3">
                                        <label>Upload Image</label>
                                        <input type="file" name="image" class="form-control">
                                        <label>Current Image:</label>
                                        <input type="hidden" name="old_image" value="<?= $data['image']; ?>">
                                        <img src="../assets/images/<?= $data['image']; ?>" height="50px" width="50px" alt="">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Quantity</label>
                                        <input type="number" name="qty" value="<?= $data['qty']; ?>" class="form-control" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label>Status</label> <br>
                                        <input type="checkbox" name="status" <?= $data['status'] == '1' ? 'checked':'' ?>> Hidden
                                    </div>
                                     <div class="col-md-3 mb-3">
                                        <label>Trending</label> <br>
                                        <input type="checkbox" name="trending" <?= $data['trending'] == '1' ? 'checked':'' ?>> Yes
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <button type="submit" class="btn btn-primary" name="update_product_btn">Update Product</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php
                }
                else
                {
                    echo "Product Not Found for given ID";
                }
            }
            else
            {
                echo "ID missing from url";
            }
            ?>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
