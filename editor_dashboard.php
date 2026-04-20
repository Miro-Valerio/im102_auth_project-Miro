<?php
require_once 'auth_functions.php';
requireRole('editor');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editor Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="#" class="logo">Editor Dashboard</a>
        <ul class="nav-links">
            <li><a href="create_post.php">Create Post</a></li>
            <li><a href="posts.php">Posts</a></li>
            <li><a href="dashboard.php">User Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <p>You have Editor privileges.</p>
</div>

</body>
</html>