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
    $sql = "SELECT b.book_id, b.title, b.isbn, b.price, b.stock_qty, b.publish_year, p.publisher_name
            FROM book b
            LEFT JOIN publisher p ON b.publisher_id = p.publisher_id
            ORDER BY b.book_id DESC";

    $res = mysqli_query($conn, $sql);
} else {
    
    $like = "%" . $k . "%";

    $stmt = mysqli_prepare($conn, "SELECT b.book_id, b.title, b.isbn, b.price, b.stock_qty, b.publish_year, p.publisher_name
                                  FROM book b
                                  LEFT JOIN publisher p ON b.publisher_id = p.publisher_id
                                  WHERE b.title LIKE ? OR b.isbn LIKE ?
                                  ORDER BY b.book_id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
}

if (!$res) {
    die("Error searching books.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Books - Online Bookstore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header class="topbar">
    <a class="brand" href="../dashboard.php">Online Bookstore</a>
    <nav class="nav">
        <a href="../dashboard.php">Dashboard</a>
        <a class="active" href="book_list.php">Books</a>
        <a href="../customers/customer_list.php">Customers</a>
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
            <p class="eyebrow">Book Management</p>
            <h1>Search Books</h1>
            <p>Search by book title or ISBN. The search query uses a prepared statement.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="book_add_form.php">+ Add New Book</a>
            <a class="btn secondary" href="book_list.php">Back to List</a>
        </div>
    </section>

    <section class="card">
        <form class="search-form" method="post" action="book_search.php">
            <div class="form-group">
                <label>Keyword</label>
                <input type="text" name="k" placeholder="Title or ISBN" value="<?php echo h($k); ?>">
            </div>
            <input type="submit" value="Search">
            <a class="btn secondary" href="book_search.php">Reset</a>
        </form>
    </section>

    <section class="table-card">
        <div class="table-toolbar">
            <b>Results</b>
            <span class="badge"><?php echo mysqli_num_rows($res); ?> found</span>
        </div>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>ISBN</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Year</th>
                    <th>Publisher</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td><?php echo intval($row["book_id"]); ?></td>
                        <td><b><?php echo h($row["title"]); ?></b></td>
                        <td><?php echo h($row["isbn"]); ?></td>
                        <td><?php echo number_format(floatval($row["price"]), 2); ?></td>
                        <td><span class="badge"><?php echo intval($row["stock_qty"]); ?></span></td>
                        <td><?php echo intval($row["publish_year"]); ?></td>
                        <td><?php echo h($row["publisher_name"] ?? "No publisher"); ?></td>
                        <td class="action">
                            <form action="book_form.php" method="post">
                                <input type="hidden" name="book_id" value="<?php echo intval($row["book_id"]); ?>">
                                <input class="small" type="submit" value="Edit">
                            </form>

                            <form action="book_delete.php" method="post">
                                <input type="hidden" name="book_id" value="<?php echo intval($row["book_id"]); ?>">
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
