<?php
require_once 'config/db.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$errors = [];
$success_msg = '';

$username_val = '';
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    $username_val = trim($_POST['username'] ?? '');
    $email_val = trim($_POST['email'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validations
    if (empty($username_val)) {
        $errors[] = "Username is required.";
    }
    if (empty($email_val)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email_val, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($new_password)) {
        $errors[] = "New password is required.";
    } elseif (strlen($new_password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    if ($new_password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        try {
            // Find user matching BOTH username and email
            $stmt = $pdo->prepare("SELECT id FROM user WHERE username = ? AND email = ?");
            $stmt->execute([$username_val, $email_val]);
            $user = $stmt->fetch();

            if ($user) {
                // User verified, update password
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
                
                $update_stmt = $pdo->prepare("UPDATE user SET password = ? WHERE id = ?");
                $update_stmt->execute([$hashed_password, $user['id']]);

                $_SESSION['register_success'] = "Password reset successful! You can now log in with your new password.";
                header("Location: login.php");
                exit;
            } else {
                $errors[] = "No account found matching this username and email combination.";
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}

$page_title = "Reset Password";
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2 class="auth-title"><i class="fa-solid fa-key"></i> Reset Password</h2>
        <p class="auth-subtitle">Verify your identity to choose a new password</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="alert-list">
                    <?php foreach ($errors as $error): ?>
                        <li><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="reset_password.php" method="POST" class="auth-form">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <div class="form-group">
                <label for="username"><i class="fa-solid fa-user"></i> Username</label>
                <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($username_val); ?>" required placeholder="Enter your username">
            </div>

            <div class="form-group">
                <label for="email"><i class="fa-solid fa-envelope"></i> Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email_val); ?>" required placeholder="Enter your email address">
            </div>

            <div class="form-group">
                <label for="new_password"><i class="fa-solid fa-lock"></i> New Password</label>
                <input type="password" id="new_password" name="new_password" class="form-control" required placeholder="Min. 6 characters">
            </div>

            <div class="form-group">
                <label for="confirm_password"><i class="fa-solid fa-shield"></i> Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Repeat new password">
            </div>

            <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-key"></i> Reset Password</button>
        </form>

        <div class="auth-footer">
            <p>Remembered your password? <a href="login.php">Log In here</a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
