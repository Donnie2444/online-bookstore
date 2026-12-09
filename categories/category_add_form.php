<?php

include("../includes/auth_check.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Category - Online Bookstore</title>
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
            <h1>Add New Category</h1>
            <p>Create a new category record. The insert page will check duplicates safely.</p>
        </div>
        <div class="page-actions">
            <a class="btn secondary" href="category_list.php">Back to List</a>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title">Category Information</h2>

        <form action="category_insert.php" method="post">
            <div class="form-grid">
                <div class="form-group full">
                    <label>Category Name</label>
                    <input type="text" name="category_name" required>
                </div>
            </div>

            <div class="form-actions">
                <input type="submit" name="add" value="Add Category">
                <a class="btn secondary" href="category_list.php">Cancel</a>
            </div>
        </form>
    </section>
</main>

</body>
</html>
