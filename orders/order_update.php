<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function simpleError($title, $message) {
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
    simpleError("No Order Selected", "Please choose an order from the order list.");
    exit;
}

$order_id = intval($_POST["order_id"]);


$stmtOrder = mysqli_prepare($conn, "SELECT order_id, order_date, customer_id FROM orders WHERE order_id = ?");
mysqli_stmt_bind_param($stmtOrder, "i", $order_id);
mysqli_stmt_execute($stmtOrder);
$resOrder = mysqli_stmt_get_result($stmtOrder);

if (!$resOrder || mysqli_num_rows($resOrder) == 0) {
    simpleError("Order Not Found", "The selected order does not exist.");
    exit;
}

$order = mysqli_fetch_assoc($resOrder);


$stmtItem = mysqli_prepare($conn, "SELECT book_id, quantity, unit_price FROM order_item WHERE order_id = ? LIMIT 1");
mysqli_stmt_bind_param($stmtItem, "i", $order_id);
mysqli_stmt_execute($stmtItem);
$resItem = mysqli_stmt_get_result($stmtItem);

$item = ["book_id" => "", "quantity" => "", "unit_price" => ""];
if ($resItem && mysqli_num_rows($resItem) > 0) {
    $item = mysqli_fetch_assoc($resItem);
}


$cres = mysqli_query($conn, "SELECT customer_id, full_name FROM customer ORDER BY full_name");
if (!$cres) {
    die("Error loading customers.");
}

$bres = mysqli_query($conn, "SELECT book_id, title, price, stock_qty FROM book ORDER BY title");
if (!$bres) {
    die("Error loading books.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Order - Online Bookstore</title>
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
            <h1>Edit Order #<?php echo intval($order["order_id"]); ?></h1>
            <p>Change the customer, book, quantity, or unit price. Stock will be corrected automatically.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="order_list.php">Cancel</a>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title">Edit Order Details</h2>

        <form method="post" action="order_update_save.php">
            <input type="hidden" name="order_id" value="<?php echo intval($order["order_id"]); ?>">

            <label>Order Date</label>
            <input type="date" name="order_date" value="<?php echo h($order["order_date"]); ?>" required>

            <label>Customer</label>
            <select name="customer_id" required>
                <option value="">-- Select Customer --</option>
                <?php while ($c = mysqli_fetch_assoc($cres)) { ?>
                    <option value="<?php echo intval($c["customer_id"]); ?>" <?php if (intval($c["customer_id"]) == intval($order["customer_id"])) echo "selected"; ?>>
                        <?php echo h($c["full_name"]); ?>
                    </option>
                <?php } ?>
            </select>

            <label>Book</label>
            <select name="book_id" required>
                <option value="">-- Select Book --</option>
                <?php while ($b = mysqli_fetch_assoc($bres)) { ?>
                    <option value="<?php echo intval($b["book_id"]); ?>" <?php if (intval($b["book_id"]) == intval($item["book_id"])) echo "selected"; ?>>
                        <?php echo h($b["title"]); ?>
                        — Price: <?php echo number_format(floatval($b["price"]), 2); ?>,
                        Stock: <?php echo intval($b["stock_qty"]); ?>
                    </option>
                <?php } ?>
            </select>

            <label>Quantity</label>
            <input type="number" name="quantity" value="<?php echo h($item["quantity"]); ?>" min="1" required>

            <label>Unit Price</label>
            <input type="number" step="0.01" name="unit_price" value="<?php echo h($item["unit_price"]); ?>" min="0" required>
            <p class="note">Unit price is stored in the order item, so old orders keep their price even if the book price changes later.</p>

            <div class="form-actions">
                <input type="submit" name="save" value="Save Changes">
                <a class="btn secondary" href="order_list.php">Cancel</a>
            </div>
        </form>
    </section>
</main>

</body>
</html>
