
<?php
require_once __DIR__ . '/includes/session.php';
require_once 'includes/csrf.php';
require_once 'config/db.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    verifyCSRFToken();

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $email = strtolower($email);

    if (empty($name) || empty($email) || empty($password)) {
        $message = "All fields are required.";
        $messageType = "error";

    } elseif (strlen($name) > 100) {
        $message = "Name must not exceed 100 characters.";
        $messageType = "error";

    } elseif (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";

    } elseif (strlen($password) > 255) {
        $message = "Password is too long.";
        $messageType = "error";

    } else {

        $checkEmail = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $checkEmail->execute([$email]);

        if ($checkEmail->rowCount() > 0) {
            $message = "Email already registered.";
            $messageType = "error";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            try {
                $stmt->execute([$name, $email, $hashedPassword]);
                $message = "Registration successful! You can now login.";
                $messageType = "success";
            } catch (PDOException $e) {
                // Handles a duplicate email even if two requests race each other.
                if ($e->getCode() === '23000') {
                    $message = "Email already registered.";
                } else {
                    error_log('BlogHub registration error: ' . $e->getMessage());
                    $message = "Registration failed. Please try again.";
                }
                $messageType = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | BlogHub</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="auth-container">

    <h1>Join BlogHub</h1>
    <p>Create your account and start blogging!</p>

    <?php if (!empty($message)): ?>
        <p class="<?php echo $messageType; ?>">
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
            name="name"
            placeholder="Full Name"
            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email Address"
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password (minimum 8 characters)"
            required
        >

        <button type="submit">Create Account</button>

    </form>

    <p>Already have an account?
        <a href="login.php">Login here</a>
    </p>

</div>

</body>
</html>
