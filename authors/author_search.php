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
    $stmt = mysqli_prepare($conn, "SELECT author_id, author_name FROM author ORDER BY author_id DESC");
} else {
    $stmt = mysqli_prepare($conn, "SELECT author_id, author_name
                                  FROM author
                                  WHERE author_name LIKE ?
                                  ORDER BY author_id DESC");
    $like = "%" . $k . "%";
    mysqli_stmt_bind_param($stmt, "s", $like);
}

if (!$stmt) {
    die("Error preparing search query.");
}

mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Author Search - Online Bookstore</title>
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
        <a class="active" href="../authors/author_list.php">Authors</a>
        <a href="../categories/category_list.php">Categories</a>
        <a href="../publishers/publisher_list.php">Publishers</a>
        <a href="../reports/report_sales.php">Reports</a>
        <a class="logout-link" href="../logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <section class="page-header">
        <div>
            <p class="eyebrow">Author Management</p>
            <h1>Search Authors</h1>
            <p>Search by author name. The search keyword is protected using a prepared statement.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="author_add_form.php">+ Add New Author</a>
            <a class="btn secondary" href="author_list.php">Back to List</a>
        </div>
    </section>

    <section class="card">
        <form class="search-form" method="post" action="author_search.php">
            <div class="form-group">
                <label>Keyword</label>
                <input type="text" name="k" value="<?php echo h($k); ?>" placeholder="Type author name">
            </div>
            <input type="submit" value="Search">
            <a class="btn secondary" href="author_search.php">Clear</a>
        </form>
    </section>

    <section class="table-card">
        <div class="table-toolbar">
            <b>Results</b>
            <span class="note"><?php echo mysqli_num_rows($res); ?> record(s) found.</span>
        </div>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Author Name</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td><?php echo intval($row["author_id"]); ?></td>
                        <td><b><?php echo h($row["author_name"]); ?></b></td>
                        <td class="action">
                            <form action="author_form.php" method="post">
                                <input type="hidden" name="author_id" value="<?php echo intval($row["author_id"]); ?>">
                                <input class="small" type="submit" value="Edit">
                            </form>

                            <form action="author_delete.php" method="post">
                                <input type="hidden" name="author_id" value="<?php echo intval($row["author_id"]); ?>">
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
