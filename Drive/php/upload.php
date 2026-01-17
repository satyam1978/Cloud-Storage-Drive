<?php
session_start();
// var_dump($_SESSION['user']);
require("db.php");
if (!isset($_FILES['data'])) {
  echo "No file received!";
  exit;
}
$user_email = $_SESSION['user'];
$file = $_FILES['data'];
$filename = basename($_FILES['data']['name']);
$filename = strtolower($file['name']);
$location = $file['tmp_name'];
$filesize = round($file['size'] / 1024 / 1024, 2);



$get_detail = "SELECT * FROM user WHERE email='$user_email'";
$res = $db->query($get_detail);
$user_data = $res->fetch_assoc();
$user_id_folder = "user_" . $user_data['id'];

$total_storage = $user_data['storage'];
$occupied_storage = $user_data['used_storage'];

$free_storage = $total_storage - $occupied_storage;


if (file_exists("../data/" . $user_id_folder . "/" . $filename)) {
  echo json_encode(array("msg" => "File Already Exist"));
} else {
  if (move_uploaded_file($location, "../data/" . $user_id_folder . "/" . $filename)) {
    $file_store = "INSERT INTO $user_id_folder(file_name,file_size)VALUES('$filename','$filesize')";
    if ($db->query($file_store)) {
      $fs = "SELECT sum(file_size) AS uds FROM $user_id_folder";
      $response = $db->query($fs);
      $aa = $response->fetch_assoc();
      $total_space_used = round($aa['uds'], 2);

      $update = "UPDATE user SET used_storage = '$total_space_used' WHERE email = '$user_email'";
      if ($db->query($update)) {

        //json
        echo json_encode(array("msg" => "File Uploaded Successfully", "used_storage" => $total_space_used));
      } else {

        echo json_encode(array("msg" => "Used storage not updated"));
      }
    } else {

      echo json_encode(array("msg" => "Updation Failed!"));
    }
  } else {

    echo json_encode(array("msg" => "Upload Failed!"));
  }
}
