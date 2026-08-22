<?php
require_once 'config/db.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$posts = [];
$errors = [];

try {
    // Fetch all blog posts with their author's username
    $sql = "SELECT p.*, u.username, u.email 
            FROM blogPost p 
            JOIN user u ON p.user_id = u.id 
            ORDER BY p.created_at DESC";
    $stmt = $pdo->query($sql);
    $posts = $stmt->fetchAll();
} catch (PDOException $e) {
    $errors[] = "Error retrieving posts: " . $e->getMessage();
}

$page_title = "Home";
include 'includes/header.php';
?>

<div class="homepage-container">
    <div class="hero-section">
        <h1 class="hero-title">Share Your Thoughts with the World</h1>
        <p class="hero-subtitle">A clean, responsive, and secure blogging platform for students and tech enthusiasts.</p>
        
        <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="hero-actions">
                <a href="register.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-user-plus"></i> Get Started</a>
                <a href="login.php" class="btn btn-outline btn-lg"><i class="fa-solid fa-right-to-bracket"></i> Log In</a>
            </div>
        <?php else: ?>
            <div class="hero-actions">
                <a href="editor.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-pen-to-square"></i> Create New Post</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="blog-section">
        <h2 class="section-title"><i class="fa-solid fa-newspaper"></i> Latest Articles</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($posts) && empty($errors)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-box-open empty-icon"></i>
                <h3>No blog posts yet</h3>
                <p>Be the first to publish an article! Log in and create a post.</p>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="editor.php" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> Create First Post</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="blog-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="blog-card">
                        <div class="card-body">
                            <h3 class="card-title">
                                <a href="post.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                            </h3>
                            
                            <div class="card-meta">
                                <span class="meta-author">
                                    <i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($post['username']); ?>
                                </span>
                                <span class="meta-date">
                                    <i class="fa-solid fa-calendar-days"></i> <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                                </span>
                            </div>
                            
                            <p class="card-excerpt">
                                <?php 
                                    // Strip markdown characters and truncate the text for preview
                                    $raw_content = $post['content'];
                                    // Simple regex to strip markdown tags for standard text preview
                                    $clean_content = preg_replace('/[#*_`~\[\]\(\)]/', '', $raw_content);
                                    if (strlen($clean_content) > 180) {
                                        echo htmlspecialchars(substr($clean_content, 0, 180)) . '...';
                                    } else {
                                        echo htmlspecialchars($clean_content);
                                    }
                                ?>
                            </p>
                        </div>
                        <div class="card-footer">
                            <a href="post.php?id=<?php echo $post['id']; ?>" class="btn-link">Read More <i class="fa-solid fa-arrow-right"></i></a>
                            
                            <!-- Authorization check: show actions if user is owner or admin -->
                            <?php if (isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $post['user_id'] || $_SESSION['role'] === 'admin')): ?>
                                <div class="card-actions">
                                    <a href="editor.php?id=<?php echo $post['id']; ?>" class="btn-icon text-edit" title="Edit Post">
                                        <i class="fa-solid fa-marker"></i>
                                    </a>
                                    <form action="delete.php" method="POST" class="inline-form delete-confirm-form" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                        <button type="submit" class="btn-icon text-delete" title="Delete Post">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
