<?php
include "config.php";

$id = $_POST['id'];

if(isset($_FILES['image'])){

  $file = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  $ext = pathinfo($file, PATHINFO_EXTENSION);
  $newName = "user_" . $id . "." . $ext;

  // folder create (safe)
  if(!is_dir("../uploads")){
    mkdir("../uploads",0777,true);
  }

  move_uploaded_file($tmp, "../uploads/" . $newName);

  mysqli_query($conn, "UPDATE users SET image='$newName' WHERE id='$id'");

  echo "success";

}else{
  echo "no file";
}
?>