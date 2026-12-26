
<?php
require_once __DIR__ . '/includes/session.php';

require_once 'config/db.php';
require_once 'includes/csrf.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Method not allowed.");
}

verifyCSRFToken();

if (!isset($_POST['id']) ||
    !filter_var($_POST['id'], FILTER_VALIDATE_INT)) {
    die("Invalid blog ID.");
}

$id = (int) $_POST['id'];

$stmt = $conn->prepare(
    "DELETE FROM posts WHERE id = ? AND user_id = ?"
);

$stmt->execute([$id, $_SESSION['user_id']]);

header("Location: my_posts.php");
exit();
?>
