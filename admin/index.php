<?php include('includes/header.php'); ?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Dashboard</h2>
            <div class="row mt-4">
                 <div class="col-md-3 mb-3">
                     <div class="card bg-primary text-white text-center p-3">
                         <h4>Products</h4>
                         <h3>
                             <?php
                             // We need to fetch DB, so include config/db.php? 
                             // header included it? Header includes session_start, but not db connection if header was included via index.php? 
                             // header.php didn't include db.php explicitly in previous step, I only checked session.
                             // I should include db.php here.
                             include('../config/db.php');
                             echo $pdo->query("SELECT count(*) FROM products")->fetchColumn();
                             ?>
                         </h3>
                     </div> 
                 </div>
                 <div class="col-md-3 mb-3">
                     <div class="card bg-success text-white text-center p-3">
                         <h4>Categories</h4>
                         <h3>
                             <?= $pdo->query("SELECT count(*) FROM categories")->fetchColumn(); ?>
                         </h3>
                     </div>
                 </div>
                 <div class="col-md-3 mb-3">
                     <div class="card bg-warning text-white text-center p-3">
                         <h4>Orders</h4>
                          <h3>
                             <?= $pdo->query("SELECT count(*) FROM orders")->fetchColumn(); ?>
                         </h3>
                     </div>
                 </div>
                 <div class="col-md-3 mb-3">
                     <div class="card bg-info text-white text-center p-3">
                         <h4>Users</h4>
                          <h3>
                             <?= $pdo->query("SELECT count(*) FROM users")->fetchColumn(); ?>
                         </h3>
                     </div>
                 </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
