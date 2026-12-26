
<?php
require_once __DIR__ . '/includes/session.php';
require_once 'includes/csrf.php';
require_once 'config/db.php';

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $conn->prepare("
        SELECT posts.*, users.name AS author
        FROM posts
        JOIN users ON posts.user_id = users.id
        WHERE posts.title LIKE ? OR posts.content LIKE ?
        ORDER BY posts.created_at DESC
    ");

    $keyword = "%" . $search . "%";
    $stmt->execute([$keyword, $keyword]);

} else {
    $stmt = $conn->prepare("
        SELECT posts.*, users.name AS author
        FROM posts
        JOIN users ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
    ");

    $stmt->execute();
}

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>BlogHub | Discover Stories</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            display: block;
            background: #f5f3fa;
        }

        .navbar {
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: #7138d8;
            font-size: 27px;
            font-weight: bold;
        }

        .navbar a {
            text-decoration: none;
            color: #333;
            margin-left: 15px;
        }

        .hero {
            text-align: center;
            padding: 65px 20px;
            background: #eee7fc;
        }

        .hero h1 {
            font-size: 38px;
            color: #29213b;
            margin-bottom: 15px;
        }

        .hero p {
            color: #666;
            margin-bottom: 25px;
        }

        .search-box {
            max-width: 550px;
            margin: auto;
            display: flex;
            gap: 10px;
        }

        .search-box input {
            flex: 1;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            min-width: 0;
        }

        .search-box button,
        .blog-button {
            background: #7138d8;
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
        }

        .blog-section {
            max-width: 1150px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 25px;
        }

        .blog-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .blog-card h2 {
            color: #29213b;
            margin-bottom: 12px;
        }

        .blog-card p {
            color: #666;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .blog-meta {
            color: #888;
            font-size: 13px;
            margin-bottom: 20px;
        }

        footer {
            background: #29213b;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 60px;
        }

        @media(max-width:600px) {
            .hero h1 {
                font-size: 29px;
            }

            .navbar {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">

    <div class="logo">BlogHub.</div>

    <div>
        <a href="index.php">Home</a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <a href="dashboard.php">Dashboard</a>
            <a href="my_posts.php">My Blogs</a>
            <form method="POST" action="logout.php" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <button type="submit" style="border:0;background:none;color:#333;margin-left:15px;cursor:pointer;font:inherit;">Logout</button>
            </form>

        <?php else: ?>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        <?php endif; ?>
    </div>

</nav>

<section class="hero">

    <h1>Stories Worth Sharing.</h1>

    <p>
        Discover ideas, share experiences and connect
        through stories.
    </p>

    <form method="GET" class="search-box">

        <input
            type="text"
            name="search"
            placeholder="Search blog posts..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search</button>

    </form>

</section>

<section class="blog-section">

    <h1>
        <?php echo $search !== '' ? 'Search Results' : 'Latest Stories'; ?>
    </h1>

    <div class="blog-grid">

        <?php if (count($posts) > 0): ?>

            <?php foreach ($posts as $post): ?>

                <div class="blog-card">

                    <h2>
                        <?php echo htmlspecialchars($post['title']); ?>
                    </h2>

                    <div class="blog-meta">

                        By <?php echo htmlspecialchars($post['author']); ?>

                        <br><br>

                        <?php echo htmlspecialchars($post['created_at']); ?>

                    </div>

                    <p>
                        <?php
                        echo nl2br(htmlspecialchars(
                            substr($post['content'], 0, 180)
                        ));
                        ?>...
                    </p>

                    <a
                        class="blog-button"
                        href="view_post.php?id=<?php echo $post['id']; ?>"
                    >
                        Read More
                    </a>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No blog posts found.</p>

        <?php endif; ?>

    </div>

</section>

<footer>
    <p>© 2026 BlogHub. Share your stories with the world.</p>
</footer>

</body>
</html>
