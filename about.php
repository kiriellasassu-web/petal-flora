<?php
require_once __DIR__ . '/includes/config.php';
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Page Header -->
<div class="bg-light py-5 border-bottom">
    <div class="container animate-fade-in text-center">
        <h1 class="display-4 text-dark mb-3" style="font-family: 'Playfair Display', serif;">About Petal Paradise</h1>
        <p class="lead text-secondary mx-auto" style="max-width: 600px;">Crafting moments of joy and elegance through premium floral arrangements since 2010.</p>
    </div>
</div>

<section class="py-5 mt-4">
    <div class="container">
        <div class="row align-items-center mb-5 pb-5 border-bottom">
            <div class="col-lg-6 mb-4 mb-lg-0 pe-lg-5">
                <div class="rounded-4 overflow-hidden shadow-lg position-relative">
                    <img src="<?= BASE_URL ?>assets/images/mix bouquet.jpg" alt="Our Florist at work" class="img-fluid w-100" style="object-fit: cover; aspect-ratio: 4/3;">
                </div>
            </div>
            <div class="col-lg-6">
                <span class="text-success text-uppercase tracking-wide fw-bold small mb-2 d-block">Our Story</span>
                <h2 class="h1 mb-4 text-dark" style="font-family: 'Playfair Display', serif;">Rooted in Passion</h2>
                <p class="text-secondary mb-3" style="line-height: 1.8;">Petal Paradise began with a simple belief: every flower tells a story. What started as a small local boutique curating bespoke arrangements for the community has blossomed into a premium floral destination.</p>
                <p class="text-secondary mb-4" style="line-height: 1.8;">Our florists carefully handpick fresh, vibrant blossoms directly from sustainable farms. Each bouquet is thoughtfully designed to celebrate life's most precious occasions—from romantic anniversaries to joyous birthday celebrations, or simply to brighten someone's day.</p>
                <a href="<?= BASE_URL ?>shop.php" class="btn btn-dark rounded-pill px-4 py-2 mt-2">Explore Our Collection</a>
            </div>
        </div>
        
        <!-- Reviews Section -->
        <div class="text-center mb-5">
            <h2 class="h1 text-dark" style="font-family: 'Playfair Display', serif;">What Our Clients Say</h2>
            <p class="text-secondary">Read authentic stories and experiences from the Petal Paradise family.</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4 transition-hover text-center">
                    <div class="text-warning mb-3">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="fst-italic text-secondary mb-4">"The roses I ordered for my wife's anniversary were absolutely stunning. They arrived fresh, beautifully packaged, and lasted for over two weeks! Petal Paradise has won my loyalty."</p>
                    <div class="mt-auto">
                        <h5 class="fw-bold mb-0 text-dark" style="font-family: 'Playfair Display', serif;">Michael T.</h5>
                        <small class="text-muted">Verified Customer</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4 transition-hover text-center">
                    <div class="text-warning mb-3">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="fst-italic text-secondary mb-4">"I needed a last-minute arrangement for a corporate event. The team was incredibly accommodating and delivered a breathtaking centerpiece that everyone complimented."</p>
                    <div class="mt-auto">
                        <h5 class="fw-bold mb-0 text-dark" style="font-family: 'Playfair Display', serif;">Sarah L.</h5>
                        <small class="text-muted">Event Coordinator</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4 transition-hover text-center">
                    <div class="text-warning mb-3">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                    <p class="fst-italic text-secondary mb-4">"Beautiful selection and a very easy ordering process. The spring mix bouquet looked exactly like it did in the photos online. The recipient was thrilled!"</p>
                    <div class="mt-auto">
                        <h5 class="fw-bold mb-0 text-dark" style="font-family: 'Playfair Display', serif;">Emily D.</h5>
                        <small class="text-muted">Verified Customer</small>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
</section>

<!-- Leave a Review Form (Static) -->
<section class="py-5 bg-light mb-0">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 animate-fade-in">
                <div class="card border-0 shadow-lg p-md-5 p-4 rounded-4 bg-white">
                    <div class="text-center mb-4">
                        <h3 class="h2 text-dark" style="font-family: 'Playfair Display', serif;">Leave a Review</h3>
                        <p class="text-secondary">We'd love to hear about your experience with our floral arrangements.</p>
                    </div>
                    
                    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_submit'])): ?>
                        <div class="alert alert-success d-flex align-items-center rounded-3 border-0 py-3" role="alert">
                            <i class="fa-solid fa-circle-check fs-4 me-3"></i>
                            <div>Thank you for your review! It has been submitted for moderation and will appear shortly.</div>
                        </div>
                    <?php endif; ?>
                    
                    <form action="about.php#review-form" method="POST" id="review-form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-bold text-uppercase text-secondary">Your Name</label>
                                <input type="text" class="form-control form-control-lg bg-light border-0" id="name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-bold text-uppercase text-secondary">Email Address</label>
                                <input type="email" class="form-control form-control-lg bg-light border-0" id="email" name="email" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase text-secondary d-block">Rating</label>
                                <div class="d-flex gap-2 text-warning fs-4">
                                    <!-- Aesthetically pleasing stars for form -->
                                    <i class="fa-regular fa-star cursor-pointer" style="cursor: pointer;"></i>
                                    <i class="fa-regular fa-star cursor-pointer" style="cursor: pointer;"></i>
                                    <i class="fa-regular fa-star cursor-pointer" style="cursor: pointer;"></i>
                                    <i class="fa-regular fa-star cursor-pointer" style="cursor: pointer;"></i>
                                    <i class="fa-regular fa-star cursor-pointer" style="cursor: pointer;"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label small fw-bold text-uppercase text-secondary">Your Review</label>
                                <textarea class="form-control bg-light border-0" id="message" name="message" rows="4" required></textarea>
                            </div>
                            <div class="col-12 mt-4 text-center">
                                <button type="submit" name="review_submit" class="btn btn-dark rounded-pill px-5 py-3 fw-bold tracking-wide text-uppercase shadow-sm">Submit Review</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
