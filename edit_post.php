
<?php
require_once __DIR__ . '/includes/session.php';

require_once 'includes/csrf.php';
require_once 'config/db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Validate blog ID
if (!isset($_GET['id']) ||
    !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid blog ID.");
}

$id = (int) $_GET['id'];

// Fetch only the logged-in user's blog
$stmt = $conn->prepare(
    "SELECT * FROM posts WHERE id = ? AND user_id = ?"
);

$stmt->execute([$id, $_SESSION['user_id']]);

$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Blog not found or access denied.");
}

$message = "";

// Update blog
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    verifyCSRFToken();

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {

        $message = "All fields are required.";

    } elseif (strlen($title) > 255) {

        $message = "Title must not exceed 255 characters.";

    } else {

        $update = $conn->prepare(
            "UPDATE posts
             SET title = ?, content = ?
             WHERE id = ? AND user_id = ?"
        );

        $update->execute([
            $title,
            $content,
            $id,
            $_SESSION['user_id']
        ]);

        header("Location: my_posts.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Blog | BlogHub</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="auth-container">

    <h1>Edit Your Blog</h1>

    <p>Update your article and share your thoughts.</p>

    <?php if (!empty($message)): ?>

        <p class="error">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars(generateCSRFToken()); ?>"
        >

        <input
            type="text"
            name="title"
            placeholder="Enter Blog Title"
            value="<?php echo htmlspecialchars($post['title']); ?>"
            maxlength="255"
            required
        >

        <textarea
            name="content"
            placeholder="Write your blog content..."
            rows="10"
            required
            style="width:100%; padding:13px;
            margin-bottom:15px;
            border:1px solid #ddd;
            border-radius:7px;
            font-family:Arial;
            resize:vertical;"
        ><?php echo htmlspecialchars($post['content']); ?></textarea>

        <button type="submit">Update Blog</button>

    </form>

    <br>

    <a href="my_posts.php">Back to My Blogs</a>

</div>

</body>
</html>