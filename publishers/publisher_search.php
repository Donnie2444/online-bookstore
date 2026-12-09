<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");
error_reporting(E_ALL);
ini_set("display_errors", 1);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$k = trim($_POST["k"] ?? "");

if ($k == "") {
    $res = mysqli_query($conn, "SELECT publisher_id, publisher_name, contact_email FROM publisher ORDER BY publisher_id DESC");
} else {
    $searchText = "%" . $k . "%";
    $stmt = mysqli_prepare($conn, "SELECT publisher_id, publisher_name, contact_email FROM publisher WHERE publisher_name LIKE ? OR contact_email LIKE ? ORDER BY publisher_id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $searchText, $searchText);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
}

if (!$res) {
    die("Error searching publishers.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Publishers - Online Bookstore</title>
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
        <a class="active" href="publisher_list.php">Publishers</a>
        <a href="../reports/report_sales.php">Reports</a>
        <a class="logout-link" href="../logout.php">Logout</a>
    </nav>
</header>
<main class="container">
    <section class="page-header">
        <div>
            <p class="eyebrow">Publisher Management</p>
            <h1>Search Publishers</h1>
            <p>Search by publisher name or contact email.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="publisher_list.php">Back to List</a>
        </div>
    </section>

    <form class="card" method="post" action="publisher_search.php">
        <h2 class="card-title">Search Form</h2>
        <div class="form-group">
            <label>Keyword</label>
            <input type="text" name="k" value="<?php echo h($k); ?>">
        </div>
        <br>
        <input type="submit" value="Search">
    </form>

    <section class="card">
        <h2 class="card-title">Results: <?php echo mysqli_num_rows($res); ?></h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Publisher Name</th>
                    <th>Contact Email</th>
                    <th>Action</th>
                </tr>
                <?php if (mysqli_num_rows($res) == 0) { ?>
                    <tr><td colspan="4">No results found.</td></tr>
                <?php } ?>
                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td><?php echo intval($row["publisher_id"]); ?></td>
                        <td><?php echo h($row["publisher_name"]); ?></td>
                        <td><?php echo h($row["contact_email"] ?? ""); ?></td>
                        <td class="action">
                            <form action="publisher_form.php" method="post">
                                <input type="hidden" name="publisher_id" value="<?php echo intval($row["publisher_id"]); ?>">
                                <input type="submit" value="Edit">
                            </form>
                            <form action="publisher_delete.php" method="post">
                                <input type="hidden" name="publisher_id" value="<?php echo intval($row["publisher_id"]); ?>">
                                <input class="danger" type="submit" value="Delete">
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
