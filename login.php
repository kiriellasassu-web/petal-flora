<?php
require_once __DIR__ . '/includes/config.php';

// If already logged in, redirect to shop
if (isset($_SESSION['user_id'])) {
    header("Location: shop.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect admin to admin panel, customers to shop
            if ($user['role'] === 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: shop.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="py-5 bg-light" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-5">
                        <div class="text-center mb-5">
                            <h1 class="h2 fw-bold mb-2" style="font-family: 'Playfair Display', serif;">Welcome Back</h1>
                            <p class="text-secondary">Sign in to access your account.</p>
                        </div>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                                <i class="fa-solid fa-circle-exclamation me-2"></i>
                                <div><?= htmlspecialchars($error) ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <form action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                            <div class="mb-4">
                                <label for="email" class="form-label text-secondary small fw-bold text-uppercase">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control form-control-lg bg-light border-0" required>
                            </div>
                            
                            <div class="mb-5">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label for="password" class="form-label text-secondary small fw-bold text-uppercase mb-0">Password</label>
                                    <a href="#" class="text-dark small text-decoration-none fw-medium">Forgot Password?</a>
                                </div>
                                <input type="password" id="password" name="password" class="form-control form-control-lg bg-light border-0 mt-2" required>
                            </div>
                            
                            <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill py-3 text-uppercase tracking-wide">Sign In</button>
                        </form>
                        
                        <div class="text-center mt-5 mb-2">
                            <span class="text-secondary small">Don't have an account?</span> 
                            <a href="register.php" class="text-dark fw-bold text-decoration-none small pb-1 border-bottom border-dark">Create one</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
