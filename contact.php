<?php 
session_start();
include('config/db.php');

$msg = "";
if(isset($_POST['submit_contact'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    $query = "INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)";
    $stmt = $pdo->prepare($query);
    if($stmt->execute([':name'=>$name, ':email'=>$email, ':message'=>$message])){
        $msg = "Message sent successfully! We will contact you soon.";
    } else {
        $msg = "Something went wrong. Please try again.";
    }
}

include('includes/header.php'); 
?>

<div class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                 <h4 class="mb-4">Get In Touch</h4>
                 <?php if($msg): ?>
                    <div class="alert alert-success"><?= $msg; ?></div>
                 <?php endif; ?>
                 <div class="card shadow">
                     <div class="card-body">
                         <form action="contact.php" method="POST">
                             <div class="mb-3">
                                 <label>Full Name</label>
                                 <input type="text" name="name" required class="form-control">
                             </div>
                             <div class="mb-3">
                                 <label>Email Address</label>
                                 <input type="email" name="email" required class="form-control">
                             </div>
                             <div class="mb-3">
                                 <label>Message</label>
                                 <textarea name="message" rows="4" required class="form-control"></textarea>
                             </div>
                             <button type="submit" name="submit_contact" class="btn btn-primary w-100">Send Message</button>
                         </form>
                     </div>
                 </div>
            </div>
            <div class="col-md-6">
                <h4 class="mb-4">Contact Information</h4>
                <div class="card shadow mb-3">
                     <div class="card-body">
                         <h5><i class="fa fa-map-marker text-primary"></i> Address</h5>
                         <p>123 Laptop Store St, Rajkot, 360001</p>
                     </div>
                </div>
                 <div class="card shadow mb-3">
                     <div class="card-body">
                         <h5><i class="fa fa-phone text-primary"></i> Phone</h5>
                         <p>+91 7456115579</p>
                     </div>
                </div>
                 <div class="card shadow mb-3">
                     <div class="card-body">
                         <h5><i class="fa fa-envelope text-primary"></i> Email</h5>
                         <p>info@laptopstore.com</p>
                     </div>
                </div>
                 <!-- Google Map Embed -->
                 <div class="card shadow">
                     <div class="card-body p-0">
<iframe 
src="https://www.google.com/maps?q=Rajkot&output=embed"
width="100%" height="250" style="border:0;" loading="lazy">
</iframe>                     </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
