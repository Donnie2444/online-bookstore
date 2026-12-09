<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    $folder = basename(dirname($_SERVER["SCRIPT_NAME"]));
    $moduleFolders = array("books", "customers", "orders", "authors", "categories", "publishers", "reports");

    if (in_array($folder, $moduleFolders, true)) {
        header("Location: ../login.php?msg=" . urlencode("Please login first"));
    } else {
        header("Location: login.php?msg=" . urlencode("Please login first"));
    }
    exit;
}
?>
