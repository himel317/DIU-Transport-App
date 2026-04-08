<?php
include "config.php";

// 🔥 INPUT
$email = $_POST['email'] ?? "";
$password = $_POST['password'] ?? "";

// 🔒 sanitize
$email = trim($email);
$email = mysqli_real_escape_string($conn, $email);
$password = trim($password);

// ❌ empty check
if(empty($email) || empty($password)){
    echo "All fields required ❌";
    exit();
}

// ❌ DIU email only
if(!str_ends_with($email, "@diu.edu.bd")){
    echo "Invalid DIU email ❌";
    exit();
}

// 🔍 find user
$res = mysqli_query($conn, "SELECT otp_verified FROM users WHERE email='$email' LIMIT 1");

if(mysqli_num_rows($res) == 0){
    echo "User not found ❌";
    exit();
}

$user = mysqli_fetch_assoc($res);

// ❌ must verify OTP first
if($user['otp_verified'] != 1){
    echo "Verify OTP first ❌";
    exit();
}

// 🔐 hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// 🔥 update password + reset OTP
mysqli_query($conn, "
    UPDATE users 
    SET password='$hashed', otp=NULL, otp_expire=NULL, otp_verified=0 
    WHERE email='$email'
");

// ✅ done
echo "Password updated ✅";
?>