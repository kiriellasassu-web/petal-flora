<?php
require_once __DIR__ . '/includes/config.php';

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$error = '';
$success = false;
$order_id = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $city = isset($_POST['city']) ? trim($_POST['city']) : '';
    $zip = isset($_POST['zip']) ? trim($_POST['zip']) : '';
    $payment = isset($_POST['payment']) ? $_POST['payment'] : 'cod';
    
    if (empty($name) || empty($email) || empty($address) || empty($city) || empty($zip)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Calculate totals
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $tax = $subtotal * 0.08;
        $shipping = $subtotal > 0 ? 15.00 : 0;
        $total = $subtotal + $tax + $shipping;
        
        $full_address = "$address, $city, $zip";
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        
        try {
            $pdo->beginTransaction();
            
            // Insert Order
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, payment_method, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmt->execute([$user_id, $total, $full_address, $payment]);
            $order_id = $pdo->lastInsertId();
            
            // Insert Order Items and Update Stock
            $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
            $stock_stmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
            
            foreach ($_SESSION['cart'] as $item) {
                $item_stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
                // Basic stock decrease
                $stock_stmt->execute([$item['quantity'], $item['id']]);
            }
            
            $pdo->commit();
            
            // Clear cart
            $_SESSION['cart'] = [];
            $success = true;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'There was a problem processing your order. Please try again.';
        }
    }
}

// Calculate totals for display if not success
if (!$success) {
    $cart_items = $_SESSION['cart'];
    $subtotal = 0;
    foreach ($cart_items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $tax = $subtotal * 0.08;
    $shipping = $subtotal > 0 ? 15.00 : 0;
    $total = $subtotal + $tax + $shipping;
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container py-5">
    <?php if ($success): ?>
        <div class="text-center py-5 mx-auto" style="max-width: 600px;">
            <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 100px; height: 100px;">
                <i class="fa-solid fa-check display-4"></i>
            </div>
            <h1 class="display-5 mb-3" style="font-family: 'Playfair Display', serif;">Order Confirmed!</h1>
            <p class="lead text-secondary mb-2">Thank you for shopping with Petal Paradise.</p>
            <p class="text-secondary mb-5">Your order number is <strong class="text-dark">#<?= str_pad($order_id, 6, '0', STR_PAD_LEFT) ?></strong>. We'll send a confirmation email shortly.</p>
            <a href="<?= BASE_URL ?>shop.php" class="btn btn-dark btn-lg px-5 rounded-pill">Continue Shopping</a>
        </div>
    <?php else: ?>
        
        <h1 class="display-4 text-center mb-5" style="font-family: 'Playfair Display', serif;">Checkout</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center mb-5" role="alert">
                <i class="fa-solid fa-circle-exclamation me-3 fs-4"></i> 
                <div><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>
        
        <div class="row g-5">
            
            <!-- Shipping Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4 p-lg-5">
                        <h2 class="h4 mb-4 pb-3 border-bottom" style="font-family: 'Playfair Display', serif;">Shipping Details</h2>
                        
                        <form action="checkout.php" method="POST" id="checkout-form">
                            <div class="mb-4">
                                <label for="name" class="form-label text-secondary small fw-bold text-uppercase">Full Name *</label>
                                <input type="text" id="name" name="name" class="form-control form-control-lg bg-light border-0" required value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                            </div>
                            
                            <div class="mb-4">
                                <label for="email" class="form-label text-secondary small fw-bold text-uppercase">Email Address *</label>
                                <input type="email" id="email" name="email" class="form-control form-control-lg bg-light border-0" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                            </div>
                            
                            <div class="mb-4">
                                <label for="address" class="form-label text-secondary small fw-bold text-uppercase">Street Address *</label>
                                <input type="text" id="address" name="address" class="form-control form-control-lg bg-light border-0" placeholder="123 Floral Ave, Apt 4B" required value="<?= isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '' ?>">
                            </div>
                            
                            <div class="row g-4 mb-5">
                                <div class="col-md-7">
                                    <label for="city" class="form-label text-secondary small fw-bold text-uppercase">City *</label>
                                    <input type="text" id="city" name="city" class="form-control form-control-lg bg-light border-0" required value="<?= isset($_POST['city']) ? htmlspecialchars($_POST['city']) : '' ?>">
                                </div>
                                <div class="col-md-5">
                                    <label for="zip" class="form-label text-secondary small fw-bold text-uppercase">Zip Code *</label>
                                    <input type="text" id="zip" name="zip" class="form-control form-control-lg bg-light border-0" required value="<?= isset($_POST['zip']) ? htmlspecialchars($_POST['zip']) : '' ?>">
                                </div>
                            </div>
                            
                            <h2 class="h4 mb-4 pb-3 border-bottom" style="font-family: 'Playfair Display', serif;">Payment</h2>
                            
                            <div class="mb-5">
                                <div class="form-check border rounded-3 p-3 mb-3 bg-light cursor-pointer">
                                    <input class="form-check-input ms-1 mt-2" type="radio" name="payment" id="pay_cod" value="cod" checked>
                                    <label class="form-check-label ps-2 w-100 cursor-pointer d-flex align-items-center gap-3" for="pay_cod">
                                        <i class="fa-solid fa-money-bill-wave text-success fs-4"></i>
                                        <span class="fs-5">Cash on Delivery</span>
                                    </label>
                                </div>
                                <div class="form-check border rounded-3 p-3 bg-light opacity-50 cursor-not-allowed">
                                    <input class="form-check-input ms-1 mt-2" type="radio" name="payment" id="pay_card" value="card" disabled>
                                    <label class="form-check-label ps-2 w-100 cursor-not-allowed d-flex align-items-center gap-3" for="pay_card">
                                        <i class="fa-solid fa-credit-card text-secondary fs-4"></i>
                                        <span class="fs-5 text-muted">Credit Card (Coming Soon)</span>
                                    </label>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill py-3 text-uppercase tracking-wide">Place Order</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Context Cart Summary -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                    <div class="card-body p-4 p-lg-5">
                        <h2 class="h4 mb-4 pb-3 border-bottom" style="font-family: 'Playfair Display', serif;">Your Order</h2>
                        
                        <div class="mb-4" style="max-height: 400px; overflow-y: auto;">
                            <?php foreach($cart_items as $item): ?>
                                <?php 
                                    $img_src = BASE_URL . $item['image_url'];
                                    if (strpos(strtolower($item['name']), 'rose') !== false) {
                                        $img_src = BASE_URL . 'assets/images/pink roses.jpg';
                                    } elseif (strpos(strtolower($item['name']), 'mix') !== false || strpos(strtolower($item['name']), 'bouquet') !== false) {
                                        $img_src = BASE_URL . 'assets/images/mix bouquet.jpg';
                                    }
                                ?>
                                <div class="d-flex gap-3 mb-3">
                                    <div class="rounded-3 overflow-hidden bg-light flex-shrink-0" style="width: 70px; height: 70px;">
                                        <img src="<?= $img_src ?>" class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($item['name']) ?>" onerror="this.src='<?= BASE_URL ?>assets/images/mix bouquet.jpg';">
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 text-dark" style="font-family: 'Playfair Display', serif;"><?= htmlspecialchars($item['name']) ?></h6>
                                        <div class="text-secondary small">Qty: <?= $item['quantity'] ?></div>
                                    </div>
                                    <div class="fw-bold text-success">
                                        $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="pt-4 border-top">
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
                            
                            <div class="d-flex justify-content-between fs-4 fw-bold">
                                <span>Total to Pay</span>
                                <span class="text-success">$<?= number_format($total, 2) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
