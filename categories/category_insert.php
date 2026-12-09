<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function showMessage($title, $message, $backLink = "category_add_form.php") {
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
            <a class="btn secondary" href="<?php echo h($backLink); ?>">Back</a>
        </div>
    </section>
</main>

</body>
</html>
<?php
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["add"])) {
    showMessage("Invalid Access", "Please open this page from the Add Category form.");
}

$name = trim($_POST["category_name"] ?? "");

if ($name == "") {
    showMessage("Missing Name", "Please enter the category name.");
}


$stmtCheck = mysqli_prepare($conn, "SELECT category_id FROM category WHERE category_name = ?");
mysqli_stmt_bind_param($stmtCheck, "s", $name);
mysqli_stmt_execute($stmtCheck);
$checkRes = mysqli_stmt_get_result($stmtCheck);

if (mysqli_num_rows($checkRes) > 0) {
    showMessage("Duplicate Category", "This category already exists.");
}


$stmtInsert = mysqli_prepare($conn, "INSERT INTO category (category_name) VALUES (?)");
mysqli_stmt_bind_param($stmtInsert, "s", $name);

if (!mysqli_stmt_execute($stmtInsert)) {
    showMessage("Insert Error", "Unable to add the category. Please try again.");
}

header("Location: category_list.php?msg=" . urlencode("Category added successfully."));
exit;
?>
