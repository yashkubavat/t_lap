<?php
// Ensure session is started in config/db.php, but it's good practice to check or just require db.php before this file if not already.
// However, db.php is usually included in the main page.
// We will assume db.php is included in the parent file.
$cartCount = 0;

if (isset($_SESSION['auth'])) {
    // Logged-in user → count from database
    $user_id = $_SESSION['auth_user']['user_id'];

    $cartQuery = $pdo->prepare("SELECT SUM(prod_qty) AS total FROM carts WHERE user_id = :user_id");
    $cartQuery->execute([':user_id' => $user_id]);
    $result = $cartQuery->fetch(PDO::FETCH_ASSOC);

    $cartCount = $result['total'] ?? 0;

} else {
    // Guest user → count from session
    if (isset($_SESSION['cart'])) {
        $cartCount = array_sum($_SESSION['cart']); // quantity-based
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laptop Store</title>
    <!-- Use dynamic base url for assets -->
    <link href="<?= BASE_URL ?>assets/css/bootstrap.min.css" rel="stylesheet"> 
    <!-- Fallback to CDN if local not present (Optional, but user said Clean UI and I created assets/css/style.css, but not bootstrap.min.css. I should use CDN for bootstrap in the link if I didn't download it) -->
    <!-- Re-writing to use CDN for Bootstrap as I haven't downloaded the file -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Navbar tweaks */
        .navbar-brand { font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow stuck-top">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>index.php">LAPTOP<span class="text-primary">STORE</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="<?= BASE_URL ?>index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= BASE_URL ?>products.php">Products</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>services.php">Services</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>about.php">About</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>contact.php">Contact</a>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>cart/cart.php"><i class="fa fa-shopping-cart"></i> Cart 
            <?php 
                if(isset($_SESSION['auth'])) {
                    echo '<span class="badge bg-secondary">'. $cartCount .'</span>';
                } else {
                    echo '<span class="badge bg-secondary">0</span>';
                }
            ?>
            </a>
        </li>
        <?php if(isset($_SESSION['auth'])): ?>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?= $_SESSION['auth_user']['name']; ?>
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>profile.php">Profile</a></li>
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>logout.php">Logout</a></li>
                </ul>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="<?= BASE_URL ?>auth/login.php">Login</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= BASE_URL ?>auth/register.php">Register</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
