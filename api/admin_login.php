<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ SAME FOLDER (IMPORTANT)
include "config.php";

// 🔥 INPUT
$username = $_POST['username'] ?? "";
$admin_id = $_POST['admin_id'] ?? "";
$password = $_POST['password'] ?? "";

// 👉 direct open
if(empty($username) && empty($admin_id) && empty($password)){
    echo "API Ready ✅";
    exit();
}

// ❌ empty check
if(empty($username) || empty($admin_id) || empty($password)){
    echo "All fields required ❌";
    exit();
}

// 🔐 safe
$username = mysqli_real_escape_string($conn, $username);
$admin_id = mysqli_real_escape_string($conn, $admin_id);
$password = mysqli_real_escape_string($conn, $password);

// 🔍 query
$sql = "SELECT * FROM admins 
        WHERE username='$username' 
        AND password='$password' 
        AND admin_id='$admin_id'";

$result = mysqli_query($conn, $sql);

// ❌ error check
if(!$result){
    echo "SQL Error ❌: " . mysqli_error($conn);
    exit();
}

// ✅ success
if(mysqli_num_rows($result) > 0){

    $admin = mysqli_fetch_assoc($result);

    echo "success|" . $admin['admin_id'] . "|" . $admin['username'];

} else {
    echo "Invalid username / ID / password ❌";
}
?>