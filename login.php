<?php
session_start();
require_once 'validate.php';
include "db_connect.php";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validateLogin($_POST);
    
    if (empty($errors)) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password_hash'])) {
                // Login success!
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header('Location: admin_dashboard.php');
                } elseif ($user['role'] === 'editor') {
                    header('Location: editor_dashboard.php');
                } else {
                    header('Location: dashboard.php');
                }
                exit();
            } else {
                $errors[] = "Incorrect password!";
            }
        } else {
            $errors[] = "User not found!";
        }
        
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
<style>
    .error { color: red; margin-bottom: 15px; }
    .error p { margin: 5px 0; }
</style>
</head>

<body>

<div class="container">

<h2>Login</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="login.php">

<input type="text" name="username" placeholder="Username or Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

<a href="register.php">Create Account</a>

</div>

</body>
</html>