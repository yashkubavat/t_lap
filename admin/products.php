<?php include('includes/header.php'); 
include('../config/db.php');
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>All Products</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $products = $pdo->query("SELECT * FROM products");
                            if($products->rowCount() > 0){
                                foreach($products as $item){
                                    ?>
                                    <tr>
                                        <td><?= $item['id']; ?></td>
                                        <td><?= $item['name']; ?></td>
                                        <td>
                                            <img src="../assets/images/<?= $item['image']; ?>" width="50px" alt="<?= $item['name']; ?>">
                                        </td>
                                        <td>&#8377;<?= $item['selling_price']; ?></td>
                                        <td><?= $item['qty']; ?></td>
                                        <td><?= $item['status'] == '0'? 'Visible':'Hidden'; ?></td>
                                        <td>
                                            <!-- Edit not implemented in this demo, but link is here -->
                                            <a href="edit-product.php?id=<?= $item['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                            <!-- Delete using form to avoid GET request abuse -->
                                            <form action="code.php" method="POST" class="d-inline">
                                                <input type="hidden" name="product_id" value="<?= $item['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" name="delete_product_btn" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6'>No records found</td></tr>";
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
