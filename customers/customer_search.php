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
    $stmt = mysqli_prepare($conn, "SELECT customer_id, full_name, email, phone, address
                                  FROM customer
                                  ORDER BY customer_id DESC");
} else {
    $stmt = mysqli_prepare($conn, "SELECT customer_id, full_name, email, phone, address
                                  FROM customer
                                  WHERE full_name LIKE ?
                                     OR email LIKE ?
                                     OR phone LIKE ?
                                  ORDER BY customer_id DESC");
    $like = "%" . $k . "%";
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
}

if (!$stmt) {
    die("Error preparing customer search.");
}

mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Search - Online Bookstore</title>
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
            <h1>Search Customers</h1>
            <p>Find customers by name, email, or phone number.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="customer_form.php">+ Add New Customer</a>
            <a class="btn secondary" href="customer_list.php">Back to List</a>
        </div>
    </section>

    <section class="card">
        <form class="search-form" method="post" action="customer_search.php">
            <div class="form-group">
                <label>Keyword</label>
                <input type="text" name="k" value="<?php echo h($k); ?>" placeholder="Name, email, or phone">
            </div>
            <input type="submit" value="Search">
            <a class="btn secondary" href="customer_search.php">Clear</a>
        </form>
    </section>

    <section class="table-card">
        <div class="table-toolbar">
            <b>Results</b>
            <span class="note"><?php echo mysqli_num_rows($res); ?> customer(s) found.</span>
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
