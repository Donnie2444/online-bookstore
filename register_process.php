<?php
include("includes/conn_inc.php");

if (!isset($_POST["register"])) {
    header("Location: register.php?msg=" . urlencode("Invalid access"));
    exit;
}

$full_name = trim($_POST["full_name"] ?? "");
$username  = trim($_POST["username"] ?? "");
$password  = trim($_POST["password"] ?? "");

if ($full_name == "" || $username == "" || $password == "") {
    header("Location: register.php?msg=" . urlencode("Fill all fields"));
    exit;
}

if (strlen($password) < 6) {
    header("Location: register.php?msg=" . urlencode("Password must be at least 6 characters"));
    exit;
}


$stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$check = mysqli_stmt_get_result($stmt);

if (!$check) {
    header("Location: register.php?msg=" . urlencode("Database error"));
    exit;
}

if (mysqli_num_rows($check) > 0) {
    header("Location: register.php?msg=" . urlencode("Username already exists"));
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);
$role = "staff";


$stmt = mysqli_prepare($conn, "INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $username, $password_hash, $full_name, $role);
$res = mysqli_stmt_execute($stmt);

if (!$res) {
    header("Location: register.php?msg=" . urlencode("Registration failed"));
    exit;
}

header("Location: login.php?msg=" . urlencode("Account created. Please login."));
exit;
?>
