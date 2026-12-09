<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");
error_reporting(E_ALL);
ini_set("display_errors", 1);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$sqlSum = "
SELECT
  COALESCE(SUM(oi.quantity * oi.unit_price), 0) AS total_revenue,
  COALESCE(SUM(oi.quantity), 0) AS total_items,
  (SELECT COUNT(*) FROM orders) AS total_orders
FROM order_item oi
";

$resSum = mysqli_query($conn, $sqlSum);

if (!$resSum) {
    die("Error loading summary.");
}

$sum = mysqli_fetch_assoc($resSum);
$totalRevenue = $sum["total_revenue"];
$totalItems = $sum["total_items"];
$totalOrders = $sum["total_orders"];

$sqlRecent = "
SELECT
  o.order_id,
  o.order_date,
  c.full_name,
  GROUP_CONCAT(CONCAT(b.title, ' (x', oi.quantity, ')') SEPARATOR ', ') AS books,
  SUM(oi.quantity) AS total_items,
  SUM(oi.quantity * oi.unit_price) AS total_amount
FROM orders o
JOIN customer c ON o.customer_id = c.customer_id
JOIN order_item oi ON o.order_id = oi.order_id
JOIN book b ON oi.book_id = b.book_id
GROUP BY o.order_id, o.order_date, c.full_name
ORDER BY o.order_id DESC
LIMIT 5
";

$resRecent = mysqli_query($conn, $sqlRecent);

if (!$resRecent) {
    die("Error loading recent orders.");
}

$sqlBest = "
SELECT
  b.book_id,
  b.title,
  COALESCE(p.publisher_name, '-') AS publisher_name,
  SUM(oi.quantity) AS qty_sold,
  SUM(oi.quantity * oi.unit_price) AS revenue
FROM order_item oi
JOIN book b ON oi.book_id = b.book_id
LEFT JOIN publisher p ON b.publisher_id = p.publisher_id
GROUP BY b.book_id, b.title, p.publisher_name
ORDER BY qty_sold DESC, revenue DESC
";

$resBest = mysqli_query($conn, $sqlBest);

if (!$resBest) {
    die("Error loading best selling books.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales Report - Online Bookstore</title>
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
        <a href="../categories/category_list.php">Categories</a>
        <a href="../publishers/publisher_list.php">Publishers</a>
        <a class="active" href="report_sales.php">Reports</a>
        <a class="logout-link" href="../logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <section class="page-header">
        <div>
            <p class="eyebrow">Reports</p>
            <h1>Sales Report</h1>
            <p>Summary of orders, sold items, revenue, recent orders, and best-selling books.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="../dashboard.php">Dashboard</a>
            <a class="btn secondary" href="../orders/order_list.php">Orders</a>
        </div>
    </section>

    <section class="dashboard-grid">
        <div class="stat-card">
            <h3>Total Orders</h3>
            <div class="stat-number"><?php echo intval($totalOrders); ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Items Sold</h3>
            <div class="stat-number"><?php echo intval($totalItems); ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Revenue</h3>
            <div class="stat-number">$<?php echo number_format($totalRevenue, 2); ?></div>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title">Recent Orders</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Order Date</th>
                    <th>Customer</th>
                    <th>Books</th>
                    <th>Total Items</th>
                    <th>Total Amount</th>
                </tr>
                <?php if (mysqli_num_rows($resRecent) == 0) { ?>
                    <tr><td colspan="6">No recent orders found.</td></tr>
                <?php } ?>
                <?php while ($row = mysqli_fetch_assoc($resRecent)) { ?>
                    <tr>
                        <td><?php echo intval($row["order_id"]); ?></td>
                        <td><?php echo h($row["order_date"]); ?></td>
                        <td><?php echo h($row["full_name"]); ?></td>
                        <td><?php echo h($row["books"]); ?></td>
                        <td><?php echo intval($row["total_items"]); ?></td>
                        <td>$<?php echo number_format($row["total_amount"], 2); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title">Best Selling Books</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>#</th>
                    <th>Book</th>
                    <th>Publisher</th>
                    <th>Quantity Sold</th>
                    <th>Revenue</th>
                </tr>
                <?php $i = 1; ?>
                <?php if (mysqli_num_rows($resBest) == 0) { ?>
                    <tr><td colspan="5">No books have been bought yet.</td></tr>
                <?php } ?>
                <?php while ($row = mysqli_fetch_assoc($resBest)) { ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo h($row["title"]); ?></td>
                        <td><?php echo h($row["publisher_name"]); ?></td>
                        <td><?php echo intval($row["qty_sold"]); ?></td>
                        <td>$<?php echo number_format($row["revenue"], 2); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </section>
</main>
</body>
</html>
