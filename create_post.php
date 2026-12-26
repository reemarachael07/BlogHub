
<?php
require_once __DIR__ . '/includes/session.php';

require_once 'includes/csrf.php';
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    verifyCSRFToken();

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $message = "Please fill in all fields.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO posts (user_id, title, content)
             VALUES (?, ?, ?)"
        );

        if ($stmt->execute([
            $_SESSION['user_id'],
            $title,
            $content
        ])) {
            header("Location: my_posts.php");
            exit();
        } else {
            $message = "Unable to publish your blog.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Blog | BlogHub</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="auth-container">

    <h1>Write Your Blog</h1>
    <p>Share your thoughts with the world.</p>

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
            maxlength="255"
            required
        >

        <textarea
            name="content"
            placeholder="Write your blog content here..."
            rows="10"
            required
            style="width:100%; padding:13px; margin-bottom:15px;
            border:1px solid #ddd; border-radius:7px;
            font-family:Arial; resize:vertical;"
        ></textarea>

        <button type="submit">Publish Blog</button>

    </form>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
