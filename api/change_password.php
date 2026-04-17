<?php
include "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$old = $data['old'];
$new = $data['new'];

// 🔍 get current password
$res = mysqli_query($conn, "SELECT password FROM users WHERE id='$id'");
$row = mysqli_fetch_assoc($res);

if(!$row){
  echo "user not found";
  exit();
}

// 🔐 verify old password
if(password_verify($old, $row['password'])){

  $newPass = password_hash($new, PASSWORD_DEFAULT);

  mysqli_query($conn, "UPDATE users SET password='$newPass' WHERE id='$id'");

  echo "success";

}else{
  echo "wrong";
}
?>