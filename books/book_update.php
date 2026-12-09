<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

function goBackToList($message) {
    header("Location: book_list.php?msg=" . urlencode($message));
    exit;
}

if (!isset($_POST["save"])) {
    goBackToList("Invalid access.");
}

$book_id = intval($_POST["book_id"] ?? 0);
$title = trim($_POST["title"] ?? "");
$isbn  = trim($_POST["isbn"] ?? "");
$price = floatval($_POST["price"] ?? 0);
$stock_qty = intval($_POST["stock_qty"] ?? 0);
$publish_year = intval($_POST["publish_year"] ?? 0);
$publisher_id = intval($_POST["publisher_id"] ?? 0);

$author_ids = $_POST["author_ids"] ?? array();
$category_ids = $_POST["category_ids"] ?? array();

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


if ($book_id <= 0) {
    goBackToList("Invalid book selected.");
}

if ($title == "" || $isbn == "") {
    goBackToList("Title and ISBN are required.");
}

if ($price < 0 || $stock_qty < 0) {
    goBackToList("Price and stock cannot be negative.");
}

if ($publish_year < 1000 || $publish_year > 9999) {
    goBackToList("Please enter a valid publish year.");
}

if ($publisher_id <= 0) {
    goBackToList("Please select a publisher.");
}

if (count($cleanAuthors) == 0) {
    goBackToList("Please select at least one author.");
}

if (count($cleanCategories) == 0) {
    goBackToList("Please select at least one category.");
}

mysqli_begin_transaction($conn);

try {
    
    $stmt = mysqli_prepare($conn, "UPDATE book
                                  SET title = ?,
                                      isbn = ?,
                                      price = ?,
                                      stock_qty = ?,
                                      publish_year = ?,
                                      publisher_id = ?
                                  WHERE book_id = ?");
    mysqli_stmt_bind_param($stmt, "ssdiiii", $title, $isbn, $price, $stock_qty, $publish_year, $publisher_id, $book_id);

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error updating book.");
    }

    
    $stmtDeleteAuthor = mysqli_prepare($conn, "DELETE FROM book_author WHERE book_id = ?");
    mysqli_stmt_bind_param($stmtDeleteAuthor, "i", $book_id);
    if (!mysqli_stmt_execute($stmtDeleteAuthor)) {
        throw new Exception("Error deleting old book authors.");
    }

    
    $stmtInsertAuthor = mysqli_prepare($conn, "INSERT INTO book_author (book_id, author_id) VALUES (?, ?)");
    foreach ($cleanAuthors as $aid) {
        mysqli_stmt_bind_param($stmtInsertAuthor, "ii", $book_id, $aid);
        if (!mysqli_stmt_execute($stmtInsertAuthor)) {
            throw new Exception("Error inserting new book authors.");
        }
    }

    
    $stmtDeleteCategory = mysqli_prepare($conn, "DELETE FROM book_category WHERE book_id = ?");
    mysqli_stmt_bind_param($stmtDeleteCategory, "i", $book_id);
    if (!mysqli_stmt_execute($stmtDeleteCategory)) {
        throw new Exception("Error deleting old book categories.");
    }

    
    $stmtInsertCategory = mysqli_prepare($conn, "INSERT INTO book_category (book_id, category_id) VALUES (?, ?)");
    foreach ($cleanCategories as $cid) {
        mysqli_stmt_bind_param($stmtInsertCategory, "ii", $book_id, $cid);
        if (!mysqli_stmt_execute($stmtInsertCategory)) {
            throw new Exception("Error inserting new book categories.");
        }
    }

    mysqli_commit($conn);
    header("Location: book_list.php?msg=" . urlencode("Book updated successfully."));
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    goBackToList($e->getMessage());
}
?>
