<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

function backToForm($message) {
    header("Location: book_add_form.php?msg=" . urlencode($message));
    exit;
}

if (!isset($_POST["add"])) {
    backToForm("Invalid access.");
}

$title = trim($_POST["title"] ?? "");
$isbn  = trim($_POST["isbn"] ?? "");
$price = floatval($_POST["price"] ?? 0);
$stock = intval($_POST["stock_qty"] ?? 0);
$year  = intval($_POST["publish_year"] ?? 0);
$publisher_id = intval($_POST["publisher_id"] ?? 0);

$category_ids = $_POST["category_ids"] ?? array();
$author_ids   = $_POST["author_ids"] ?? array();


$cleanAuthors = array();
foreach ($author_ids as $aid) {
    $aid = intval($aid);
    if ($aid > 0) {
        $cleanAuthors[] = $aid;
    }
}

$cleanCategories = array();
foreach ($category_ids as $cid) {
    $cid = intval($cid);
    if ($cid > 0) {
        $cleanCategories[] = $cid;
    }
}


if ($title == "" || $isbn == "") {
    backToForm("Title and ISBN are required.");
}

if ($price < 0 || $stock < 0) {
    backToForm("Price and stock cannot be negative.");
}

if ($year < 1000 || $year > 9999) {
    backToForm("Please enter a valid publish year.");
}

if ($publisher_id <= 0) {
    backToForm("Please select a publisher.");
}

if (count($cleanAuthors) == 0) {
    backToForm("Please select at least one author.");
}

if (count($cleanCategories) == 0) {
    backToForm("Please select at least one category.");
}

mysqli_begin_transaction($conn);

try {
    
    $stmt = mysqli_prepare($conn, "INSERT INTO book (title, isbn, price, stock_qty, publish_year, publisher_id)
                                  VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssdiii", $title, $isbn, $price, $stock, $year, $publisher_id);

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error inserting book.");
    }

    $book_id = mysqli_insert_id($conn);

    
    $stmtAuthor = mysqli_prepare($conn, "INSERT INTO book_author (book_id, author_id) VALUES (?, ?)");

    foreach ($cleanAuthors as $aid) {
        mysqli_stmt_bind_param($stmtAuthor, "ii", $book_id, $aid);
        if (!mysqli_stmt_execute($stmtAuthor)) {
            throw new Exception("Error inserting book author.");
        }
    }

    
    $stmtCategory = mysqli_prepare($conn, "INSERT INTO book_category (book_id, category_id) VALUES (?, ?)");

    foreach ($cleanCategories as $cid) {
        mysqli_stmt_bind_param($stmtCategory, "ii", $book_id, $cid);
        if (!mysqli_stmt_execute($stmtCategory)) {
            throw new Exception("Error inserting book category.");
        }
    }

    mysqli_commit($conn);
    header("Location: book_list.php?msg=" . urlencode("Book added successfully."));
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    backToForm($e->getMessage());
}
?>
