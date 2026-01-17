<?php
session_start();
require("db.php");

// var_dump($_POST);


if($_SERVER["REQUEST_METHOD"] == "POST")
{
  $email = $_POST["email"];
  $password =md5($_POST["psw"]);

  $check = "SELECT * FROM user WHERE email = '$email' AND password = '$password'";
  $log_val = $db->query($check);
  if($log_val->num_rows !=0){
    $user = $log_val->fetch_assoc();

        // Store session values
        $_SESSION['user'] = $email;
        $_SESSION['email']   = $user['email'];
        $_SESSION['status']  = "loggedin";

       
   
    echo "User Matched";
  } else {
    echo "Invalid Password";
  }
} else {
  die("Invalid request method");
}

?>