<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$msg = $_GET["msg"] ?? "";

$sql = "SELECT customer_id, full_name, email, phone, address
        FROM customer
        ORDER BY customer_id DESC";

$res = mysqli_query($conn, $sql);

if (!$res) {
    die("Error loading customers.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer List - Online Bookstore</title>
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
            <h1>Customer List</h1>
            <p>View customer contact information and manage customer records.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="customer_form.php">+ Add New Customer</a>
            <a class="btn secondary" href="customer_search.php">Search Customers</a>
        </div>
    </section>

    <?php if ($msg != "") { ?>
        <div class="alert success"><?php echo h($msg); ?></div>
    <?php } ?>

    <section class="table-card">
        <div class="table-toolbar">
            <b>Customers</b>
            <span class="note">Customers with orders cannot be deleted.</span>
        </div>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td><?php echo intval($row["customer_id"]); ?></td>
                        <td><b><?php echo h($row["full_name"]); ?></b></td>
                        <td><?php echo h($row["email"]); ?></td>
                        <td><?php echo h($row["phone"]); ?></td>
                        <td><?php echo h($row["address"]); ?></td>
                        <td class="action">
                            <form action="customer_form.php" method="post">
                                <input type="hidden" name="customer_id" value="<?php echo intval($row["customer_id"]); ?>">
                                <input class="small" type="submit" value="Edit">
                            </form>

                            <form action="customer_delete.php" method="post">
                                <input type="hidden" name="customer_id" value="<?php echo intval($row["customer_id"]); ?>">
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
