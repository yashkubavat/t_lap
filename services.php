<?php 
 session_start();
include('config/db.php'); 
include('includes/header.php');
 ?>

<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2>Our Services</h2>
                <div class="bg-primary mx-auto" style="height:4px; width:60px;"></div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100 text-center p-3">
                    <div class="card-body">
                        <i class="fa fa-wrench fa-3x text-primary mb-3"></i>
                        <h4>Laptop Repair</h4>
                        <p>Detailed diagnosis and repair for all laptop brands including motherboard and screen replacement.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100 text-center p-3">
                     <div class="card-body">
                        <i class="fa fa-shield-alt fa-3x text-primary mb-3"></i>
                        <h4>Warranty Support</h4>
                        <p>We provide extended warranty support and handle manufacturer warranty claims for you.</p>
                    </div>
                </div>
            </div>
             <div class="col-md-4 mb-4">
                <div class="card shadow h-100 text-center p-3">
                     <div class="card-body">
                        <i class="fa fa-truck fa-3x text-primary mb-3"></i>
                        <h4>Home Delivery</h4>
                        <p>Fast and secure delivery of your ordered products right to your doorstep.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100 text-center p-3">
                     <div class="card-body">
                        <i class="fa fa-cogs fa-3x text-primary mb-3"></i>
                        <h4>Installation & Setup</h4>
                        <p>Setting up your new personalized workspace with software installation and driver updates.</p>
                    </div>
                </div>
            </div>
             <div class="col-md-4 mb-4">
                <div class="card shadow h-100 text-center p-3">
                     <div class="card-body">
                        <i class="fa fa-mouse fa-3x text-primary mb-3"></i>
                        <h4>Accessories Replacement</h4>
                        <p>Genuine replacement for keyboards, batteries, chargers, and other accessories.</p>
                    </div>
                </div>
            </div>
             <div class="col-md-4 mb-4">
                <div class="card shadow h-100 text-center p-3">
                     <div class="card-body">
                        <i class="fa fa-headset fa-3x text-primary mb-3"></i>
                        <h4>24/7 Support</h4>
                        <p>Our technical team is always available to assist you with any query or issue.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
