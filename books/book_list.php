<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$msg = $_GET["msg"] ?? "";

$sql = "SELECT 
            b.book_id,
            b.title,
            b.isbn,
            b.price,
            b.stock_qty,
            b.publish_year,
            p.publisher_name,
            GROUP_CONCAT(DISTINCT a.author_name SEPARATOR ', ') AS authors,
            GROUP_CONCAT(DISTINCT c.category_name SEPARATOR ', ') AS categories
        FROM book b
        LEFT JOIN publisher p ON b.publisher_id = p.publisher_id
        LEFT JOIN book_author ba ON b.book_id = ba.book_id
        LEFT JOIN author a ON ba.author_id = a.author_id
        LEFT JOIN book_category bc ON b.book_id = bc.book_id
        LEFT JOIN category c ON bc.category_id = c.category_id
        GROUP BY 
            b.book_id,
            b.title,
            b.isbn,
            b.price,
            b.stock_qty,
            b.publish_year,
            p.publisher_name
        ORDER BY b.book_id DESC";

$res = mysqli_query($conn, $sql);

if (!$res) {
    die("Error loading books.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book List - Online Bookstore</title>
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
            <h1>Book List</h1>
            <p>View all books with their authors, categories, publisher, price, and stock quantity.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="book_add_form.php">+ Add New Book</a>
            <a class="btn secondary" href="book_search.php">Search Books</a>
        </div>
    </section>

    <?php if ($msg != "") { ?>
        <div class="alert success"><?php echo h($msg); ?></div>
    <?php } ?>

    <section class="table-card">
        <div class="table-toolbar">
            <b>Books</b>
            <span class="note">Edit and delete actions use POST forms.</span>
        </div>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>ISBN</th>
                    <th>Authors</th>
                    <th>Categories</th>
                    <th>Publisher</th>
                    <th>Year</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td><?php echo intval($row["book_id"]); ?></td>
                        <td><b><?php echo h($row["title"]); ?></b></td>
                        <td><?php echo h($row["isbn"]); ?></td>
                        <td><?php echo ($row["authors"] == "") ? "<span class='badge gray'>No author</span>" : h($row["authors"]); ?></td>
                        <td><?php echo ($row["categories"] == "") ? "<span class='badge gray'>No category</span>" : h($row["categories"]); ?></td>
                        <td><?php echo ($row["publisher_name"] == "") ? "<span class='badge gray'>No publisher</span>" : h($row["publisher_name"]); ?></td>
                        <td><?php echo intval($row["publish_year"]); ?></td>
                        <td><?php echo number_format(floatval($row["price"]), 2); ?></td>
                        <td><span class="badge"><?php echo intval($row["stock_qty"]); ?></span></td>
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
