<?php
require_once __DIR__ . '/includes/config.php';

// If already logged in, redirect to shop
if (isset($_SESSION['user_id'])) {
    header("Location: shop.php");
    exit;
}

$error = '';
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Check if email or username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        
        if ($stmt->fetch()) {
            $error = "Email or Username already exists.";
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'customer')");
            
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $user_id = $pdo->lastInsertId();
                
                // Auto login
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'customer';
                
                $success = true;
                
                // Redirect after brief delay shown in HTML
            } else {
                $error = "Something went wrong. Please try again later.";
            }
        }
    }
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="py-5 bg-light" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        
        <?php if ($success): ?>
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden text-center p-5">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                            <i class="fa-solid fa-check fs-1"></i>
                        </div>
                        <h1 class="h3 fw-bold mb-3" style="font-family: 'Playfair Display', serif;">Welcome to Petal Paradise!</h1>
                        <p class="text-secondary mb-4">Your account has been created successfully.</p>
                        
                        <div class="d-flex align-items-center justify-content-center gap-2 text-muted small">
                            <div class="spinner-border spinner-border-sm" role="status"></div>
                            <span>Redirecting you to the shop...</span>
                        </div>
                        <script>setTimeout(function() { window.location.href = 'shop.php'; }, 2000);</script>
                    </div>
                </div>
            </div>
        <?php else: ?>
        
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="card-body p-5">
                            <div class="text-center mb-5">
                                <h1 class="h2 fw-bold mb-2" style="font-family: 'Playfair Display', serif;">Create an Account</h1>
                                <p class="text-secondary">Join us to track orders and save favorites.</p>
                            </div>
                            
                            <?php if ($error): ?>
                                <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                                    <div><?= htmlspecialchars($error) ?></div>
                                </div>
                            <?php endif; ?>
                            
                            <form action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                                <div class="mb-4">
                                    <label for="username" class="form-label text-secondary small fw-bold text-uppercase">Username *</label>
                                    <input type="text" id="username" name="username" class="form-control form-control-lg bg-light border-0" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                                </div>
                                
                                <div class="mb-4">
                                    <label for="email" class="form-label text-secondary small fw-bold text-uppercase">Email Address *</label>
                                    <input type="email" id="email" name="email" class="form-control form-control-lg bg-light border-0" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                                </div>
                                
                                <div class="mb-4">
                                    <label for="password" class="form-label text-secondary small fw-bold text-uppercase d-flex justify-content-between">
                                        <span>Password *</span>
                                        <span class="text-muted fw-normal text-lowercase">(Min 6 chars)</span>
                                    </label>
                                    <input type="password" id="password" name="password" class="form-control form-control-lg bg-light border-0" required>
                                </div>
                                
                                <div class="mb-5">
                                    <label for="confirm_password" class="form-label text-secondary small fw-bold text-uppercase">Confirm Password *</label>
                                    <input type="password" id="confirm_password" name="confirm_password" class="form-control form-control-lg bg-light border-0" required>
                                </div>
                                
                                <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill py-3 text-uppercase tracking-wide">Create Account</button>
                            </form>
                            
                            <div class="text-center mt-5 mb-2">
                                <span class="text-secondary small">Already have an account?</span> 
                                <a href="login.php" class="text-dark fw-bold text-decoration-none small pb-1 border-bottom border-dark">Sign in</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
