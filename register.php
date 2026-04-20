<?php
session_start();
require_once 'validate.php';
include "db_connect.php";

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validateRegistration($_POST);
    
    if (empty($errors)) {
        // Check if username or email already exists
        
        $username = $_POST['username'];
        $email = $_POST['email'];
        
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = "Username or email already exists!";
        } else {
            // Insert new user
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $username, $email, $password);
            $stmt->execute();
            $success = "Registration successful! <a href='login.php'>Login here</a>";
        }
        
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
<style>
    .error { color: red; margin-bottom: 15px; }
    .error p { margin: 5px 0; }
    .success { color: green; margin-bottom: 15px; }
</style>
</head>

<body>

<div class="container">

<h2>User Registration</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <p class="success"><?php echo $success; ?></p>
<?php else: ?>

<form method="POST" action="register.php">

Username:<br>
<input type="text" name="username" required><br><br>

Email:<br>
<input type="email" name="email" required><br><br>

Password:<br>
<input type="password" name="password" required><br><br>

Confirm Password:<br>
<input type="password" name="confirm_password" required><br><br>

<button type="submit">Register</button>

</form>

<?php endif; ?>

<a href="login.php">Already have an account? Login</a>

</div>

</body>
</html>