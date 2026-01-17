<?php
session_start();
require("db.php");

$user_email = $_SESSION['user'];
$file = $_FILES['profile_pic'];

$allowed = ['jpg','jpeg','png','webp'];
$ext = strtolower(pathinfo(basename($file['name']), PATHINFO_EXTENSION));


if($file['size'] > 2 * 1024 * 1024){
    echo json_encode(["status"=>"fail","msg"=>"Max size 2MB"]);
    exit;
}

$new_name = "profile_".time()."_".rand(1000,9999).".".$ext;
$path = "../data/profile_pics/".$new_name;

if(move_uploaded_file($file['tmp_name'], $path)){
    $db->query("UPDATE user SET profile_pic='$new_name' WHERE email='$user_email'");
    echo json_encode(["status"=>"success","msg"=>"Profile picture updated"]);
}else{
    echo json_encode(["status"=>"fail","msg"=>"Upload failed"]);
}
?>