<?php
include("../includes/auth_check.php");
include("../includes/conn_inc.php");
error_reporting(E_ALL);
ini_set("display_errors", 1);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["publisher_id"])) {
    header("Location: publisher_list.php?msg=" . urlencode("No publisher selected."));
    exit;
}

$id = intval($_POST["publisher_id"]);
$stmt = mysqli_prepare($conn, "SELECT publisher_id, publisher_name, contact_email FROM publisher WHERE publisher_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (!$res || mysqli_num_rows($res) == 0) {
    header("Location: publisher_list.php?msg=" . urlencode("Publisher not found."));
    exit;
}

$row = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Publisher - Online Bookstore</title>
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
            <h1>Edit Publisher</h1>
            <p>Change the selected publisher information.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="publisher_list.php">Back to List</a>
        </div>
    </section>

    <form class="card" action="publisher_update.php" method="post">
        <h2 class="card-title">Publisher Information</h2>
        <input type="hidden" name="publisher_id" value="<?php echo intval($row["publisher_id"]); ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>Publisher Name</label>
                <input type="text" name="publisher_name" value="<?php echo h($row["publisher_name"]); ?>" required>
            </div>
            <div class="form-group">
                <label>Contact Email</label>
                <input type="email" name="contact_email" value="<?php echo h($row["contact_email"] ?? ""); ?>">
            </div>
        </div>
        <br>
        <input type="submit" name="save" value="Save Changes">
        <a class="btn secondary" href="publisher_list.php">Cancel</a>
    </form>
</main>
</body>
</html>
