<?php
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'error'   => 'not_logged_in',
        'message' => 'Please log in to add items to your favourites.'
    ]);
    exit;
}

// Ensure it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

// Get JSON POST body
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['product_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Product ID is missing.'
    ]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$product_id = (int)$data['product_id'];

try {
    // Check if it already exists
    $stmt = $pdo->prepare("SELECT id FROM favourites WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $exists = $stmt->fetch();
    
    if ($exists) {
        // Remove from favourites
        $del = $pdo->prepare("DELETE FROM favourites WHERE user_id = ? AND product_id = ?");
        $del->execute([$user_id, $product_id]);
        
        echo json_encode([
            'success' => true,
            'action'  => 'removed',
            'message' => 'Item removed from favourites.'
        ]);
    } else {
        // Check if product exists
        $check_prod = $pdo->prepare("SELECT id FROM products WHERE id = ?");
        $check_prod->execute([$product_id]);
        if (!$check_prod->fetch()) {
             echo json_encode([
                'success' => false,
                'message' => 'Product not found.'
            ]);
            exit;
        }

        // Add to favourites
        $ins = $pdo->prepare("INSERT INTO favourites (user_id, product_id) VALUES (?, ?)");
        $ins->execute([$user_id, $product_id]);
        
        echo json_encode([
            'success' => true,
            'action'  => 'added',
            'message' => 'Item added to favourites.'
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error.'
    ]);
}
