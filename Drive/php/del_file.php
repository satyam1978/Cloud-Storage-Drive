<?php
session_start();
$user_email = $_SESSION['user'];
require("db.php");
$id = (int)$_POST['id'];
$folder = $_POST['folder'];
$file = basename($_POST['file']);

$del = unlink("../data/" .$folder. "/" . $file);

if ($del) {
  $del_sql = $db->query("DELETE FROM $folder WHERE id =$id");
  if ($del_sql) {
    $fs = "SELECT sum(file_size) AS uds FROM $folder";
    $response = $db->query($fs);
    $aa = $response->fetch_assoc();
    $total_space_used = round($aa['uds'],2);

    $update = "UPDATE user SET used_storage = '$total_space_used' WHERE email = '$user_email'";
    if ($db->query($update)) {
      echo json_encode(array("msg" => "File Deleted Successfully", "used_storage" => $total_space_used));
    } else {
      echo json_encode(array("msg" => "Could not Processed"));
    }
  } else {
    echo json_encode(array("msg" => "Failed"));
  }
} else {
  echo json_encode(array("msg" => "File Not Deleted"));
}
