<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");
error_reporting(E_ALL);
ini_set("display_errors", 1);

function backMessage($message) {
    header("Location: publisher_list.php?msg=" . urlencode($message));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["save"])) {
    backMessage("Invalid access.");
}

$id = intval($_POST["publisher_id"] ?? 0);
$name = trim($_POST["publisher_name"] ?? "");
$email = trim($_POST["contact_email"] ?? "");

if ($id <= 0 || $name == "") {
    backMessage("Please enter valid publisher information.");
}

$stmtCheck = mysqli_prepare($conn, "SELECT publisher_id FROM publisher WHERE publisher_name = ? AND publisher_id <> ?");
mysqli_stmt_bind_param($stmtCheck, "si", $name, $id);
mysqli_stmt_execute($stmtCheck);
$resCheck = mysqli_stmt_get_result($stmtCheck);

if ($resCheck && mysqli_num_rows($resCheck) > 0) {
    backMessage("Another publisher with this name already exists.");
}

$stmt = mysqli_prepare($conn, "UPDATE publisher SET publisher_name = ?, contact_email = ? WHERE publisher_id = ?");
mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id);

if (!mysqli_stmt_execute($stmt)) {
    backMessage("Error updating publisher.");
}

backMessage("Publisher updated successfully.");
?>
