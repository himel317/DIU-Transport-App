<?php

// 🔥 DATABASE CONFIG
$host = "localhost";
$user = "root";
$password = "";
$database = "transport";

// 🔌 CONNECT
$conn = mysqli_connect($host, $user, $password, $database);

// ❌ ERROR CHECK
if (!$conn) {
    die("Database Connection Failed ❌");
}

// 🔥 UTF-8 SUPPORT (important for text)
mysqli_set_charset($conn, "utf8");

?>