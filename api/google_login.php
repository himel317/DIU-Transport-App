<?php
include "config.php";

// 🔥 input
$email = $_POST['email'] ?? "";

// ❌ empty check
if(empty($email)){
    echo "Email required ❌";
    exit();
}

// ❌ DIU email check
if(!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, "@diu.edu.bd")){
    echo "Use DIU Email ❌";
    exit();
}

// 🔐 secure input
$email = mysqli_real_escape_string($conn, $email);

// 🔍 check user
$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $user = mysqli_fetch_assoc($result);

    // 🔥 status check
    if($user['status'] == "approved"){

        // 🟢 ADD: online status
        mysqli_query($conn, "UPDATE users SET online=1 WHERE id=".$user['id']);

        echo "success|" . $user['id'] . "|" . $user['name'] . "|" . $user['student_id'] . "|" . $user['email'];

    } 
    else if($user['status'] == "pending"){
        echo "Waiting for admin approval ⏳";
    } 
    else{
        echo "Your account is rejected ❌";
    }

} else {

    // 🔥 AUTO REGISTER (optional)
    // name unknown, so default
    $name = "DIU User";
    $student_id = "AUTO-" . rand(1000,9999);
    $password = password_hash("google_login", PASSWORD_DEFAULT);
    $status = "pending";

    $insert = "INSERT INTO users (name, student_id, email, password, status)
               VALUES ('$name','$student_id','$email','$password','$status')";

    if(mysqli_query($conn, $insert)){
        echo "Registered via Google ✅ (Wait for approval)";
    } else {
        echo "Error ❌";
    }
}
?>