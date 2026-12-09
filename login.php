<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

$msg = $_GET["msg"] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Online Bookstore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-card">
        <p class="eyebrow">DBMS Project</p>
        <h1>Online Bookstore</h1>
        <p>Login to manage books, customers, orders, authors, categories, publishers, and reports.</p>

        <?php if ($msg != "") { ?>
            <div class="alert"><?php echo htmlspecialchars($msg); ?></div>
        <?php } ?>

        <form action="login_process.php" method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <div class="auth-link">
            New user? <a href="register.php">Create account</a>
        </div>
    </div>
</div>

</body>
</html>
