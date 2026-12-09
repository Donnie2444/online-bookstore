<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$k = trim($_POST["k"] ?? "");

if ($k == "") {
    
    $sql = "SELECT
                o.order_id,
                o.order_date,
                c.full_name,
                GROUP_CONCAT(CONCAT(b.title, ' x ', oi.quantity) SEPARATOR ', ') AS items,
                SUM(oi.quantity * oi.unit_price) AS total_amount
            FROM orders o
            JOIN customer c ON o.customer_id = c.customer_id
            LEFT JOIN order_item oi ON o.order_id = oi.order_id
            LEFT JOIN book b ON oi.book_id = b.book_id
            GROUP BY o.order_id, o.order_date, c.full_name
            ORDER BY o.order_id DESC";
    $res = mysqli_query($conn, $sql);
} else {
    
    $like = "%" . $k . "%";

    $sql = "SELECT
                o.order_id,
                o.order_date,
                c.full_name,
                GROUP_CONCAT(CONCAT(b.title, ' x ', oi.quantity) SEPARATOR ', ') AS items,
                SUM(oi.quantity * oi.unit_price) AS total_amount
            FROM orders o
            JOIN customer c ON o.customer_id = c.customer_id
            LEFT JOIN order_item oi ON o.order_id = oi.order_id
            LEFT JOIN book b ON oi.book_id = b.book_id
            WHERE c.full_name LIKE ?
               OR o.order_date LIKE ?
               OR CAST(o.order_id AS CHAR) LIKE ?
               OR b.title LIKE ?
            GROUP BY o.order_id, o.order_date, c.full_name
            ORDER BY o.order_id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $like, $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
}

if (!$res) {
    die("Error searching orders.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Orders - Online Bookstore</title>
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
            <h1>Search Orders</h1>
            <p>Search by order ID, order date, customer name, or book title.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="order_list.php">Order List</a>
            <a class="btn" href="order_add_form.php">+ Add New Order</a>
        </div>
    </section>

    <section class="card">
        <form method="post" action="order_search.php" class="search-form">
            <label>Search keyword</label>
            <input type="text" name="k" value="<?php echo h($k); ?>" placeholder="Example: customer name, book title, date, or order ID">
            <div class="form-actions">
                <input type="submit" value="Search">
                <a class="btn secondary" href="order_search.php">Clear</a>
            </div>
        </form>
    </section>

    <section class="table-card">
        <div class="table-toolbar">
            <b>Results: <?php echo mysqli_num_rows($res); ?></b>
            <span class="note">Search uses prepared statements.</span>
        </div>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td><?php echo intval($row["order_id"]); ?></td>
                        <td><?php echo h($row["order_date"]); ?></td>
                        <td><b><?php echo h($row["full_name"]); ?></b></td>
                        <td><?php echo ($row["items"] == "") ? "<span class='badge gray'>No items</span>" : h($row["items"]); ?></td>
                        <td><?php echo number_format(floatval($row["total_amount"]), 2); ?></td>
                        <td class="action">
                            <form action="order_update.php" method="post">
                                <input type="hidden" name="order_id" value="<?php echo intval($row["order_id"]); ?>">
                                <input class="small" type="submit" value="Edit">
                            </form>

                            <form action="order_delete.php" method="post">
                                <input type="hidden" name="order_id" value="<?php echo intval($row["order_id"]); ?>">
                                <input class="danger small" type="submit" value="Delete">
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </section>
</main>

</body>
</html>
