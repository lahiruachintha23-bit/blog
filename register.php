<?php
require_once 'config/db.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to home if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$errors = [];
$success_msg = '';

$username_val = '';
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic CSRF token verification
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    // Retrieve and sanitize input values
    $username_val = trim($_POST['username'] ?? '');
    $email_val = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation: Username
    if (empty($username_val)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username_val) < 3 || strlen($username_val) > 50) {
        $errors[] = "Username must be between 3 and 50 characters.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username_val)) {
        $errors[] = "Username can only contain letters, numbers, and underscores.";
    }

    // Validation: Email
    if (empty($email_val)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email_val, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Validation: Password
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    // Validation: Confirm Password
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // If no validation errors, proceed to check DB uniqueness and insert
    if (empty($errors)) {
        try {
            // Check if username already exists
            $stmt = $pdo->prepare("SELECT id FROM user WHERE username = ?");
            $stmt->execute([$username_val]);
            if ($stmt->fetch()) {
                $errors[] = "Username is already taken.";
            }

            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM user WHERE email = ?");
            $stmt->execute([$email_val]);
            if ($stmt->fetch()) {
                $errors[] = "Email is already registered.";
            }

            // If still no errors, insert user
            if (empty($errors)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                
                $insert_stmt = $pdo->prepare("INSERT INTO user (username, email, password, role) VALUES (?, ?, ?, 'user')");
                $insert_stmt->execute([$username_val, $email_val, $hashed_password]);

                $_SESSION['register_success'] = "Registration successful! Please log in.";
                header("Location: login.php");
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}

$page_title = "Register";
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2 class="auth-title"><i class="fa-solid fa-user-plus"></i> Create Account</h2>
        <p class="auth-subtitle">Join UniBlog today to start writing posts</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="alert-list">
                    <?php foreach ($errors as $error): ?>
                        <li><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="auth-form">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <div class="form-group">
                <label for="username"><i class="fa-solid fa-user"></i> Username</label>
                <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($username_val); ?>" required placeholder="e.g. johndoe">
                <small class="form-help">Only letters, numbers, and underscores (3-50 chars).</small>
            </div>

            <div class="form-group">
                <label for="email"><i class="fa-solid fa-envelope"></i> Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email_val); ?>" required placeholder="e.g. john@example.com">
            </div>

            <div class="form-group">
                <label for="password"><i class="fa-solid fa-lock"></i> Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Min. 6 characters">
            </div>

            <div class="form-group">
                <label for="confirm_password"><i class="fa-solid fa-shield"></i> Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Repeat your password">
            </div>

            <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-user-check"></i> Register</button>
        </form>

        <div class="auth-footer">
            <p>Already have an account? <a href="login.php">Log In here</a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
