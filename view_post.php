
<?php
require_once __DIR__ . '/includes/session.php';

require_once 'includes/csrf.php';
require_once 'config/db.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid blog ID.");
}

$post_id = (int) $_GET['id'];

// Fetch blog post and author
$stmt = $conn->prepare("
    SELECT posts.*, users.name AS author
    FROM posts
    JOIN users ON posts.user_id = users.id
    WHERE posts.id = ?
");

$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Blog post not found.");
}

$message = "";

// Add comment
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    verifyCSRFToken();

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $comment = trim($_POST['comment'] ?? '');

    if ($comment === '') {
        $message = "Comment cannot be empty.";

    } else {

        $insert = $conn->prepare("
            INSERT INTO comments (post_id, user_id, comment)
            VALUES (?, ?, ?)
        ");

        $insert->execute([
            $post_id,
            $_SESSION['user_id'],
            $comment
        ]);

        header("Location: view_post.php?id=" . $post_id);
        exit();
    }
}

// Fetch comments
$commentStmt = $conn->prepare("
    SELECT comments.*, users.name AS commenter
    FROM comments
    JOIN users ON comments.user_id = users.id
    WHERE comments.post_id = ?
    ORDER BY comments.created_at DESC
");

$commentStmt->execute([$post_id]);
$comments = $commentStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($post['title']); ?> | BlogHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="auth-container" style="width:700px;">

    <h1>
        <?php echo htmlspecialchars($post['title']); ?>
    </h1>

    <p>
        Written by:
        <?php echo htmlspecialchars($post['author']); ?>
    </p>

    <p style="text-align:left; line-height:1.8;">
        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
    </p>

    <hr style="margin:25px 0;">

    <h2>Comments (<?php echo count($comments); ?>)</h2>

    <?php if (isset($_SESSION['user_id'])): ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars(generateCSRFToken()); ?>"
            >

            <textarea
                name="comment"
                placeholder="Write your comment..."
                rows="4"
                required
                style="width:100%; padding:13px;
                margin:15px 0; border:1px solid #ddd;
                border-radius:7px;"
            ></textarea>

            <button type="submit">Post Comment</button>

        </form>

    <?php else: ?>

        <p>
            <a href="login.php">Login</a>
            to write a comment.
        </p>

    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <p class="error">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <hr style="margin:25px 0;">

    <h2>All Comments</h2>

    <?php if (count($comments) > 0): ?>

        <?php foreach ($comments as $comment): ?>

            <div style="text-align:left;
                border:1px solid #ddd;
                border-radius:8px;
                padding:15px;
                margin-top:15px;">

                <strong>
                    <?php echo htmlspecialchars($comment['commenter']); ?>
                </strong>

                <br>

                <small>
                    <?php echo htmlspecialchars($comment['created_at']); ?>
                </small>

                <p style="margin-top:10px;">
                    <?php echo nl2br(
                        htmlspecialchars($comment['comment'])
                    ); ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No comments yet. Be the first to comment!</p>

    <?php endif; ?>

    <br>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
