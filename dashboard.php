<?php
require_once "auth_functions.php";
session_start();
include "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Get user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$conn->close();

// Get profile picture
$profilePic = 'uploads/profiles/' . $user['profile_picture'];
if (!$user['profile_picture'] || !file_exists($profilePic)) {
    $profilePic = 'https://via.placeholder.com/50?text=👤';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <style>
        .header { display: flex; align-items: center; gap: 20px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .avatar { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; }
        .welcome { font-size: 1.2em; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="#" class="logo">My Dashboard</a>

        <ul class="nav-links">

        <?php if (hasRole('admin')): ?>
            <li><a href="admin_dashboard.php">Admin</a></li>
        <?php endif; ?>

        <?php if (hasRole('editor')): ?>
            <li><a href="editor_dashboard.php">Editor</a></li>
        <?php endif; ?>

        <li><a href="posts.php">Posts</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="logout.php">Logout</a></li>

        </ul>
    </div>
</nav>

<div class="container">
    <div class="header">
        <img src="<?php echo htmlspecialchars($profilePic); ?>" alt="Profile" class="avatar">
        <div>
            <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h1>
            <p>Role: <strong><?php echo htmlspecialchars($user['role']); ?></strong></p>
        </div>
    </div>
</div>

</body>
</html>