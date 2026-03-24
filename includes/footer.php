<footer class="footer mt-auto py-5 bg-dark text-white">
  <div class="container">
    <div class="row">
        <div class="col-md-3">
            <h4>Laptop Store</h4>
            <p>
                Your destination for premium laptops, accessories, and top-notch repair services.
            </p>
        </div>
        <div class="col-md-3">
            <h4>Quick Links</h4>
            <ul class="list-unstyled">
                <li><a href="<?= BASE_URL ?>index.php" class="text-white">Home</a></li>
                <li><a href="<?= BASE_URL ?>products.php" class="text-white">Products</a></li>
                <li><a href="<?= BASE_URL ?>about.php" class="text-white">About Us</a></li>
                <li><a href="<?= BASE_URL ?>contact.php" class="text-white">Contact Us</a></li>
            </ul>
        </div>
        <div class="col-md-3">
            <h4>Follow Us</h4>
            <p>
                <a href="#" class="text-white me-2"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white me-2"><i class="fab fa-linkedin"></i></a>
            </p>
        </div>
        <div class="col-md-3">
            <h4>Contact Info</h4>
            <p class="text-white">
                <i class="fa fa-map-marker"></i> 123 Tech Street, City<br>
                <i class="fa fa-phone"></i> +91 1234567890<br>
                <i class="fa fa-envelope"></i> support@laptopstore.com
            </p>
        </div>
    </div>
    <hr>
    <div class="text-center">
        <p class="mb-0">&copy; <?= date('Y'); ?> Laptop Store. All rights reserved. Built with PHP & Bootstrap.</p>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/custom.js"></script>
</body>
</html>
