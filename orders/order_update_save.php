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

if (!isset($_POST["save"])) {
    showError("Invalid Access", "This page must be opened from the Edit Order form.");
    exit;
}

$order_id     = intval($_POST["order_id"] ?? 0);
$order_date   = trim($_POST["order_date"] ?? "");
$customer_id  = intval($_POST["customer_id"] ?? 0);
$new_book_id  = intval($_POST["book_id"] ?? 0);
$new_quantity = intval($_POST["quantity"] ?? 0);
$unit_price   = floatval($_POST["unit_price"] ?? 0);

if ($order_id <= 0 || $order_date == "" || $customer_id <= 0 || $new_book_id <= 0 || $new_quantity <= 0 || $unit_price < 0) {
    showError("Invalid Data", "Please enter valid order information.");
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

    
    $stmtCustomer = mysqli_prepare($conn, "SELECT customer_id FROM customer WHERE customer_id = ?");
    mysqli_stmt_bind_param($stmtCustomer, "i", $customer_id);
    mysqli_stmt_execute($stmtCustomer);
    $resCustomer = mysqli_stmt_get_result($stmtCustomer);

    if (!$resCustomer || mysqli_num_rows($resCustomer) == 0) {
        throw new Exception("Customer not found.");
    }

    
    $stmtOldItem = mysqli_prepare($conn, "SELECT book_id, quantity FROM order_item WHERE order_id = ? LIMIT 1 FOR UPDATE");
    mysqli_stmt_bind_param($stmtOldItem, "i", $order_id);
    mysqli_stmt_execute($stmtOldItem);
    $resOldItem = mysqli_stmt_get_result($stmtOldItem);

    if (!$resOldItem || mysqli_num_rows($resOldItem) == 0) {
        throw new Exception("Old order item not found.");
    }

    $oldItem = mysqli_fetch_assoc($resOldItem);
    $old_book_id = intval($oldItem["book_id"]);
    $old_quantity = intval($oldItem["quantity"]);

    
    $stmtNewBook = mysqli_prepare($conn, "SELECT stock_qty FROM book WHERE book_id = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmtNewBook, "i", $new_book_id);
    mysqli_stmt_execute($stmtNewBook);
    $resNewBook = mysqli_stmt_get_result($stmtNewBook);

    if (!$resNewBook || mysqli_num_rows($resNewBook) == 0) {
        throw new Exception("Selected book not found.");
    }

    $newBook = mysqli_fetch_assoc($resNewBook);
    $current_stock = intval($newBook["stock_qty"]);

    
    if ($old_book_id == $new_book_id) {
        $available_stock = $current_stock + $old_quantity;
    } else {
        $available_stock = $current_stock;
    }

    if ($new_quantity > $available_stock) {
        throw new Exception("Not enough stock. Available stock: " . $available_stock);
    }

    
    $stmtReturn = mysqli_prepare($conn, "UPDATE book SET stock_qty = stock_qty + ? WHERE book_id = ?");
    mysqli_stmt_bind_param($stmtReturn, "ii", $old_quantity, $old_book_id);
    if (!mysqli_stmt_execute($stmtReturn)) {
        throw new Exception("Error returning old stock.");
    }

    
    $stmtReduce = mysqli_prepare($conn, "UPDATE book SET stock_qty = stock_qty - ? WHERE book_id = ?");
    mysqli_stmt_bind_param($stmtReduce, "ii", $new_quantity, $new_book_id);
    if (!mysqli_stmt_execute($stmtReduce)) {
        throw new Exception("Error reducing new stock.");
    }

    
    $stmtUpdateOrder = mysqli_prepare($conn, "UPDATE orders SET order_date = ?, customer_id = ? WHERE order_id = ?");
    mysqli_stmt_bind_param($stmtUpdateOrder, "sii", $order_date, $customer_id, $order_id);
    if (!mysqli_stmt_execute($stmtUpdateOrder)) {
        throw new Exception("Error updating order.");
    }

    
    $stmtDeleteItem = mysqli_prepare($conn, "DELETE FROM order_item WHERE order_id = ?");
    mysqli_stmt_bind_param($stmtDeleteItem, "i", $order_id);
    if (!mysqli_stmt_execute($stmtDeleteItem)) {
        throw new Exception("Error deleting old order item.");
    }

    $stmtInsertItem = mysqli_prepare($conn, "INSERT INTO order_item (order_id, book_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmtInsertItem, "iiid", $order_id, $new_book_id, $new_quantity, $unit_price);
    if (!mysqli_stmt_execute($stmtInsertItem)) {
        throw new Exception("Error inserting new order item.");
    }

    mysqli_commit($conn);
    header("Location: order_list.php?msg=" . urlencode("Order updated successfully."));
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    showError("Order Not Updated", $e->getMessage());
    exit;
}
?>
