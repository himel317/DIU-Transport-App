<?php
include "config.php";

// 🔥 collect data
$name = $_POST['name'];
$student_id = $_POST['student_id'];
$department = $_POST['department'] ?? "";
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$password = $_POST['password'];

// ❌ empty check
if(empty($name) || empty($student_id) || empty($email) || empty($password)){
    echo "All fields required ❌";
    exit();
}

// 🔐 secure password hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 🔥 SQL injection basic protection
$name = mysqli_real_escape_string($conn, $name);
$student_id = mysqli_real_escape_string($conn, $student_id);
$email = mysqli_real_escape_string($conn, $email);

// 🔥 duplicate check
$check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' OR student_id='$student_id'");

if(mysqli_num_rows($check) > 0){
    echo "User already exists ❌";
    exit();
}

// 🔥 default status
$status = "pending";

// 🔥 insert (FIXED)
$sql = "INSERT INTO users 
(name, student_id, email, phone, address, password, department, status) 
VALUES 
('$name','$student_id','$email','$phone','$address','$hashed_password','$department','$status')";

if(mysqli_query($conn, $sql)){
    echo "Registration Successful ✅ (Wait for admin approval)";
} else {
    echo "Error ❌";
}
?>