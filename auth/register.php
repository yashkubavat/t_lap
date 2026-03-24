<?php
session_start();
// We include db checking session start too.
// Note: header.php also includes checking session, but for redirect logic we need it before HTML.
include('../config/db.php');

if(isset($_SESSION['auth'])){
    $_SESSION['message'] = "You are already logged in";
    header('Location: ../index.php');
    exit();
}

if(isset($_POST['register_btn'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if($password == $cpassword){
        // Check email
        $check_email_query = "SELECT email FROM users WHERE email=:email";
        $check_email_stmt = $pdo->prepare($check_email_query);
        $check_email_stmt->bindParam(':email', $email);
        $check_email_stmt->execute();

        if($check_email_stmt->rowCount() > 0){
             $_SESSION['message'] = "Email already registered";
        } else {
            // Insert
            $role = 'customer'; // default role

if(!empty($_POST['admin_key']) && $_POST['admin_key'] === 'ADMIN@123'){
    $role = 'admin';
}
            $hash_password = password_hash($password, PASSWORD_BCRYPT);
$query = "INSERT INTO users (name, email, phone, password, role) 
          VALUES (:name, :email, :phone, :password, :role)";
            $stmt = $pdo->prepare($query);
            $data = [
    ':name' => $name,
    ':email' => $email,
    ':phone' => $phone,
    ':password' => $hash_password,
    ':role' => $role
];

            if($stmt->execute($data)){
                $_SESSION['message'] = "Registered Successfully! Please Login.";
                header('Location: login.php');
                exit();
            } else {
                $_SESSION['message'] = "Something went wrong";
            }
        }
    } else {
        $_SESSION['message'] = "Passwords do not match";
    }
}
?>

<?php include('../includes/header.php'); ?>

<div class="py-5" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <?php if(isset($_SESSION['message'])): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Hey!</strong> <?= $_SESSION['message']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Register</h4>
                    </div>
                    <div class="card-body">
                        <form action="register.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="number" name="phone" class="form-control" placeholder="Enter your phone number" required> 
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="cpassword" class="form-control" placeholder="Confirm password" required>
                            </div>
                            <div class="mb-3">
    <label class="form-label">Admin Secret Key (Only for Admin)</label>
    <input type="text" name="admin_key" class="form-control" placeholder="Enter admin key (optional)">
</div>

                            <button type="submit" name="register_btn" class="btn btn-primary w-100">Register</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <small>Already have an account? <a href="login.php">Login here</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
