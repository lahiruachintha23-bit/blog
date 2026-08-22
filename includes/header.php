<?php
// Start session if it hasn't been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token if it doesn't exist to prevent CSRF attacks
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Helper to check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " | BlogApp" : "BlogApp"; ?></title>
    <!-- Google Fonts for modern typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for clean iconography -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Marked.js for markdown rendering on client-side -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
</head>
<body>
    <header class="navbar-header">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fa-solid fa-feather-pointed logo-icon"></i>
                <span>UniBlog</span>
            </a>
            
            <!-- Mobile Menu Toggle Button -->
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>
            
            <nav class="nav-menu" id="navMenu">
                <ul class="nav-list">
                    <li><a href="index.php" class="nav-link"><i class="fa-solid fa-house"></i> Home</a></li>
                    
                    <?php if ($is_logged_in): ?>
                        <li><a href="editor.php" class="nav-link"><i class="fa-solid fa-pen-to-square"></i> New Post</a></li>
                        <li class="nav-user-dropdown">
                            <span class="nav-user-info">
                                <i class="fa-solid fa-user-circle"></i> <?php echo htmlspecialchars($username); ?>
                            </span>
                            <ul class="dropdown-menu">
                                <li><a href="logout.php" class="nav-link logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li><a href="login.php" class="nav-link"><i class="fa-solid fa-right-to-bracket"></i> Login</a></li>
                        <li><a href="register.php" class="nav-btn"><i class="fa-solid fa-user-plus"></i> Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="main-content">
        <!-- Main body content starts here -->
