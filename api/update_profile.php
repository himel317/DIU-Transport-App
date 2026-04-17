<?php
include "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$name = $data['name'];
$email = $data['email'];
$phone = $data['phone'];
$address = $data['address'];

// 🔐 security
$name = mysqli_real_escape_string($conn, $name);
$email = mysqli_real_escape_string($conn, $email);
$phone = mysqli_real_escape_string($conn, $phone);
$address = mysqli_real_escape_string($conn, $address);

$sql = "UPDATE users SET 
name='$name',
email='$email',
phone='$phone',
address='$address'
WHERE id='$id'";

if(mysqli_query($conn,$sql)){
  echo "success";
}else{
  echo "error";
}
?>