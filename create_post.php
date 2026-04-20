<?php
session_start();                
require_once 'auth_functions.php'; 

// Check if user is editor or admin
if (!hasAnyRole(['admin', 'editor'])) {
    die('Access Denied! Only editors and admins can create posts.');
}

include 'db_connect.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $authorId = $_SESSION['user_id'];

    if (!empty($title)) {
        $stmt = $conn->prepare("INSERT INTO posts (title, content, author_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $content, $authorId);
        if ($stmt->execute()) {
            $message = "Post created successfully!";
        } else {
            $message = "Error: Could not create post.";
        }
    } else {
        $message = "Title cannot be empty.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="dashboard.php" class="logo">Dashboard</a>
        <ul class="nav-links">
            <?php if (hasRole('admin')): ?>
                <li><a href="admin_dashboard.php">Admin</a></li>
            <?php endif; ?>
            <?php if (hasRole('editor')): ?>
                <li><a href="editor_dashboard.php">Editor</a></li>
            <?php endif; ?>
            <li><a href="posts.php">Posts</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <h1>Create New Post</h1>

    <?php if (!empty($message)) echo "<p>{$message}</p>"; ?>

    <form method="POST">
        <p>Title:<br>
            <input type="text" name="title" required>
        </p>
        <p>Content:<br>
            <textarea name="content" rows="6"></textarea>
        </p>
        <button type="submit">Publish</button>
    </form>

    <div class="bottom-links">
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</div>

</body>
</html>