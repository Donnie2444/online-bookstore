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
            <a class="btn" href="order_add_form.php">Back to Add Order</a>
            <a class="btn secondary" href="order_list.php">Order List</a>
        </div>
    </section>
</main>
</body>
</html>
<?php
}


if (!isset($_POST["add"])) {
    showError("Invalid Access", "This page must be opened from the Add Order form.");
    exit;
}


$customer_id = intval($_POST["customer_id"] ?? 0);
$book_id     = intval($_POST["book_id"] ?? 0);
$quantity    = intval($_POST["quantity"] ?? 0);

if ($customer_id <= 0 || $book_id <= 0 || $quantity <= 0) {
    showError("Invalid Data", "Please select a customer, select a book, and enter quantity greater than 0.");
    exit;
}

mysqli_begin_transaction($conn);

try {
    
    $stmtCustomer = mysqli_prepare($conn, "SELECT customer_id FROM customer WHERE customer_id = ?");
    mysqli_stmt_bind_param($stmtCustomer, "i", $customer_id);
    mysqli_stmt_execute($stmtCustomer);
    $resCustomer = mysqli_stmt_get_result($stmtCustomer);

    if (!$resCustomer || mysqli_num_rows($resCustomer) == 0) {
        throw new Exception("The selected customer was not found.");
    }

    
    $stmtBook = mysqli_prepare($conn, "SELECT stock_qty, price FROM book WHERE book_id = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmtBook, "i", $book_id);
    mysqli_stmt_execute($stmtBook);
    $resBook = mysqli_stmt_get_result($stmtBook);

    if (!$resBook || mysqli_num_rows($resBook) == 0) {
        throw new Exception("The selected book was not found.");
    }

    $book = mysqli_fetch_assoc($resBook);
    $current_stock = intval($book["stock_qty"]);
    $unit_price = floatval($book["price"]);

    if ($quantity > $current_stock) {
        throw new Exception("Insufficient stock. Available stock: " . $current_stock);
    }

    
    $stmtOrder = mysqli_prepare($conn, "INSERT INTO orders (order_date, customer_id) VALUES (CURDATE(), ?)");
    mysqli_stmt_bind_param($stmtOrder, "i", $customer_id);

    if (!mysqli_stmt_execute($stmtOrder)) {
        throw new Exception("Error adding order.");
    }

    $order_id = mysqli_insert_id($conn);

    
    $stmtItem = mysqli_prepare($conn, "INSERT INTO order_item (order_id, book_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmtItem, "iiid", $order_id, $book_id, $quantity, $unit_price);

    if (!mysqli_stmt_execute($stmtItem)) {
        throw new Exception("Error adding order item.");
    }

    
    $stmtStock = mysqli_prepare($conn, "UPDATE book SET stock_qty = stock_qty - ? WHERE book_id = ?");
    mysqli_stmt_bind_param($stmtStock, "ii", $quantity, $book_id);

    if (!mysqli_stmt_execute($stmtStock)) {
        throw new Exception("Error updating book stock.");
    }

    mysqli_commit($conn);
    header("Location: order_list.php?msg=" . urlencode("Order added successfully."));
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    showError("Order Not Saved", $e->getMessage());
    exit;
}
?>
