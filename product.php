<?php
require_once __DIR__ . '/includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    header("Location: shop.php");
    exit;
}

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: shop.php");
    exit;
}

// Fetch related products
$rel_stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
$rel_stmt->execute([$product['category_id'], $id]);
$related_products = $rel_stmt->fetchAll();

// Fetch user favourites if logged in
$user_favourites = [];
if (isset($_SESSION['user_id'])) {
    $fav_stmt = $pdo->prepare("SELECT product_id FROM favourites WHERE user_id = ?");
    $fav_stmt->execute([$_SESSION['user_id']]);
    $user_favourites = $fav_stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Image fallback
$img_src = BASE_URL . $product['image_url'];
if (strpos(strtolower($product['name']), 'rose') !== false) {
    $img_src = BASE_URL . 'assets/images/pink roses.jpg';
} elseif (strpos(strtolower($product['name']), 'mix') !== false || strpos(strtolower($product['name']), 'bouquet') !== false) {
    $img_src = BASE_URL . 'assets/images/mix bouquet.jpg';
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container py-5">
    
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-decoration-none text-secondary">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>shop.php" class="text-decoration-none text-secondary">Shop</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>shop.php?category=<?= $product['category_id'] ?>" class="text-decoration-none text-secondary"><?= htmlspecialchars($product['category_name']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row align-items-start gy-5 mb-5 pb-5 border-bottom">
        
        <!-- Product Image -->
        <div class="col-lg-6 animate-fade-in">
            <div class="rounded-4 overflow-hidden shadow-sm">
                <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid w-100" style="object-fit: cover; max-height: 600px;" onerror="this.src='<?= BASE_URL ?>assets/images/mix bouquet.jpg';">
            </div>
        </div>
        
        <!-- Product Info -->
        <div class="col-lg-6 ps-lg-5 animate-fade-in" style="animation-delay: 0.2s;">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h1 class="display-5 mb-0" style="font-family: 'Playfair Display', serif;"><?= htmlspecialchars($product['name']) ?></h1>
                <?php 
                    $is_fav = in_array($product['id'], $user_favourites);
                    $heart_class = $is_fav ? 'fa-solid text-danger' : 'fa-regular text-secondary';
                ?>
                <button class="favourite-btn btn btn-light rounded-circle shadow-sm ms-3 mt-2" 
                        style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;" 
                        data-product-id="<?= $product['id'] ?>" title="Add to Favourites">
                    <i class="fa-heart <?= $heart_class ?> fs-4"></i>
                </button>
            </div>
            <div class="fs-2 text-success fw-bold mb-4">
                $<?= number_format($product['price'], 2) ?>
            </div>
            
            <div class="text-secondary lead mb-4" style="line-height: 1.8;">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </div>
            
            <?php if ($product['stock_quantity'] > 0): ?>
                <div class="d-flex align-items-center text-success fw-bold mb-4 gap-2">
                    <i class="fa-solid fa-check-circle"></i> In Stock (<?= $product['stock_quantity'] ?> available)
                </div>
                
                <form action="<?= BASE_URL ?>cart.php" method="POST" class="bg-light p-4 rounded-4 border">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    
                    <div class="row g-3 align-items-end">
                        <div class="col-sm-4">
                            <label for="quantity" class="form-label text-secondary fw-bold small text-uppercase">Quantity</label>
                            <input type="number" id="quantity" name="quantity" class="form-control form-control-lg" value="1" min="1" max="<?= $product['stock_quantity'] ?>">
                        </div>
                        <div class="col-sm-8">
                            <button type="submit" class="btn btn-dark btn-lg w-100 text-uppercase tracking-wide">
                                Add to Cart <i class="fa-solid fa-bag-shopping ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            <?php else: ?>
                <div class="d-flex align-items-center text-danger fw-bold mb-4 gap-2">
                    <i class="fa-solid fa-xmark-circle"></i> Out of Stock
                </div>
                <button class="btn btn-secondary btn-lg w-100 text-uppercase tracking-wide opacity-50 pe-none" disabled>Out of Stock</button>
            <?php endif; ?>
            
            <div class="mt-5 pt-4 border-top">
                <div class="d-flex gap-2 text-secondary small">
                    <strong>Category:</strong> 
                    <a href="shop.php?category=<?= $product['category_id'] ?>" class="text-success text-decoration-none fw-bold"><?= htmlspecialchars($product['category_name']) ?></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
    <div class="mt-5">
        <h2 class="text-center mb-5" style="font-family: 'Playfair Display', serif;">You May Also Like</h2>
        <div class="row g-4">
            <?php foreach($related_products as $index => $rel_prod): ?>
                <?php 
                    $rel_img_src = BASE_URL . $rel_prod['image_url'];
                    if (strpos(strtolower($rel_prod['name']), 'rose') !== false) {
                        $rel_img_src = BASE_URL . 'assets/images/pink roses.jpg';
                    } elseif (strpos(strtolower($rel_prod['name']), 'mix') !== false || strpos(strtolower($rel_prod['name']), 'bouquet') !== false) {
                        $rel_img_src = BASE_URL . 'assets/images/mix bouquet.jpg';
                    }
                ?>
                <div class="col-md-6 col-lg-3 animate-fade-in" style="animation-delay: <?= $index * 0.1 ?>s;">
                    <div class="card h-100 border-0 shadow-sm transition-hover position-relative">
                        <!-- Favourite Button Overlay -->
                        <?php 
                            $is_fav_rel = in_array($rel_prod['id'], $user_favourites);
                            $rel_heart_class = $is_fav_rel ? 'fa-solid text-danger' : 'fa-regular text-secondary';
                        ?>
                        <button class="favourite-btn btn btn-light rounded-circle shadow-sm position-absolute" 
                                style="top: 10px; right: 10px; z-index: 2; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;" 
                                data-product-id="<?= $rel_prod['id'] ?>" title="Add to Favourites">
                            <i class="fa-heart <?= $rel_heart_class ?> fs-5"></i>
                        </button>
                        
                        <a href="<?= BASE_URL ?>product.php?id=<?= $rel_prod['id'] ?>" class="overflow-hidden">
                            <img src="<?= $rel_img_src ?>" alt="<?= htmlspecialchars($rel_prod['name']) ?>" class="card-img-top img-fluid" style="height: 250px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/mix bouquet.jpg';">
                        </a>
                        <div class="card-body text-center">
                            <a href="<?= BASE_URL ?>product.php?id=<?= $rel_prod['id'] ?>" class="text-decoration-none">
                                <h3 class="h6 card-title text-dark mb-2" style="font-family: 'Playfair Display', serif;"><?= htmlspecialchars($rel_prod['name']) ?></h3>
                            </a>
                            <div class="text-success fw-bold">$<?= number_format($rel_prod['price'], 2) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
