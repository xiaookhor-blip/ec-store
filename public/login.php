<?php
/**
 * User Login Page
 */

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Login';
$pageClass = 'login';
$error = '';
$success = '';

// Redirect to home if already logged in
if (isLoggedIn()) {
    header('Location: ' . BASE_PATH . '/public/index.php');
    exit;
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all required fields';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Login successful, set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                $stmt->close();
                closeDBConnection($conn);
                
                // Redirect
                if ($user['role'] === 'admin') {
                    header('Location: ' . BASE_PATH . '/admin/dashboard.php');
                } else {
                    header('Location: ' . BASE_PATH . '/public/index.php');
                }
                exit;
            } else {
                $error = 'Invalid email or password';
            }
        } else {
            $error = 'Invalid email or password';
        }
        
        $stmt->close();
        closeDBConnection($conn);
    }
}

include __DIR__ . '/../includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="auth-container">
            <div class="auth-box">
                <h1>Login</h1>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo escape($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo escape($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" class="auth-form">
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required 
                               value="admin@example.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" value="admin123" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                </form>
                
                <p class="auth-link">
                    Don't have an account? <a href="<?php echo BASE_PATH; ?>/public/register.php">Register Now</a>
                </p>
                
                <div class="test-credentials">
                    <p><strong>Test Accounts:</strong></p>
                    <p>Admin: admin@example.com / admin123</p>
                    <p>User: user@example.com / user123</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

