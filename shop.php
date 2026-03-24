<?php
require_once __DIR__ . '/includes/config.php';

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

// Base query
$query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if ($category_id > 0) {
    $query .= " AND p.category_id = ?";
    $params[] = $category_id;
}

if ($search !== '') {
    $query .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get all categories for filter
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $cat_stmt->fetchAll();

// Fetch user favourites if logged in
$user_favourites = [];
if (isset($_SESSION['user_id'])) {
    $fav_stmt = $pdo->prepare("SELECT product_id FROM favourites WHERE user_id = ?");
    $fav_stmt->execute([$_SESSION['user_id']]);
    $user_favourites = $fav_stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Page Header -->
<div class="bg-light py-5 text-center border-bottom">
    <div class="container animate-fade-in">
        <h1 class="display-4 text-dark mb-3" style="font-family: 'Playfair Display', serif;">Shop Our Collection</h1>
        <p class="lead text-secondary mx-auto" style="max-width: 600px;">Fresh, elegant arrangements suitable for any occasion.</p>
    </div>
</div>

<section class="py-5">
    <div class="container py-4">
        <div class="row gy-5">
            
            <!-- Sidebar Filters -->
            <div class="col-lg-3 pe-lg-4">
                <aside class="sticky-top" style="top: 100px; z-index: 1;">
                    <div class="mb-4">
                        <form action="shop.php" method="GET">
                            <div class="input-group">
                                <input type="text" name="q" class="form-control" placeholder="Search flowers..." value="<?= htmlspecialchars($search) ?>">
                                <button type="submit" class="btn btn-outline-secondary">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 class="h5 mb-3 border-bottom pb-2" style="font-family: 'Playfair Display', serif;">Categories</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="shop.php" class="text-decoration-none <?= $category_id === 0 ? 'text-success fw-bold' : 'text-secondary' ?>">All Arrangements</a>
                        </li>
                        <?php foreach($categories as $cat): ?>
                            <li class="mb-2">
                                <a href="shop.php?category=<?= $cat['id'] ?>" class="text-decoration-none d-flex justify-content-between <?= $category_id === (int)$cat['id'] ? 'text-success fw-bold' : 'text-secondary' ?>">
                                    <span><?= htmlspecialchars($cat['name']) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </aside>
            </div>
            
            <!-- Product Grid -->
            <div class="col-lg-9">
                <?php if (empty($products)): ?>
                    <div class="text-center py-5">
                        <i class="fa-regular fa-face-frown display-1 text-muted mb-4 opacity-50"></i>
                        <h2 class="h3" style="font-family: 'Playfair Display', serif;">No products found</h2>
                        <p class="text-secondary mt-2">Try adjusting your filters or search term.</p>
                        <a href="shop.php" class="btn btn-outline-dark mt-3 rounded-pill px-4">Clear Filters</a>
                    </div>
                <?php else: ?>
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom text-secondary small">
                        <span>Showing <?= count($products) ?> results</span>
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
                            <div class="col-md-6 col-lg-4 animate-fade-in" style="animation-delay: <?= ($index % 3) * 0.1 ?>s;">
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
            
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
