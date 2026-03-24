<?php
require_once __DIR__ . '/includes/config.php';

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// Handle Cart Actions
if ($action === 'add') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if ($product_id > 0 && $quantity > 0) {
        $stmt = $pdo->prepare("SELECT id, name, price, stock_quantity, image_url FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if ($product && $product['stock_quantity'] >= $quantity) {
            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $product_id) {
                    $item['quantity'] += $quantity;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $_SESSION['cart'][] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image_url' => $product['image_url'],
                    'quantity' => $quantity
                ];
            }
            header("Location: cart.php?success=1");
            exit;
        }
    }
    header("Location: cart.php?error=1");
    exit;
} elseif ($action === 'remove') {
    $index = isset($_GET['index']) ? (int)$_GET['index'] : -1;
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
    }
    header("Location: cart.php");
    exit;
} elseif ($action === 'update') {
    $quantities = isset($_POST['quantities']) ? $_POST['quantities'] : [];
    foreach ($quantities as $index => $qty) {
        if (isset($_SESSION['cart'][$index])) {
            $qty = (int)$qty;
            if ($qty > 0) {
                $_SESSION['cart'][$index]['quantity'] = $qty;
            } else {
                unset($_SESSION['cart'][$index]);
            }
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
    header("Location: cart.php");
    exit;
}

$cart_items = $_SESSION['cart'];
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.08; // 8% dummy tax
$shipping = $subtotal > 0 ? 15.00 : 0;
$total = $subtotal + $tax + $shipping;
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container py-5">
    <h1 class="display-4 text-center mb-5" style="font-family: 'Playfair Display', serif;">Your Shopping Cart</h1>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success mt-4 text-center" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>Item added to your cart successfully!
        </div>
    <?php endif; ?>
    
    <?php if (empty($cart_items)): ?>
        <div class="text-center py-5 my-5">
            <i class="fa-solid fa-cart-shopping display-1 text-muted opacity-25 mb-4"></i>
            <h2 class="h3 mb-3" style="font-family: 'Playfair Display', serif;">Your cart is empty</h2>
            <p class="text-secondary mb-4">Looks like you haven't added any beautiful arrangements yet.</p>
            <a href="shop.php" class="btn btn-dark btn-lg px-5 rounded-pill">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="row g-5">
            
            <!-- Cart Items -->
            <div class="col-lg-8">
                <form action="cart.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <thead class="bg-light text-secondary small text-uppercase tracking-wide">
                                    <tr>
                                        <th scope="col" class="py-3 ps-4">Product</th>
                                        <th scope="col" class="py-3">Price</th>
                                        <th scope="col" class="py-3">Quantity</th>
                                        <th scope="col" class="py-3 text-end pe-4">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($cart_items as $index => $item): ?>
                                    <?php 
                                        $img_src = BASE_URL . $item['image_url'];
                                        if (strpos(strtolower($item['name']), 'rose') !== false) {
                                            $img_src = BASE_URL . 'assets/images/pink roses.jpg';
                                        } elseif (strpos(strtolower($item['name']), 'mix') !== false || strpos(strtolower($item['name']), 'bouquet') !== false) {
                                            $img_src = BASE_URL . 'assets/images/mix bouquet.jpg';
                                        }
                                    ?>
                                    <tr class="border-bottom">
                                        <td class="py-4 ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="position-relative">
                                                    <a href="cart.php?action=remove&index=<?= $index ?>" class="position-absolute top-0 start-0 translate-middle badge rounded-circle bg-danger text-white p-2 text-decoration-none shadow-sm" title="Remove item">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </a>
                                                    <div class="rounded-3 overflow-hidden bg-light" style="width: 80px; height: 80px;">
                                                        <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='<?= BASE_URL ?>assets/images/mix bouquet.jpg';">
                                                    </div>
                                                </div>
                                                <div>
                                                    <a href="<?= BASE_URL ?>product.php?id=<?= $item['id'] ?>" class="text-decoration-none text-dark fw-bold" style="font-family: 'Playfair Display', serif;">
                                                        <?= htmlspecialchars($item['name']) ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 text-secondary">$<?= number_format($item['price'], 2) ?></td>
                                        <td class="py-4">
                                            <div class="input-group input-group-sm" style="width: 90px;">
                                                <input type="number" name="quantities[<?= $index ?>]" value="<?= $item['quantity'] ?>" min="1" class="form-control text-center">
                                            </div>
                                        </td>
                                        <td class="py-4 text-end pe-4 fw-bold text-success">
                                            $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="shop.php" class="btn btn-outline-dark rounded-pill">
                            <i class="fa-solid fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                        <button type="submit" class="btn btn-outline-secondary rounded-pill">
                            <i class="fa-solid fa-rotate-right me-2"></i>Update Cart
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                    <div class="card-body p-4 p-xl-5">
                        <h2 class="h4 mb-4 pb-3 border-bottom" style="font-family: 'Playfair Display', serif;">Order Summary</h2>
                        
                        <div class="d-flex justify-content-between mb-3 text-secondary">
                            <span>Subtotal</span>
                            <span class="text-dark fw-medium">$<?= number_format($subtotal, 2) ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3 text-secondary">
                            <span>Shipping</span>
                            <span class="text-dark fw-medium">$<?= number_format($shipping, 2) ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-4 pb-4 border-bottom text-secondary">
                            <span>Estimated Tax (8%)</span>
                            <span class="text-dark fw-medium">$<?= number_format($tax, 2) ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-5 fs-4 fw-bold">
                            <span>Total</span>
                            <span class="text-success">$<?= number_format($total, 2) ?></span>
                        </div>
                        
                        <a href="<?= BASE_URL ?>checkout.php" class="btn btn-dark btn-lg w-100 rounded-pill text-uppercase tracking-wide">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
