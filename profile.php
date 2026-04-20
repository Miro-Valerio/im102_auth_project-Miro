<?php
session_start();
include "db_connect.php";
require_once 'upload.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$message = '';
$error = '';

// Get current user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = uploadProfilePicture($_FILES['profile_picture']);
    
    if (isset($result['error'])) {
        $error = $result['error'];
    } else {
        // Delete old picture if exists
        if ($user['profile_picture']) {
            $oldFile = 'uploads/profiles/' . $user['profile_picture'];
            if (file_exists($oldFile)) {
                unlink($oldFile);
            }
        }
        
        // Update database
        $newFilename = $result['filename'];
        $stmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
        $stmt->bind_param("si", $newFilename, $userId);
        $stmt->execute();
        
        $message = "Profile picture uploaded!";
        $user['profile_picture'] = $newFilename;
    }
}

$conn->close();

// Get profile picture path
$profilePic = 'uploads/profiles/' . $user['profile_picture'];
if (!$user['profile_picture'] || !file_exists($profilePic)) {
    $profilePic = 'https://via.placeholder.com/150?text=No+Photo';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; padding: 20px; }
        .card { background: white; border: 1px solid #ddd; border-radius: 10px; padding: 30px; text-align: center; }
        h1 { color: #333; }
        .profile-img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #007bff; }
        .info { margin: 20px 0; text-align: left; }
        .info p { padding: 10px; background: #f8f9fa; margin: 5px 0; border-radius: 5px; }
        .message { padding: 10px; background: #d4edda; color: #155724; border-radius: 5px; margin: 10px 0; }
        .error { padding: 10px; background: #f8d7da; color: #721c24; border-radius: 5px; margin: 10px 0; }
        form { margin-top: 20px; }
        input[type="file"] { margin: 10px 0; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .btn-back { display: inline-block; margin-top: 20px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>My Profile</h1>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <img src="<?php echo htmlspecialchars($profilePic); ?>" alt="Profile" class="profile-img">
        
        <div class="info">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
        </div>
        
        <h3>Change Profile Picture</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_picture" accept="image/*">
            <br>
            <small style="color: #666;">Allowed: JPG, PNG, GIF (Max: 2MB)</small>
            <br><br>
            <button type="submit">Upload</button>
        </form>
        
        <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
    </div>
</body>
</html>