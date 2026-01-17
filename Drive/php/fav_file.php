<?php

require("db.php");

$id = (int)$_POST['f_id'];
$status = $_POST['f_status'];
$f_folder = $_POST['f_folder'];

$update = "UPDATE $f_folder SET favourite = '$status' WHERE id = $id";
if($db->query($update)){
  echo "Success";
}else{
  echo "Failed";
}


?>