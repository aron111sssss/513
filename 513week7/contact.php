<?php
require_once dirname(__FILE__) . '/config/config.php';
$page_title = "Contact - Vinyl Vintage Records";
include dirname(__FILE__) . '/includes/header.php';
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <h1>Contact Us</h1>
        
        <div class="row">
            <div class="col-md-6">
                <h3>Get in Touch</h3>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
            <div class="col-md-6">
                <h3>Store Information</h3>
                <div class="mb-3">
                    <strong><i class="fas fa-map-marker-alt"></i> Address:</strong><br>
                    123 Music Street<br>
                    Melody City, MC 12345
                </div>
                <div class="mb-3">
                    <strong><i class="fas fa-phone"></i> Phone:</strong><br>
                    +1 (555) 123-4567
                </div>
                <div class="mb-3">
                    <strong><i class="fas fa-envelope"></i> Email:</strong><br>
                    support@vinylvintage.com
                </div>
                <div class="mb-3">
                    <strong><i class="fas fa-clock"></i> Hours:</strong><br>
                    Monday-Friday: 9AM-6PM<br>
                    Saturday: 10AM-4PM<br>
                    Sunday: Closed
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__FILE__) . '/includes/footer.php'; ?>