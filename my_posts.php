<?php
require_once __DIR__ . '/includes/session.php';
require_once 'includes/csrf.php';
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare(
    "SELECT * FROM posts WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$_SESSION['user_id']]);

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Blogs | BlogHub</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="auth-container" style="width:650px;">

    <h1>My Blogs</h1>

    <a href="create_post.php">
        <button>Create New Blog</button>
    </a>

    <br><br>

    <?php if (count($posts) > 0): ?>

        <?php foreach ($posts as $post): ?>

            <div style="text-align:left; padding:15px;
                border:1px solid #ddd; border-radius:8px;
                margin-bottom:15px;">

                <h2>
                    <?php echo htmlspecialchars($post['title']); ?>
                </h2>

                <p>
                    <?php echo nl2br(
                        htmlspecialchars(substr($post['content'], 0, 180))
                    ); ?>
                </p>

                <small>
                    Published:
                    <?php echo htmlspecialchars($post['created_at']); ?>
                </small>

                <br><br>

                <a href="view_post.php?id=<?php echo $post['id']; ?>">
                    View Blog
                </a>

                <br><br>

                <a href="edit_post.php?id=<?php echo $post['id']; ?>">
                    Edit
                </a>

                |

                <form method="POST" action="delete_post.php"
                    onsubmit="return confirm('Are you sure you want to delete this blog?');">

                    <input type="hidden" name="id"
                        value="<?php echo $post['id']; ?>">

                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">

                    <button type="submit">Delete</button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>You haven't published any blogs yet.</p>

    <?php endif; ?>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
