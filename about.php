<?php 
session_start();
include('config/db.php'); 
include('includes/header.php'); 

?>

<div class="py-5 bg-light">
    <div class="container">
        <div class="row">
             <div class="col-md-12">
                 <h4 class="mb-4">About Us</h4>
                 <div class="card shadow">
                     <div class="card-body">
                         <h5 class="fw-bold">Company Introduction</h5>
                         <p>
                             Welcome to Laptop Store, your number one source for all things laptops and accessories. We're dedicated to giving you the very best of computer hardware, with a focus on dependability, customer service, and uniqueness.
                         </p>
                         <h5 class="fw-bold mt-4">Mission & Vision</h5>
                         <p>
                             Founded in 2024, Laptop Store has come a long way from its beginnings. When we first started out, our passion for "Eco-friendly and affordable tech" drove us to do tons of research so that Laptop Store can offer you the world's most advanced laptops. We now serve customers all over the country and are thrilled that we're able to turn our passion into our own website.
                         </p>
                         <h5 class="fw-bold mt-4">Why Choose Us?</h5>
                         <ul>
                             <li>Best prices in the market.</li>
                             <li>24/7 Customer Support.</li>
                             <li>Premium Warranty Services.</li>
                             <li>Fast Home Delivery.</li>
                         </ul>
                     </div>
                 </div>
             </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
