
<?php
require_once __DIR__ . '/includes/session.php';
require_once 'includes/csrf.php';
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM posts WHERE user_id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$totalPosts = $stmt->fetchColumn();

$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM comments WHERE user_id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$totalComments = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | BlogHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">

    <style>
        .dashboard {
            max-width: 1000px;
            margin: 50px auto;
            padding: 25px;
        }

        .dashboard-header {
            background: #7138d8;
            color: white;
            padding: 35px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .dashboard-header h1 {
            margin-bottom: 8px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .stat-card h2 {
            color: #7138d8;
            font-size: 30px;
        }

        .dashboard-actions {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        .action-link {
            display: inline-block;
            background: #7138d8;
            color: white;
            padding: 12px 20px;
            margin: 8px 5px 8px 0;
            border-radius: 7px;
        }

        .action-link:hover {
            background: #5724b5;
        }

        @media(max-width:600px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .dashboard {
                margin: 20px auto;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <div class="dashboard-header">
        <h1>
            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
        </h1>

        <p>Welcome to your BlogHub dashboard.</p>
        <p>Share your ideas and connect with readers.</p>
    </div>

    <div class="stats">

        <div class="stat-card">
            <h2><?php echo $totalPosts; ?></h2>
            <p>My Blog Posts</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $totalComments; ?></h2>
            <p>Comments Written</p>
        </div>

    </div>

    <div class="dashboard-actions">

        <h2>Quick Actions</h2>

        <a href="create_post.php" class="action-link">
            Create New Blog
        </a>

        <a href="my_posts.php" class="action-link">
            My Blogs
        </a>

        <a href="index.php" class="action-link">
            Explore Blogs
        </a>

        <form method="POST" action="logout.php" style="display:inline;">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
            <button type="submit" class="action-link" style="border:0;cursor:pointer;">
                Logout
            </button>
        </form>

    </div>

</div>

</body>
</html>
