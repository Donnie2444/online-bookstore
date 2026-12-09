<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

$msg = $_GET["msg"] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Online Bookstore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-card">
        <p class="eyebrow">Create Account</p>
        <h1>Join Bookstore</h1>
        <p>Create a staff account to access the bookstore management dashboard.</p>

        <?php if ($msg != "") { ?>
            <div class="alert"><?php echo htmlspecialchars($msg); ?></div>
        <?php } ?>

        <form action="register_process.php" method="post">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Register</button>
        </form>

        <div class="auth-link">
            Already have an account? <a href="login.php">Back to Login</a>
        </div>
    </div>
</div>

</body>
</html>
