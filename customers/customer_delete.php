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
        <a class="active" href="../customers/customer_list.php">Customers</a>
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
            <p class="eyebrow">Customer Management</p>
            <h1><?php echo h($title); ?></h1>
            <p><?php echo h($message); ?></p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="customer_list.php">Back to Customer List</a>
            <a class="btn secondary" href="../dashboard.php">Dashboard</a>
        </div>
    </section>
</main>

</body>
</html>
<?php
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["customer_id"])) {
    showMessage("No Customer Selected", "Please choose a customer from the customer list before deleting.");
}

$customer_id = intval($_POST["customer_id"]);

if ($customer_id <= 0) {
    showMessage("Invalid Customer", "The selected customer is not valid.");
}


$stmtCheck = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM orders WHERE customer_id = ?");
mysqli_stmt_bind_param($stmtCheck, "i", $customer_id);
mysqli_stmt_execute($stmtCheck);
$checkRes = mysqli_stmt_get_result($stmtCheck);
$row = mysqli_fetch_assoc($checkRes);
$orderCount = intval($row["total"] ?? 0);

if ($orderCount > 0) {
    showMessage("Cannot Delete Customer", "This customer has $orderCount order(s), so the customer must stay for order history.");
}

$stmtDelete = mysqli_prepare($conn, "DELETE FROM customer WHERE customer_id = ?");
mysqli_stmt_bind_param($stmtDelete, "i", $customer_id);

if (!mysqli_stmt_execute($stmtDelete)) {
    showMessage("Delete Error", "Unable to delete the customer.");
}

header("Location: customer_list.php?msg=" . urlencode("Customer deleted successfully."));
exit;
?>
