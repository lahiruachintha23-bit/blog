<?php
require_once 'config/db.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['auth_error'] = "You must be logged in to delete a post.";
    header("Location: login.php");
    exit;
}

// Strictly allow only POST requests for deletion to prevent accidental clicks or CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Validate CSRF token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("CSRF token validation failed. Unauthorized request.");
}

$post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;

if ($post_id <= 0) {
    die("Invalid blog post ID.");
}

try {
    // Retrieve the post to check ownership
    $stmt = $pdo->prepare("SELECT user_id FROM blogPost WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch();

    if (!$post) {
        die("Blog post not found.");
    }

    // Authorization Check: Check if logged-in user is the owner OR an admin
    if ($post['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin') {
        die("Unauthorized access: You cannot delete another user's post.");
    }

    // Perform deletion
    $delete_stmt = $pdo->prepare("DELETE FROM blogPost WHERE id = ?");
    $delete_stmt->execute([$post_id]);

    $_SESSION['action_success'] = "Blog post deleted successfully.";
    header("Location: index.php");
    exit;
} catch (PDOException $e) {
    die("Database error during deletion: " . $e->getMessage());
}
