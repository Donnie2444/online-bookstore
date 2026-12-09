<?php
$dbhost = "127.0.0.1";
$dbuser = "root";
$dbpass = "";
$dbname = "online_bookstore";
$dbport = 3307;

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname, $dbport);

if (!$conn) {
    echo "Cannot connect to MySQL server!";
    echo "<br>Error: " . mysqli_connect_error();
    exit;
}

mysqli_set_charset($conn, "utf8mb4");
?>
