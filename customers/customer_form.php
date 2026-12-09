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
            <a class="btn secondary" href="customer_list.php">Back to Customer List</a>
        </div>
    </section>
</main>

</body>
</html>
<?php
    exit;
}


$customer_id = intval($_POST["customer_id"] ?? 0);
$full_name = "";
$email = "";
$phone = "";
$address = "";
$pageTitle = "Add Customer";
$formAction = "customer_insert.php";
$buttonText = "Add Customer";


if ($customer_id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT customer_id, full_name, email, phone, address
                                  FROM customer
                                  WHERE customer_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $customer_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);

    if (!$row) {
        showMessage("Customer Not Found", "The selected customer does not exist.");
    }

    $full_name = $row["full_name"];
    $email = $row["email"];
    $phone = $row["phone"];
    $address = $row["address"];
    $pageTitle = "Edit Customer";
    $formAction = "customer_update.php";
    $buttonText = "Save Changes";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo h($pageTitle); ?> - Online Bookstore</title>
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
            <h1><?php echo h($pageTitle); ?></h1>
            <p>Add or update customer contact details. The save page uses prepared statements.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="customer_list.php">Back to List</a>
            <a class="btn secondary" href="customer_search.php">Search Customers</a>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title">Customer Information</h2>

        <form action="<?php echo h($formAction); ?>" method="post">
            <input type="hidden" name="customer_id" value="<?php echo intval($customer_id); ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?php echo h($full_name); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo h($email); ?>" required>
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?php echo h($phone); ?>" required>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" value="<?php echo h($address); ?>" required>
                </div>
            </div>

            <div class="form-actions">
                <input type="submit" name="btnSave" value="<?php echo h($buttonText); ?>">
                <a class="btn secondary" href="customer_list.php">Cancel</a>
            </div>
        </form>
    </section>
</main>

</body>
</html>
