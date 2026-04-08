<?php
include "config.php";

// 🔥 INPUT
$email = $_POST['email'] ?? "";
$otp   = $_POST['otp'] ?? "";

// 🔒 CLEAN INPUT
$email = trim($email);
$otp   = trim($otp);

// ❌ EMPTY CHECK
if(empty($email) || empty($otp)){
    echo "All fields required ❌";
    exit();
}

// ❌ DIU EMAIL CHECK
if(!str_ends_with($email, "@diu.edu.bd")){
    echo "Invalid DIU email ❌";
    exit();
}

// 🔥 GET USER DATA
$sql = "SELECT otp, otp_expire FROM users WHERE email='$email' LIMIT 1";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) == 0){
    echo "User not found ❌";
    exit();
}

$user = mysqli_fetch_assoc($res);

// ❌ OTP NOT GENERATED
if(empty($user['otp'])){
    echo "No OTP requested ❌";
    exit();
}

// ❌ EXPIRE CHECK
if(time() > $user['otp_expire']){
    echo "OTP expired ⏰";
    exit();
}

// 🔥 IMPORTANT FIX (STRING SAFE COMPARE)
$dbOtp = trim((string)$user['otp']);
$inputOtp = trim((string)$otp);

if($dbOtp !== $inputOtp){
    echo "Invalid OTP ❌";
    exit();
}

// ✅ SUCCESS
mysqli_query($conn, "UPDATE users SET otp_verified=1 WHERE email='$email'");

echo "verified";
?>