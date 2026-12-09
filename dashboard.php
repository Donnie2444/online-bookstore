<?php


error_reporting(E_ALL);
ini_set("display_errors", 1);

include("includes/auth_check.php");
include("includes/conn_inc.php");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}


function getCount($conn, $table) {
    $allowedTables = array("book", "customer", "orders", "author", "category", "publisher");

    if (!in_array($table, $allowedTables, true)) {
        return 0;
    }

    $sql = "SELECT COUNT(*) AS total FROM `$table`";
    $res = mysqli_query($conn, $sql);

    if (!$res) {
        return 0;
    }

    $row = mysqli_fetch_assoc($res);
    return intval($row["total"]);
}

$bookCount      = getCount($conn, "book");
$customerCount  = getCount($conn, "customer");
$orderCount     = getCount($conn, "orders");
$authorCount    = getCount($conn, "author");
$categoryCount  = getCount($conn, "category");
$publisherCount = getCount($conn, "publisher");

$fullName = $_SESSION["full_name"] ?? "User";
$role     = $_SESSION["role"] ?? "staff";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Bookstore - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="topbar">
    <a class="brand" href="dashboard.php">Online Bookstore</a>
    <nav class="nav">
        <a class="active" href="dashboard.php">Dashboard</a>
        <a href="books/book_list.php">Books</a>
        <a href="customers/customer_list.php">Customers</a>
        <a href="orders/order_list.php">Orders</a>
        <a href="authors/author_list.php">Authors</a>
        <a href="categories/category_list.php">Categories</a>
        <a href="publishers/publisher_list.php">Publishers</a>
        <a href="reports/report_sales.php">Reports</a>
        <a class="logout-link" href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">

    <section class="page-header">
        <div>
            <p class="eyebrow">Dashboard</p>
            <h1>Welcome, <?php echo h($fullName); ?></h1>
            <p>You are logged in as <b><?php echo h($role); ?></b>. Use this page to move between the project modules.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="books/book_add_form.php">+ Add Book</a>
            <a class="btn secondary" href="books/book_search.php">Search Books</a>
        </div>
    </section>

    <section class="dashboard-grid">
        <div class="stat-card">
            <h3>Total Books</h3>
            <div class="stat-number"><?php echo $bookCount; ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Customers</h3>
            <div class="stat-number"><?php echo $customerCount; ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Orders</h3>
            <div class="stat-number"><?php echo $orderCount; ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Authors</h3>
            <div class="stat-number"><?php echo $authorCount; ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Categories</h3>
            <div class="stat-number"><?php echo $categoryCount; ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Publishers</h3>
            <div class="stat-number"><?php echo $publisherCount; ?></div>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title">Management Menu</h2>
        <div class="menu-grid">
            <a class="menu-tile" href="books/book_list.php">
                <b>Manage Books</b>
                <span>Add, edit, search, and delete book records.</span>
            </a>
            <a class="menu-tile" href="customers/customer_list.php">
                <b>Manage Customers</b>
                <span>View customer information and customer actions.</span>
            </a>
            <a class="menu-tile" href="orders/order_list.php">
                <b>Manage Orders</b>
                <span>Create and review customer orders.</span>
            </a>
            <a class="menu-tile" href="authors/author_list.php">
                <b>Manage Authors</b>
                <span>Control author records used by books.</span>
            </a>
            <a class="menu-tile" href="categories/category_list.php">
                <b>Manage Categories</b>
                <span>Organize books by category.</span>
            </a>
            <a class="menu-tile" href="publishers/publisher_list.php">
                <b>Manage Publishers</b>
                <span>Manage publisher information.</span>
            </a>
            <a class="menu-tile" href="reports/report_sales.php">
                <b>Sales Report</b>
                <span>Open the project report page.</span>
            </a>
        </div>
    </section>

    <div class="footer-note">DBMS Project - Online Bookstore</div>

</main>

</body>
</html>
