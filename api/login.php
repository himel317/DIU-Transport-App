<?php
include "config.php";

// 🔥 INPUT (ID or Email)
$input = $_POST['student_id'] ?? "";
$password = $_POST['password'] ?? "";

// 🔒 sanitize
$input = trim($input);
$password = trim($password);

// ❌ empty check
if(empty($input) || empty($password)){
    echo "All fields required ❌";
    exit();
}

// 🔐 prevent SQL injection
$input = mysqli_real_escape_string($conn, $input);

// 🔍 find user
$sql = "SELECT id, name, student_id, email, password, status 
        FROM users 
        WHERE student_id='$input' OR email='$input' 
        LIMIT 1";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
    echo "User not found ❌";
    exit();
}

$user = mysqli_fetch_assoc($result);

// 🔥 password check
$storedPassword = $user['password'];
$isValid = false;

// ✅ hashed password
if(password_verify($password, $storedPassword)){
    $isValid = true;
}
// ⚠️ old plain password (auto upgrade)
else if($password === $storedPassword){
    $isValid = true;

    // auto convert to hash
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET password='$newHash' WHERE id=".$user['id']);
}

if(!$isValid){
    echo "Wrong Password ❌";
    exit();
}

// 🔥 status check
if($user['status'] == "approved"){

    // 🟢 ADD: online status
    mysqli_query($conn, "UPDATE users SET online=1 WHERE id=".$user['id']);

    // 🔥 ADD: return ID also (important)
    echo "success|" . $user['id'] . "|" . $user['name'] . "|" . $user['student_id'] . "|" . $user['email'];

} 
else if($user['status'] == "pending"){
    echo "Waiting for admin approval ⏳";
} 
else{
    echo "Your request has been rejected ❌";
}
?>