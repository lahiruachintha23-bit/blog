<?php
require_once 'config/db.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = null;
$error = '';

if ($post_id <= 0) {
    $error = "Invalid blog post ID.";
} else {
    try {
        // Fetch post details with author's name
        $stmt = $pdo->prepare("
            SELECT p.*, u.username, u.email 
            FROM blogPost p 
            JOIN user u ON p.user_id = u.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$post_id]);
        $post = $stmt->fetch();

        if (!$post) {
            $error = "Blog post not found.";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

$page_title = $post ? $post['title'] : "Post Not Found";
include 'includes/header.php';
?>

<div class="post-view-container">
    <?php if (!empty($error) || !$post): ?>
        <div class="error-container">
            <i class="fa-solid fa-triangle-exclamation error-icon"></i>
            <h2>Oops! Article Not Found</h2>
            <p><?php echo htmlspecialchars($error ?: "The article you are looking for does not exist or has been deleted."); ?></p>
            <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> Back to Homepage</a>
        </div>
    <?php else: ?>
        <article class="single-post">
            <header class="post-header">
                <a href="index.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Feed</a>
                
                <h1 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
                
                <div class="post-meta">
                    <span class="meta-item">
                        <i class="fa-solid fa-user"></i> By <strong><?php echo htmlspecialchars($post['username']); ?></strong>
                    </span>
                    <span class="meta-item">
                        <i class="fa-solid fa-calendar-days"></i> Published on <?php echo date('F d, Y', strtotime($post['created_at'])); ?>
                    </span>
                    <?php if ($post['updated_at'] !== $post['created_at']): ?>
                        <span class="meta-item">
                            <i class="fa-solid fa-clock-rotate-left"></i> Updated on <?php echo date('F d, Y', strtotime($post['updated_at'])); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Owner Actions -->
                <?php if (isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $post['user_id'] || $_SESSION['role'] === 'admin')): ?>
                    <div class="post-actions">
                        <a href="editor.php?id=<?php echo $post['id']; ?>" class="btn btn-outline"><i class="fa-solid fa-marker"></i> Edit Post</a>
                        <form action="delete.php" method="POST" class="inline-form delete-confirm-form">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash-can"></i> Delete Post</button>
                        </form>
                    </div>
                <?php endif; ?>
            </header>

            <hr class="post-divider">

            <!-- Body container where marked.js will render the HTML -->
            <div id="post-content" class="post-body">
                <!-- Fallback content if Javascript is disabled -->
                <noscript>
                    <div class="noscript-warning">Please enable JavaScript to view this post with full formatting.</div>
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </noscript>
            </div>

            <!-- HTML Template storing raw markdown securely -->
            <template id="markdown-source"><?php echo htmlspecialchars($post['content']); ?></template>
        </article>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
