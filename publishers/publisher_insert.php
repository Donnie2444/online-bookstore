<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");
error_reporting(E_ALL);
ini_set("display_errors", 1);

function showMessage($message, $backLink = "publisher_add_form.php") {
    header("Location: " . $backLink . "?msg=" . urlencode($message));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["add"])) {
    showMessage("Invalid access.");
}

$name = trim($_POST["publisher_name"] ?? "");
$email = trim($_POST["contact_email"] ?? "");

if ($name == "") {
    showMessage("Please enter publisher name.");
}

$stmtCheck = mysqli_prepare($conn, "SELECT publisher_id FROM publisher WHERE publisher_name = ?");
mysqli_stmt_bind_param($stmtCheck, "s", $name);
mysqli_stmt_execute($stmtCheck);
$resCheck = mysqli_stmt_get_result($stmtCheck);

if ($resCheck && mysqli_num_rows($resCheck) > 0) {
    showMessage("Publisher already exists.");
}

$stmt = mysqli_prepare($conn, "INSERT INTO publisher (publisher_name, contact_email) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $name, $email);

if (!mysqli_stmt_execute($stmt)) {
    showMessage("Error inserting publisher.");
}

header("Location: publisher_list.php?msg=" . urlencode("Publisher added successfully."));
exit;
?>
