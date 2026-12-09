<?php

include("../includes/auth_check.php");
include("../includes/conn_inc.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);
mysqli_set_charset($conn, "utf8mb4");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function showMessage($title, $message, $backLink = "customer_form.php") {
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
        <a class="active" href="../customers/customer_list.php">Customers</a>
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
            <p class="eyebrow">Customer Management</p>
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

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["btnSave"])) {
    showMessage("Invalid Access", "Please open this page from the customer form.");
}

$full_name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$address = trim($_POST["address"] ?? "");

if ($full_name == "" || $email == "" || $phone == "" || $address == "") {
    showMessage("Missing Data", "Please fill in all customer fields.");
}


$stmtCheck = mysqli_prepare($conn, "SELECT customer_id, full_name
                                  FROM customer
                                  WHERE email = ? OR phone = ?");
mysqli_stmt_bind_param($stmtCheck, "ss", $email, $phone);
mysqli_stmt_execute($stmtCheck);
$checkRes = mysqli_stmt_get_result($stmtCheck);

if (mysqli_num_rows($checkRes) > 0) {
    showMessage("Customer Already Exists", "A customer with this email or phone already exists.", "customer_search.php");
}

$stmtInsert = mysqli_prepare($conn, "INSERT INTO customer (full_name, email, phone, address)
                                   VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmtInsert, "ssss", $full_name, $email, $phone, $address);

if (!mysqli_stmt_execute($stmtInsert)) {
    showMessage("Insert Error", "Unable to add the customer.");
}

header("Location: customer_list.php?msg=" . urlencode("Customer added successfully."));
exit;
?>
