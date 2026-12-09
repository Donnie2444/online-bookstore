<?php
include("../includes/auth_check.php");
error_reporting(E_ALL);
ini_set("display_errors", 1);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$msg = $_GET["msg"] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Publisher - Online Bookstore</title>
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
            <h1>Add New Publisher</h1>
            <p>Insert the publisher details used by books.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="publisher_list.php">Back to List</a>
        </div>
    </section>

    <?php if ($msg != "") { ?>
        <div class="alert"><?php echo h($msg); ?></div>
    <?php } ?>

    <form class="card" action="publisher_insert.php" method="post">
        <h2 class="card-title">Publisher Information</h2>
        <div class="form-grid">
            <div class="form-group">
                <label>Publisher Name</label>
                <input type="text" name="publisher_name" required>
            </div>
            <div class="form-group">
                <label>Contact Email</label>
                <input type="email" name="contact_email">
            </div>
        </div>
        <br>
        <input type="submit" name="add" value="Add Publisher">
        <a class="btn secondary" href="publisher_list.php">Cancel</a>
    </form>
</main>
</body>
</html>
