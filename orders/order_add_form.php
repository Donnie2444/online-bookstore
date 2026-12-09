<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");


function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}


$csql = "SELECT customer_id, full_name
         FROM customer
         ORDER BY full_name";
$cres = mysqli_query($conn, $csql);

if (!$cres) {
    die("Error loading customers.");
}


$bsql = "SELECT book_id, title, price, stock_qty
         FROM book
         ORDER BY title";
$bres = mysqli_query($conn, $bsql);

if (!$bres) {
    die("Error loading books.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Order - Online Bookstore</title>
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
            <h1>Add New Order</h1>
            <p>Select one customer, one book, and the quantity. Stock will be reduced automatically after the order is saved.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="order_list.php">Order List</a>
            <a class="btn secondary" href="order_search.php">Search Orders</a>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title">Order Details</h2>

        <form action="order_add.php" method="post">
            <label>Customer</label>
            <select name="customer_id" required>
                <option value="">-- Select Customer --</option>
                <?php while ($c = mysqli_fetch_assoc($cres)) { ?>
                    <option value="<?php echo intval($c["customer_id"]); ?>">
                        <?php echo h($c["full_name"]); ?>
                    </option>
                <?php } ?>
            </select>

            <label>Book</label>
            <select name="book_id" required>
                <option value="">-- Select Book --</option>
                <?php
                $book_count = 0;
                while ($b = mysqli_fetch_assoc($bres)) {
                    $book_count++;
                ?>
                    <option value="<?php echo intval($b["book_id"]); ?>">
                        <?php echo h($b["title"]); ?>
                        — Price: <?php echo number_format(floatval($b["price"]), 2); ?>,
                        Stock: <?php echo intval($b["stock_qty"]); ?>
                    </option>
                <?php } ?>
            </select>

            <?php if ($book_count == 0) { ?>
                <p class="note">No books found. Add books before creating orders.</p>
            <?php } ?>

            <label>Quantity</label>
            <input type="number" name="quantity" value="1" min="1" required>

            <div class="form-actions">
                <input type="submit" name="add" value="Add Order">
                <a class="btn secondary" href="order_list.php">Cancel</a>
            </div>
        </form>
    </section>
</main>

</body>
</html>
