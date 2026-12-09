<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function showMessage($title, $message) {
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo h($title); ?> - Online Bookstore</title>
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
            <h1><?php echo h($title); ?></h1>
            <p><?php echo h($message); ?></p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="category_list.php">Back to List</a>
        </div>
    </section>
</main>

</body>
</html>
<?php
    exit;
}


$id = intval($_POST["category_id"] ?? 0);

if ($id <= 0) {
    showMessage("No Category Selected", "Please choose a category from the list before editing.");
}

$stmt = mysqli_prepare($conn, "SELECT category_id, category_name FROM category WHERE category_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);

if (!$row) {
    showMessage("Category Not Found", "The selected category does not exist.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Category - Online Bookstore</title>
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
            <h1>Edit Category</h1>
            <p>Update the selected category. The update page also checks duplicate names safely.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="category_list.php">Back to List</a>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title">Category Information</h2>

        <form action="category_update.php" method="post">
            <input type="hidden" name="category_id" value="<?php echo intval($row["category_id"]); ?>">

            <div class="form-grid">
                <div class="form-group full">
                    <label>Category Name</label>
                    <input type="text" name="category_name" value="<?php echo h($row["category_name"]); ?>" required>
                </div>
            </div>

            <div class="form-actions">
                <input type="submit" name="save" value="Save Changes">
                <a class="btn secondary" href="category_list.php">Cancel</a>
            </div>
        </form>
    </section>
</main>

</body>
</html>
