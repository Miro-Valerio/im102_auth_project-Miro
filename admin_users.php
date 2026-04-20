<?php
require_once "auth_functions.php";
requireRole('admin');
include "db_connect.php";

$result = $conn->query("SELECT id, username, email, role FROM users");
?>

<!DOCTYPE html>
<html>
<head>
 <title>Manage Users</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <ul class="nav-links">
            <li><a href="admin_dashboard.php">Admin</a></li>
            <li><a href="posts.php">Posts</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <h1>User Management</h1>

    <table>
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>

<?php while($user = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $user['username']; ?></td>
    <td><?php echo $user['email']; ?></td>
    <td><?php echo $user['role']; ?></td>
    <td>
        <a href="change_role.php?id=<?php echo $user['id']; ?>&role=admin">Make Admin</a> |
        <a href="change_role.php?id=<?php echo $user['id']; ?>&role=editor">Make Editor</a>|
        <a href="change_role.php?id=<?php echo $user['id']; ?>&role=user">Make User</a>
    </td>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>