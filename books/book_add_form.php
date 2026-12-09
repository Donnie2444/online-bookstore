<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$msg = $_GET["msg"] ?? "";


$pubRes = mysqli_query($conn, "SELECT MIN(publisher_id) AS publisher_id, publisher_name
                               FROM publisher
                               GROUP BY publisher_name
                               ORDER BY publisher_name");


$catRes = mysqli_query($conn, "SELECT MIN(category_id) AS category_id, category_name
                               FROM category
                               GROUP BY category_name
                               ORDER BY category_name");


$authRes = mysqli_query($conn, "SELECT MIN(author_id) AS author_id, author_name
                                FROM author
                                GROUP BY author_name
                                ORDER BY author_name");

if (!$pubRes || !$catRes || !$authRes) {
    die("Error loading form data.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Book - Online Bookstore</title>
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
            <h1>Add New Book</h1>
            <p>Insert a book, connect it to one publisher, and select its authors and categories.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="book_list.php">Back to Book List</a>
            <a class="btn secondary" href="book_search.php">Search Books</a>
        </div>
    </section>

    <?php if ($msg != "") { ?>
        <div class="alert"><?php echo h($msg); ?></div>
    <?php } ?>

    <form class="card" action="book_insert.php" method="post">
        <h2 class="card-title">Book Information</h2>

        <div class="form-grid">
            <div class="form-group full">
                <label>Title</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" required>
            </div>

            <div class="form-group">
                <label>Publisher</label>
                <select name="publisher_id" required>
                    <option value="">-- Select Publisher --</option>
                    <?php while ($p = mysqli_fetch_assoc($pubRes)) { ?>
                        <option value="<?php echo intval($p["publisher_id"]); ?>">
                            <?php echo h($p["publisher_name"]); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number" name="price" step="0.01" min="0" required>
            </div>

            <div class="form-group">
                <label>Stock Quantity</label>
                <input type="number" name="stock_qty" value="0" min="0" required>
            </div>

            <div class="form-group">
                <label>Publish Year</label>
                <input type="number" name="publish_year" value="<?php echo date('Y'); ?>" min="1000" max="9999" required>
            </div>
        </div>

        <div class="form-group full" style="margin-top:18px;">
            <span class="form-label">Authors</span>
            <div class="checkbox-grid">
                <?php while ($a = mysqli_fetch_assoc($authRes)) { ?>
                    <label class="check-item">
                        <input type="checkbox" name="author_ids[]" value="<?php echo intval($a["author_id"]); ?>">
                        <?php echo h($a["author_name"]); ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="form-group full" style="margin-top:18px;">
            <span class="form-label">Categories</span>
            <div class="checkbox-grid">
                <?php while ($c = mysqli_fetch_assoc($catRes)) { ?>
                    <label class="check-item">
                        <input type="checkbox" name="category_ids[]" value="<?php echo intval($c["category_id"]); ?>">
                        <?php echo h($c["category_name"]); ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="form-actions">
            <input type="submit" name="add" value="Add Book">
            <a class="btn secondary" href="book_list.php">Cancel</a>
        </div>
    </form>

</main>

</body>
</html>
