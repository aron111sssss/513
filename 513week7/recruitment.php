<?php
require_once dirname(__FILE__) . '/config/config.php';
$page_title = "Join Our Team - Vinyl Vintage Records";

// 处理简单的表单提交反馈
$success_msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $success_msg = "Application submitted successfully! We will review your resume and get back to you.";
}

include dirname(__FILE__) . '/includes/header.php';
?>

<div class="container text-center py-5">
    <h1 class="display-4 fw-bold mb-3">Join Our Team</h1>
    <p class="lead text-muted mx-auto" style="max-width: 700px;">
        We're always looking for talented individuals who share our passion for vinyl culture and music history. Explore our open positions below.
    </p>
</div>

<section class="positions-section mb-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title text-warning" style="font-weight: 700; letter-spacing: 1px;">OPEN POSITIONS</h2>
            <p class="text-muted">Current opportunities at Vinyl Vintage</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light rounded-circle p-3 me-3 text-primary">
                                <i class="fas fa-compact-disc fa-2x"></i>
                            </div>
                            <div>
                                <h4 class="card-title fw-bold mb-1">Vinyl Curator</h4>
                                <span class="badge bg-warning text-dark">Full-time</span>
                                <span class="text-muted ms-2"><i class="fas fa-map-marker-alt me-1"></i>On-site</span>
                            </div>
                        </div>
                        <p class="card-text text-muted">Inspect, grade, and catalog rare vintage records. You will be the gatekeeper of quality for our collection.</p>
                        
                        <h6 class="fw-bold mt-4">Requirements:</h6>
                        <ul class="text-muted small mb-4">
                            <li><i class="fas fa-check text-success me-2"></i>Deep knowledge of Rock, Jazz, and Blues genres</li>
                            <li><i class="fas fa-check text-success me-2"></i>Experience with Goldmine grading standards</li>
                            <li><i class="fas fa-check text-success me-2"></i>Attention to detail for cataloging</li>
                        </ul>
                        
                        <button class="btn btn-warning w-100 fw-bold text-dark" onclick="document.getElementById('application-form').scrollIntoView({behavior: 'smooth'})">Apply Now</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light rounded-circle p-3 me-3 text-primary">
                                <i class="fas fa-bullhorn fa-2x"></i>
                            </div>
                            <div>
                                <h4 class="card-title fw-bold mb-1">Music Community Manager</h4>
                                <span class="badge bg-warning text-dark">Full-time</span>
                                <span class="text-muted ms-2"><i class="fas fa-laptop me-1"></i>Remote</span>
                            </div>
                        </div>
                        <p class="card-text text-muted">Drive brand awareness and engage with our community of audiophiles through social media and content.</p>
                        
                        <h6 class="fw-bold mt-4">Requirements:</h6>
                        <ul class="text-muted small mb-4">
                            <li><i class="fas fa-check text-success me-2"></i>2+ years social media marketing experience</li>
                            <li><i class="fas fa-check text-success me-2"></i>Passion for music storytelling</li>
                            <li><i class="fas fa-check text-success me-2"></i>Ability to create engaging video content</li>
                        </ul>
                        
                        <button class="btn btn-warning w-100 fw-bold text-dark" onclick="document.getElementById('application-form').scrollIntoView({behavior: 'smooth'})">Apply Now</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light rounded-circle p-3 me-3 text-primary">
                                <i class="fas fa-headset fa-2x"></i>
                            </div>
                            <div>
                                <h4 class="card-title fw-bold mb-1">Customer Support</h4>
                                <span class="badge bg-light text-dark border">Part-time</span>
                                <span class="text-muted ms-2"><i class="fas fa-laptop me-1"></i>Remote</span>
                            </div>
                        </div>
                        <p class="card-text text-muted">Provide exceptional service to our collectors, handling shipping inquiries and product recommendations.</p>
                        
                        <h6 class="fw-bold mt-4">Requirements:</h6>
                        <ul class="text-muted small mb-4">
                            <li><i class="fas fa-check text-success me-2"></i>Excellent written communication skills</li>
                            <li><i class="fas fa-check text-success me-2"></i>Patience and problem-solving ability</li>
                            <li><i class="fas fa-check text-success me-2"></i>Knowledge of vinyl care is a plus</li>
                        </ul>
                        
                        <button class="btn btn-warning w-100 fw-bold text-dark" onclick="document.getElementById('application-form').scrollIntoView({behavior: 'smooth'})">Apply Now</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light rounded-circle p-3 me-3 text-primary">
                                <i class="fas fa-box-open fa-2x"></i>
                            </div>
                            <div>
                                <h4 class="card-title fw-bold mb-1">Fulfillment Specialist</h4>
                                <span class="badge bg-warning text-dark">Full-time</span>
                                <span class="text-muted ms-2"><i class="fas fa-map-marker-alt me-1"></i>On-site</span>
                            </div>
                        </div>
                        <p class="card-text text-muted">Manage inventory organization and ensure records are packaged safely and shipped promptly.</p>
                        
                        <h6 class="fw-bold mt-4">Requirements:</h6>
                        <ul class="text-muted small mb-4">
                            <li><i class="fas fa-check text-success me-2"></i>Strong organizational skills</li>
                            <li><i class="fas fa-check text-success me-2"></i>Ability to lift record crates (up to 30lbs)</li>
                            <li><i class="fas fa-check text-success me-2"></i>Detail-oriented mindset</li>
                        </ul>
                        
                        <button class="btn btn-warning w-100 fw-bold text-dark" onclick="document.getElementById('application-form').scrollIntoView({behavior: 'smooth'})">Apply Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="application-form" class="application-section py-5 bg-light rounded-3 mb-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title text-warning" style="font-weight: 700; letter-spacing: 1px;">JOB APPLICATION</h2>
            <p class="text-muted">Send us your resume</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        
                        <?php if(!empty($success_msg)): ?>
                            <div class="alert alert-success text-center mb-4">
                                <i class="fas fa-check-circle me-2"></i> <?php echo $success_msg; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label for="fullName" class="form-label fw-bold">Full Name *</label>
                                <input type="text" class="form-control bg-light border-0 py-3" id="fullName" name="fullname" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="email" class="form-label fw-bold">Email *</label>
                                    <input type="email" class="form-control bg-light border-0 py-3" id="email" name="email" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="phone" class="form-label fw-bold">Phone *</label>
                                    <input type="tel" class="form-control bg-light border-0 py-3" id="phone" name="phone" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="role" class="form-label fw-bold">Role *</label>
                                <select class="form-select bg-light border-0 py-3" id="role" name="role" required>
                                    <option value="" selected disabled>Select an open role</option>
                                    <option value="curator">Vinyl Curator</option>
                                    <option value="marketing">Music Community Manager</option>
                                    <option value="support">Customer Support</option>
                                    <option value="fulfillment">Fulfillment Specialist</option>
                                    <option value="other">Other / General Application</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Upload Resume *</label>
                                <div class="d-flex align-items-center">
                                    <input type="file" id="resume" name="resume" class="d-none" onchange="document.getElementById('file-name-display').textContent = this.files[0] ? this.files[0].name : 'No file selected'" required>
                                    
                                    <label for="resume" class="btn btn-warning fw-bold text-dark px-4 py-2" style="cursor: pointer;">
                                        <i class="fas fa-upload me-2"></i>Select File
                                    </label>
                                    
                                    <span id="file-name-display" class="ms-3 text-muted fst-italic">No file selected</span>
                                </div>
                                <div class="form-text mt-2">Accepted formats: PDF, DOC, DOCX. Max size 5MB.</div>
                            </div>

                            <div class="mb-4">
                                <label for="coverLetter" class="form-label fw-bold">Cover Letter / Portfolio Link (optional)</label>
                                <textarea class="form-control bg-light border-0" id="coverLetter" name="cover_letter" rows="5" placeholder="Tell us why you are interested in this position..."></textarea>
                            </div>

                            <div class="d-flex gap-3 mt-5">
                                <button type="submit" class="btn btn-warning btn-lg flex-grow-1 fw-bold text-dark">Submit Application</button>
                                <button type="reset" class="btn btn-outline-secondary btn-lg" onclick="document.getElementById('file-name-display').textContent = 'No file selected'">Reset Form</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include dirname(__FILE__) . '/includes/footer.php'; ?>