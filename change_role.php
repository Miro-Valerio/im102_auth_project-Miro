<?php
require_once "auth_functions.php";
requireRole('admin');
include "db_connect.php";

$id = $_GET['id'];
$role = $_GET['role'];

$stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
$stmt->bind_param("si", $role, $id);
$stmt->execute();

header("Location: admin_users.php");
exit();