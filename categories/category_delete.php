<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");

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
        <a href="../books/book_list.php">Books</a>
        <a href="../customers/customer_list.php">Customers</a>
        <a href="../orders/order_list.php">Orders</a>
        <a href="../authors/author_list.php">Authors</a>
        <a class="active" href="../categories/category_list.php">Categories</a>
        <a href="../publishers/publisher_list.php">Publishers</a>
        <a href="../reports/report_sales.php">Reports</a>
        <a class="logout-link" href="../logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <section class="page-header">
        <div>
            <p class="eyebrow">Category Management</p>
            <h1><?php echo h($title); ?></h1>
            <p><?php echo h($message); ?></p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="category_list.php">Back to List</a>
            <a class="btn secondary" href="../dashboard.php">Dashboard</a>
        </div>
    </section>
</main>

</body>
</html>
<?php
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["category_id"])) {
    showMessage("No Category Selected", "Please choose a category from the list before deleting.");
}

$id = intval($_POST["category_id"]);

if ($id <= 0) {
    showMessage("Invalid Category", "The selected category is not valid.");
}


$stmtCheck = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM book_category WHERE category_id = ?");
mysqli_stmt_bind_param($stmtCheck, "i", $id);
mysqli_stmt_execute($stmtCheck);
$checkRes = mysqli_stmt_get_result($stmtCheck);
$row = mysqli_fetch_assoc($checkRes);
$count = intval($row["total"] ?? 0);

if ($count > 0) {
    showMessage("Cannot Delete Category", "This category is linked to $count book(s). Edit or delete those books first.");
}

$stmtDelete = mysqli_prepare($conn, "DELETE FROM category WHERE category_id = ?");
mysqli_stmt_bind_param($stmtDelete, "i", $id);

if (!mysqli_stmt_execute($stmtDelete)) {
    showMessage("Delete Error", "Unable to delete the category.");
}

header("Location: category_list.php?msg=" . urlencode("Category deleted successfully."));
exit;
?>
