<?php
include "config.php";

// only pending users
$sql = "SELECT * FROM users WHERE status='pending'";
$result = mysqli_query($conn, $sql);

$data = [];

if($result){
    while($row = mysqli_fetch_assoc($result)){
        $data[] = $row;
    }
}

// return JSON
echo json_encode($data);
?>