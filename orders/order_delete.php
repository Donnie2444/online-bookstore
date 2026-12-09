<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function showError($title, $message) {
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
        <a class="active" href="order_list.php">Orders</a>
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
            <p class="eyebrow">Order Management</p>
            <h1><?php echo h($title); ?></h1>
            <p><?php echo h($message); ?></p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="order_list.php">Back to Orders</a>
        </div>
    </section>
</main>
</body>
</html>
<?php
}

if (!isset($_POST["order_id"])) {
    showError("No Order Selected", "Please choose an order from the order list.");
    exit;
}

$order_id = intval($_POST["order_id"]);

if ($order_id <= 0) {
    showError("Invalid Order", "The selected order ID is not valid.");
    exit;
}

mysqli_begin_transaction($conn);

try {
    
    $stmtOrder = mysqli_prepare($conn, "SELECT order_id FROM orders WHERE order_id = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmtOrder, "i", $order_id);
    mysqli_stmt_execute($stmtOrder);
    $resOrder = mysqli_stmt_get_result($stmtOrder);

    if (!$resOrder || mysqli_num_rows($resOrder) == 0) {
        throw new Exception("Order not found.");
    }

    
    $stmtItems = mysqli_prepare($conn, "SELECT book_id, quantity FROM order_item WHERE order_id = ?");
    mysqli_stmt_bind_param($stmtItems, "i", $order_id);
    mysqli_stmt_execute($stmtItems);
    $resItems = mysqli_stmt_get_result($stmtItems);

    if (!$resItems) {
        throw new Exception("Error reading order items.");
    }

    while ($item = mysqli_fetch_assoc($resItems)) {
        $book_id = intval($item["book_id"]);
        $quantity = intval($item["quantity"]);

        $stmtStock = mysqli_prepare($conn, "UPDATE book SET stock_qty = stock_qty + ? WHERE book_id = ?");
        mysqli_stmt_bind_param($stmtStock, "ii", $quantity, $book_id);

        if (!mysqli_stmt_execute($stmtStock)) {
            throw new Exception("Error returning stock.");
        }
    }

    
    $stmtDeleteItems = mysqli_prepare($conn, "DELETE FROM order_item WHERE order_id = ?");
    mysqli_stmt_bind_param($stmtDeleteItems, "i", $order_id);

    if (!mysqli_stmt_execute($stmtDeleteItems)) {
        throw new Exception("Error deleting order items.");
    }

    
    $stmtDeleteOrder = mysqli_prepare($conn, "DELETE FROM orders WHERE order_id = ?");
    mysqli_stmt_bind_param($stmtDeleteOrder, "i", $order_id);

    if (!mysqli_stmt_execute($stmtDeleteOrder)) {
        throw new Exception("Error deleting order.");
    }

    mysqli_commit($conn);
    header("Location: order_list.php?msg=" . urlencode("Order deleted successfully and stock was returned."));
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    showError("Order Not Deleted", $e->getMessage());
    exit;
}
?>
