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

$sql = "SELECT category_id, category_name
        FROM category
        ORDER BY category_id DESC";

$res = mysqli_query($conn, $sql);

if (!$res) {
    die("Error loading categories.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Category List - Online Bookstore</title>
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
        <a class="active" href="../categories/category_list.php">Categories</a>
        <a href="../publishers/publisher_list.php">Publishers</a>
        <a href="../reports/report_sales.php">Reports</a>
        <a class="logout-link" href="../logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <section class="page-header">
        <div>
            <p class="eyebrow">Category Management</p>
            <h1>Category List</h1>
            <p>Manage book categories. Categories cannot be deleted while they are linked to books.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="category_add_form.php">+ Add New Category</a>
            <a class="btn secondary" href="category_search.php">Search Categories</a>
        </div>
    </section>

    <?php if ($msg != "") { ?>
        <div class="alert success"><?php echo h($msg); ?></div>
    <?php } ?>

    <section class="table-card">
        <div class="table-toolbar">
            <b>Categories</b>
            <span class="note">Edit and delete buttons use forms. Delete is protected by relationship checks.</span>
        </div>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td><?php echo intval($row["category_id"]); ?></td>
                        <td><b><?php echo h($row["category_name"]); ?></b></td>
                        <td class="action">
                            <form action="category_form.php" method="post">
                                <input type="hidden" name="category_id" value="<?php echo intval($row["category_id"]); ?>">
                                <input class="small" type="submit" value="Edit">
                            </form>

                            <form action="category_delete.php" method="post">
                                <input type="hidden" name="category_id" value="<?php echo intval($row["category_id"]); ?>">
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
