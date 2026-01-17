<?php

require("db.php");

if($_SERVER["REQUEST_METHOD"] == "POST")
{
  $email = $_POST["email"];

  $check = "SELECT email FROM user WHERE email = '$email'";
  $result = $db->query($check);
  if($result->num_rows !=0){
    echo "User Matched";
  } else {
    echo "No User Match";
  }
} else {
  die("Invalid request method");
}

?>