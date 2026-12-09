<?php


error_reporting(E_ALL);
ini_set("display_errors", 1);

include("includes/conn_inc.php");

$username  = "admin";
$password  = "admin123";
$full_name = "System Admin";
$role      = "admin";


$stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($res) > 0) {
    echo "Admin user already exists.<br>";
    echo "Username: admin<br>";
    echo "Now delete create_admin.php for security.";
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);


$stmt = mysqli_prepare($conn, "INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $username, $password_hash, $full_name, $role);
$res = mysqli_stmt_execute($stmt);

if (!$res) {
    echo "Error creating admin.";
    exit;
}

echo "Admin created successfully.<br>";
echo "Username: admin<br>";
echo "Password: admin123<br><br>";
echo "Important: delete create_admin.php now.";
?>
