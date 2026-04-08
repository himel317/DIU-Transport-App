<?php
include "config.php";

if(isset($_POST['id']) && isset($_POST['status'])){

    $id = intval($_POST['id']);
    $status = $_POST['status'];

    // security: allow only specific values
    if($status !== "approved" && $status !== "rejected"){
        echo "Invalid status ❌";
        exit();
    }

    $sql = "UPDATE users SET status='$status' WHERE id=$id";

    if(mysqli_query($conn, $sql)){
        echo "Updated Successfully ✅";
    } else {
        echo "Database Error ❌";
    }

} else {
    echo "Invalid Request ❌";
}
?>