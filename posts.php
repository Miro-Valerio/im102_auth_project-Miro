<?php
require_once 'auth_functions.php';
requireLogin();

include 'db_connect.php';
$posts = $conn->query("SELECT p.*, u.username FROM posts p 
    JOIN users u ON p.author_id = u.id 
    ORDER BY p.created_at DESC");
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="#" class="logo">Posts</a>
        <ul class="nav-links">
            <?php if (hasAnyRole(['admin', 'editor'])): ?>
                <li><a href="create_post.php">Create Post</a></li>
            <?php endif; ?>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <h1>All Posts</h1>

    <?php while ($post = $posts->fetch_assoc()): ?>
        <div class="post">
            <h3><?php echo $post['title']; ?></h3>
            <p><?php echo $post['content']; ?></p>
            <small>By: <?php echo $post['username']; ?> | <?php echo $post['created_at']; ?></small>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>