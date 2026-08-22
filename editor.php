<?php
require_once 'config/db.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session check: Redirect to login if user is not authenticated
if (!isset($_SESSION['user_id'])) {
    $_SESSION['register_success'] = "Please log in to write or edit blog posts.";
    header("Location: login.php");
    exit;
}

$is_edit = false;
$post_id = 0;
$post_title = '';
$post_content = '';
$errors = [];

// Determine if we are in Edit mode
if (isset($_GET['id'])) {
    $post_id = (int)$_GET['id'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM blogPost WHERE id = ?");
        $stmt->execute([$post_id]);
        $post = $stmt->fetch();
        
        if ($post) {
            // Authorization Check: Check if logged-in user is the owner OR an admin
            if ($post['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin') {
                $_SESSION['auth_error'] = "You are not authorized to edit this post.";
                header("Location: index.php");
                exit;
            }
            $is_edit = true;
            $post_title = $post['title'];
            $post_content = $post['content'];
        } else {
            $errors[] = "Blog post not found.";
        }
    } catch (PDOException $e) {
        $errors[] = "Database error: " . $e->getMessage();
    }
}

// Process Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    $post_title = trim($_POST['title'] ?? '');
    $post_content = trim($_POST['content'] ?? '');

    // Validations
    if (empty($post_title)) {
        $errors[] = "Title is required.";
    } elseif (strlen($post_title) > 255) {
        $errors[] = "Title cannot exceed 255 characters.";
    }

    if (empty($post_content)) {
        $errors[] = "Content is required.";
    }

    // Save if no errors
    if (empty($errors)) {
        try {
            if ($is_edit) {
                // Update existing post
                $stmt = $pdo->prepare("UPDATE blogPost SET title = ?, content = ? WHERE id = ?");
                $stmt->execute([$post_title, $post_content, $post_id]);
                
                header("Location: post.php?id=" . $post_id);
                exit;
            } else {
                // Insert new post
                $stmt = $pdo->prepare("INSERT INTO blogPost (user_id, title, content) VALUES (?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $post_title, $post_content]);
                $new_id = $pdo->lastInsertId();
                
                header("Location: post.php?id=" . $new_id);
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = "Database save error: " . $e->getMessage();
        }
    }
}

$page_title = $is_edit ? "Edit Post" : "New Post";
include 'includes/header.php';
?>

<div class="editor-container">
    <div class="editor-header">
        <h2><i class="fa-solid <?php echo $is_edit ? 'fa-marker' : 'fa-pen-nib'; ?>"></i> <?php echo $is_edit ? 'Edit Blog Post' : 'Write a New Post'; ?></h2>
        <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Cancel</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="alert-list">
                <?php foreach ($errors as $error): ?>
                    <li><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Form layout: dual columns for Editor and live preview -->
    <form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="POST" class="editor-form">
        <!-- CSRF Token -->
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        
        <div class="form-group title-group">
            <label for="title">Post Title</label>
            <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($post_title); ?>" required placeholder="Enter an engaging title for your article...">
        </div>

        <div class="editor-split-pane">
            <div class="pane pane-input">
                <div class="pane-header">
                    <span><i class="fa-solid fa-code"></i> Markdown Editor</span>
                    <span class="md-hints" title="Markdown tips: # Header, **Bold**, *Italic*, [Link](url), - List"><i class="fa-solid fa-circle-question"></i> Help</span>
                </div>
                <textarea id="markdown-editor" name="content" class="form-control text-pane" required placeholder="Write your post content in Markdown format here..."><?php echo htmlspecialchars($post_content); ?></textarea>
            </div>
            
            <div class="pane pane-preview">
                <div class="pane-header">
                    <span><i class="fa-solid fa-eye"></i> Live Preview</span>
                </div>
                <div id="preview-container" class="preview-pane-body post-body">
                    <!-- JavaScript will render the parsed HTML here in real-time -->
                </div>
            </div>
        </div>

        <div class="editor-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?php echo $is_edit ? 'Save Changes' : 'Publish Post'; ?></button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
