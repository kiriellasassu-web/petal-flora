<?php
require_once __DIR__ . '/includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Fetch user's favourite products
$query = "
    SELECT p.*, c.name as category_name 
    FROM products p 
    JOIN favourites f ON p.id = f.product_id 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE f.user_id = ? 
    ORDER BY f.created_at DESC
";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$products = $stmt->fetchAll();

// Array of favourited product IDs for the button toggle logic
$user_favourites = array_column($products, 'id');
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Page Header -->
<div class="bg-light py-5 text-center border-bottom">
    <div class="container animate-fade-in">
        <h1 class="display-4 text-dark mb-3" style="font-family: 'Playfair Display', serif;">My Favourites</h1>
        <p class="lead text-secondary mx-auto" style="max-width: 600px;">A collection of your most loved floral arrangements.</p>
    </div>
</div>

<section class="py-5">
    <div class="container py-4">
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="fa-regular fa-heart display-1 text-muted mb-4 opacity-50"></i>
                <h2 class="h3" style="font-family: 'Playfair Display', serif;">No favourites yet</h2>
                <p class="text-secondary mt-2">You haven't added any items to your wishlist yet.</p>
                <a href="shop.php" class="btn btn-outline-dark mt-3 rounded-pill px-4">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom text-secondary small">
                <span>Showing <?= count($products) ?> saved items</span>
            </div>
            
            <div class="row g-4">
                <?php foreach($products as $index => $product): ?>
                    <?php 
                        // Image fallback logic
                        $img_src = BASE_URL . $product['image_url'];
                        if (strpos(strtolower($product['name']), 'rose') !== false) {
                            $img_src = BASE_URL . 'assets/images/pink roses.jpg';
                        } elseif (strpos(strtolower($product['name']), 'mix') !== false || strpos(strtolower($product['name']), 'bouquet') !== false) {
                            $img_src = BASE_URL . 'assets/images/mix bouquet.jpg';
                        }
                    ?>
                    <div class="col-md-4 col-lg-3 animate-fade-in" style="animation-delay: <?= ($index % 4) * 0.1 ?>s;">
                        <div class="card h-100 border-0 shadow-sm product-card transition-hover position-relative">
                            <!-- Favourite Button Overlay -->
                            <?php 
                                $is_fav = in_array($product['id'], $user_favourites);
                                $heart_class = $is_fav ? 'fa-solid text-danger' : 'fa-regular text-secondary';
                            ?>
                            <button class="favourite-btn btn btn-light rounded-circle shadow-sm position-absolute" 
                                    style="top: 10px; right: 10px; z-index: 2; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;" 
                                    data-product-id="<?= $product['id'] ?>" title="Remove from Favourites">
                                <i class="fa-heart <?= $heart_class ?> fs-5"></i>
                            </button>
                            
                            <a href="<?= BASE_URL ?>product.php?id=<?= $product['id'] ?>" class="overflow-hidden">
                                <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="card-img-top img-fluid" style="height: 250px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/mix bouquet.jpg';">
                            </a>
                            <div class="card-body d-flex flex-column text-center">
                                <div class="small text-muted text-uppercase tracking-wide mb-1">
                                    <?= htmlspecialchars($product['category_name']) ?>
                                </div>
                                <a href="<?= BASE_URL ?>product.php?id=<?= $product['id'] ?>" class="text-decoration-none">
                                    <h3 class="h6 card-title text-dark mb-2" style="font-family: 'Playfair Display', serif;"><?= htmlspecialchars($product['name']) ?></h3>
                                </a>
                                <div class="mb-3 text-success fw-bold">$<?= number_format($product['price'], 2) ?></div>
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
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
