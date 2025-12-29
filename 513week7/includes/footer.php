</div> <footer class="text-white mt-5 py-5" style="background: linear-gradient(90deg, #2c3e50 0%, #3498db 100%);">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="fw-bold"><i class="fas fa-record-vinyl me-2"></i>Vinyl Vintage</h5>
                <p class="small opacity-75">Your trusted source for rare and vintage vinyl records. Quality guaranteed since 2024.</p>
            </div>
            <div class="col-lg-2">
                <h6 class="fw-bold mb-3">Shop</h6>
                <ul class="list-unstyled small opacity-75">
                    <li class="mb-2"><a href="<?php echo BASE_PATH; ?>products/index.php" class="text-white text-decoration-none">All Products</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">New Arrivals</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Genres</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-bold mb-3">Support</h6>
                <ul class="list-unstyled small opacity-75">
                    <li class="mb-2"><a href="<?php echo BASE_PATH; ?>contact.php" class="text-white text-decoration-none">Contact Us</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Shipping Policy</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Returns</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-bold mb-3">Stay Connected</h6>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-twitter fa-lg"></i></a>
                </div>
            </div>
        </div>
        <hr class="opacity-25 my-4">
        <div class="text-center small opacity-75">
            &copy; 2024 Vinyl Vintage Records. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if (file_exists(dirname(dirname(__FILE__)) . '/main.js')): ?>
    <script src="<?php echo BASE_PATH; ?>main.js"></script>
<?php endif; ?>

</body>
</html>