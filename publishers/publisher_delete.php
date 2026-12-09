<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");
error_reporting(E_ALL);
ini_set("display_errors", 1);

function backMessage($message) {
    header("Location: publisher_list.php?msg=" . urlencode($message));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["publisher_id"])) {
    backMessage("No publisher selected.");
}

$id = intval($_POST["publisher_id"]);

if ($id <= 0) {
    backMessage("Invalid publisher selected.");
}

$stmtCheck = mysqli_prepare($conn, "SELECT COUNT(*) AS total_books FROM book WHERE publisher_id = ?");
mysqli_stmt_bind_param($stmtCheck, "i", $id);
mysqli_stmt_execute($stmtCheck);
$resCheck = mysqli_stmt_get_result($stmtCheck);
$rowCheck = mysqli_fetch_assoc($resCheck);
$totalBooks = intval($rowCheck["total_books"] ?? 0);

if ($totalBooks > 0) {
    backMessage("Cannot delete this publisher because it is used by " . $totalBooks . " book(s).");
}

$stmt = mysqli_prepare($conn, "DELETE FROM publisher WHERE publisher_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
    backMessage("Error deleting publisher.");
}

backMessage("Publisher deleted successfully.");
?>
