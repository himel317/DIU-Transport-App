<?php
include "config.php";

$username = $_POST['username'];
$admin_id = $_POST['admin_id'];
$password = $_POST['password'];

$errors = [];

// password validation
if (!preg_match("/[a-z]/", $password)) {
    $errors[] = "Must contain small letter";
}
if (!preg_match("/[A-Z]/", $password)) {
    $errors[] = "Must contain capital letter";
}
if (!preg_match("/[0-9]/", $password)) {
    $errors[] = "Must contain number";
}
if (!preg_match("/[\W_]/", $password)) {
    $errors[] = "Must contain symbol";
}
if (strlen($password) < 8) {
    $errors[] = "Minimum 8 characters required";
}

if (!empty($errors)) {
    echo implode(", ", $errors);
    exit();
}

// 🔥 main login check (3 field)
$sql = "SELECT * FROM admins 
        WHERE username='$username' 
        AND password='$password'
        AND admin_id='$admin_id'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    echo "success|" . $admin_id . "|" . $username;

} else {
    echo "Invalid username / ID / password ❌";
}
?>