<?php
require_once __DIR__ . '/includes/config.php';

// Fetch some featured products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 4");
$featured_products = $stmt->fetchAll();

// Fetch categories for the homepage highlight
$cat_stmt = $pdo->query("SELECT * FROM categories LIMIT 3");
$highlight_categories = $cat_stmt->fetchAll();

// Fetch user favourites if logged in
$user_favourites = [];
if (isset($_SESSION['user_id'])) {
    $fav_stmt = $pdo->prepare("SELECT product_id FROM favourites WHERE user_id = ?");
    $fav_stmt->execute([$_SESSION['user_id']]);
    $user_favourites = $fav_stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Hero Section -->
<section class="position-relative d-flex align-items-center animate-fade-in" style="min-height: 80vh; background: url('<?= BASE_URL ?>assets/images/pastel bloosm.jpeg') center/cover no-repeat;">
    <!-- Overlay for better text readability -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(255, 255, 255, 0.4);"></div>
    
    <div class="container position-relative z-1">
        <div class="row">
            <div class="col-lg-6 col-md-8 mx-auto mx-lg-0 text-center text-lg-start">
                <h1 class="display-3 mb-4" style="font-family: 'Playfair Display', serif; font-weight: 700; color: #2c3e2e; text-shadow: 2px 2px 8px rgba(255,255,255,0.7);">Where Every Bloom Tells a Story</h1>
                <p class="lead mb-5" style="color: #4a5c4c; font-weight: 500;">Discover our artisanal collection of fresh, hand-tied arrangements for life's most beautiful moments.</p>
                <a href="<?= BASE_URL ?>shop.php" class="btn btn-dark btn-lg px-5 rounded-pill shadow-sm">Shop The Collection</a>
            </div>
        </div>
    </div>
</section>

<!-- Our Categories -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-5 mb-3" style="font-family: 'Playfair Display', serif; color: #2c3e2e;">Shop by Category</h2>
            <p class="text-secondary lead mx-auto" style="max-width: 600px;">Find the perfect arrangement tailored for your specific needs.</p>
        </div>
        
        <div class="row g-4">
            <?php foreach($highlight_categories as $index => $category): ?>
                <div class="col-md-4 animate-fade-in" style="animation-delay: <?= $index * 0.1 ?>s;">
                    <a href="<?= BASE_URL ?>shop.php?category=<?= $category['id'] ?>" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm transition-hover">
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(135deg, #e6efe9, #fdfbf7);">
                                <i class="fa-solid fa-leaf text-success opacity-50 display-1"></i>
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="h4 card-title text-dark" style="font-family: 'Playfair Display', serif;"><?= htmlspecialchars($category['name']) ?></h3>
                                <p class="card-text text-secondary"><?= htmlspecialchars($category['description']) ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-end mb-5 border-bottom pb-3">
            <div>
                <h2 class="display-5 mb-2" style="font-family: 'Playfair Display', serif; color: #2c3e2e;">New Arrivals</h2>
                <p class="text-secondary mb-0">Fresh from the garden to your vase.</p>
            </div>
            <a href="<?= BASE_URL ?>shop.php" class="btn btn-outline-dark rounded-pill px-4">View All</a>
        </div>
        
        <div class="row g-4">
            <?php foreach($featured_products as $index => $product): ?>
                <?php 
                    // Use local images if they match name vaguely or just pick one as a fallback
                    $img_src = BASE_URL . $product['image_url'];
                    if (strpos(strtolower($product['name']), 'rose') !== false) {
                        $img_src = BASE_URL . 'assets/images/pink roses.jpg';
                    } elseif (strpos(strtolower($product['name']), 'mix') !== false || strpos(strtolower($product['name']), 'bouquet') !== false) {
                        $img_src = BASE_URL . 'assets/images/mix bouquet.jpg';
                    }
                ?>
                <div class="col-lg-3 col-md-6 animate-fade-in" style="animation-delay: <?= $index * 0.1 ?>s;">
                    <div class="card h-100 border-0 shadow-sm product-card transition-hover position-relative">
                        <!-- Favourite Button Overlay -->
                        <?php 
                            $is_fav = in_array($product['id'], $user_favourites);
                            $heart_class = $is_fav ? 'fa-solid text-danger' : 'fa-regular text-secondary';
                        ?>
                        <button class="favourite-btn btn btn-light rounded-circle shadow-sm position-absolute" 
                                style="top: 10px; right: 10px; z-index: 2; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;" 
                                data-product-id="<?= $product['id'] ?>" title="Add to Favourites">
                            <i class="fa-heart <?= $heart_class ?> fs-5"></i>
                        </button>
                        
                        <a href="<?= BASE_URL ?>product.php?id=<?= $product['id'] ?>" class="overflow-hidden">
                            <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="card-img-top img-fluid" style="height: 300px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/mix bouquet.jpg';">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <a href="<?= BASE_URL ?>product.php?id=<?= $product['id'] ?>" class="text-decoration-none">
                                <h3 class="h5 card-title text-dark" style="font-family: 'Playfair Display', serif;"><?= htmlspecialchars($product['name']) ?></h3>
                            </a>
                            <div class="mb-3 text-success fw-bold fs-5">$<?= number_format($product['price'], 2) ?></div>
                            <form action="<?= BASE_URL ?>cart.php" method="POST" class="mt-auto">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-outline-dark w-100 rounded-pill">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Brand Values -->
<section class="py-5 bg-light border-top">
    <div class="container py-4">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 text-center">
                <div class="mb-4">
                    <i class="fa-solid fa-leaf text-success" style="font-size: 3rem;"></i>
                </div>
                <h3 class="h4" style="font-family: 'Playfair Display', serif;">Farm Fresh</h3>
                <p class="text-secondary">Sourced directly from sustainable local farms for maximum longevity.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-4">
                    <i class="fa-solid fa-truck-fast text-success" style="font-size: 3rem;"></i>
                </div>
                <h3 class="h4" style="font-family: 'Playfair Display', serif;">Same Day Delivery</h3>
                <p class="text-secondary">Order before 2 PM for reliable same-day delivery in selected areas.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-4">
                    <i class="fa-solid fa-gift text-success" style="font-size: 3rem;"></i>
                </div>
                <h3 class="h4" style="font-family: 'Playfair Display', serif;">Artisanal Design</h3>
                <p class="text-secondary">Each arrangement is hand-tied by our master florists.</p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
