<?php

session_start();
require("db.php");
$user_email = $_SESSION['user'];
$plan = $_POST['plan'];
$storage="";
$amount = $_POST['amount'];

if($plan == "Starter"){
 $storage=51200;
}
else if($plan == "Pro"){
 $storage=102400;
}
else if($plan == "Business"){
 $storage=0;
}

$purchase_date = DATE('Y-m-d');



$update = "UPDATE user SET plans='$plan', storage='$storage', purchase_date='$purchase_date' WHERE email='$user_email'";

if($db->query($update))
{
  header("Location:../profile.php");
}
else {
  echo "   updation failed";
}

