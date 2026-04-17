<?php
include "config.php";

$res = mysqli_query($conn, "SELECT id,name,online FROM users");

$data = [];

while($row = mysqli_fetch_assoc($res)){
  $data[] = $row;
}

echo json_encode($data);
?>