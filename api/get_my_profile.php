<?php
include "config.php";

$id = $_GET['id'] ?? "";

if(empty($id)){
  echo json_encode(null);
  exit();
}

$sql = "SELECT name, student_id, email, phone, address, image 
        FROM users 
        WHERE id='$id' 
        LIMIT 1";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
  echo json_encode(mysqli_fetch_assoc($result));
}else{
  echo json_encode(null);
}
?>