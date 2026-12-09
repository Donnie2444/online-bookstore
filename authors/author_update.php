<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function showMessage($title, $message, $backLink = "author_list.php") {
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

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["save"])) {
    showMessage("Invalid Access", "Please open this page from the Edit Author form.");
}

$id = intval($_POST["author_id"] ?? 0);
$name = trim($_POST["author_name"] ?? "");

if ($id <= 0 || $name == "") {
    showMessage("Invalid Data", "The selected author or name is not valid.");
}


$stmtCheck = mysqli_prepare($conn, "SELECT author_id FROM author WHERE author_name = ? AND author_id <> ?");
mysqli_stmt_bind_param($stmtCheck, "si", $name, $id);
mysqli_stmt_execute($stmtCheck);
$checkRes = mysqli_stmt_get_result($stmtCheck);

if (mysqli_num_rows($checkRes) > 0) {
    showMessage("Duplicate Author", "This author name already exists.", "author_list.php");
}

$stmtUpdate = mysqli_prepare($conn, "UPDATE author SET author_name = ? WHERE author_id = ?");
mysqli_stmt_bind_param($stmtUpdate, "si", $name, $id);

if (!mysqli_stmt_execute($stmtUpdate)) {
    showMessage("Update Error", "Unable to update the author.", "author_list.php");
}

header("Location: author_list.php?msg=" . urlencode("Author updated successfully."));
exit;
?>
