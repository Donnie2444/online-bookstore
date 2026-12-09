<?php
session_start();
include("includes/conn_inc.php");

if (!isset($_POST["login"])) {
    header("Location: login.php?msg=" . urlencode("Invalid access"));
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($username == "" || $password == "") {
    header("Location: login.php?msg=" . urlencode("Fill all fields"));
    exit;
}


$stmt = mysqli_prepare($conn, "SELECT user_id, username, password_hash, full_name, role FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (!$res || mysqli_num_rows($res) == 0) {
    header("Location: login.php?msg=" . urlencode("Wrong username or password"));
    exit;
}

$row = mysqli_fetch_assoc($res);

if (!password_verify($password, $row["password_hash"])) {
    header("Location: login.php?msg=" . urlencode("Wrong username or password"));
    exit;
}

$_SESSION["user_id"]   = $row["user_id"];
$_SESSION["username"]  = $row["username"];
$_SESSION["full_name"] = $row["full_name"];
$_SESSION["role"]      = $row["role"];

header("Location: dashboard.php");
exit;
?>
