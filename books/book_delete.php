<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function showMessage($title, $message) {
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo h($title); ?> - Online Bookstore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header class="topbar">
    <a class="brand" href="../dashboard.php">Online Bookstore</a>
    <nav class="nav">
        <a href="../dashboard.php">Dashboard</a>
        <a class="active" href="book_list.php">Books</a>
        <a href="../customers/customer_list.php">Customers</a>
        <a href="../orders/order_list.php">Orders</a>
        <a href="../authors/author_list.php">Authors</a>
        <a href="../categories/category_list.php">Categories</a>
        <a href="../publishers/publisher_list.php">Publishers</a>
        <a href="../reports/report_sales.php">Reports</a>
        <a class="logout-link" href="../logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <section class="page-header">
        <div>
            <p class="eyebrow">Book Management</p>
            <h1><?php echo h($title); ?></h1>
            <p><?php echo h($message); ?></p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="book_list.php">Back to Book List</a>
            <a class="btn secondary" href="../dashboard.php">Dashboard</a>
        </div>
    </section>
</main>

</body>
</html>
<?php
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["book_id"])) {
    showMessage("No Book Selected", "Please choose a book from the book list before deleting.");
}

$book_id = intval($_POST["book_id"]);

if ($book_id <= 0) {
    showMessage("Invalid Book", "The selected book is not valid.");
}


$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM order_item WHERE book_id = ?");
mysqli_stmt_bind_param($stmt, "i", $book_id);
mysqli_stmt_execute($stmt);
$chk = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($chk);
$count = intval($row["total"] ?? 0);

if ($count > 0) {
    showMessage("Cannot Delete This Book", "This book appears in $count order item(s), so it must stay in the order history.");
}

mysqli_begin_transaction($conn);

try {
    
    $stmtAuthor = mysqli_prepare($conn, "DELETE FROM book_author WHERE book_id = ?");
    mysqli_stmt_bind_param($stmtAuthor, "i", $book_id);
    if (!mysqli_stmt_execute($stmtAuthor)) {
        throw new Exception("Error deleting book authors.");
    }

    $stmtCategory = mysqli_prepare($conn, "DELETE FROM book_category WHERE book_id = ?");
    mysqli_stmt_bind_param($stmtCategory, "i", $book_id);
    if (!mysqli_stmt_execute($stmtCategory)) {
        throw new Exception("Error deleting book categories.");
    }

    
    $stmtBook = mysqli_prepare($conn, "DELETE FROM book WHERE book_id = ?");
    mysqli_stmt_bind_param($stmtBook, "i", $book_id);
    if (!mysqli_stmt_execute($stmtBook)) {
        throw new Exception("Error deleting book.");
    }

    mysqli_commit($conn);
    header("Location: book_list.php?msg=" . urlencode("Book deleted successfully."));
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    showMessage("Delete Error", $e->getMessage());
}
?>
