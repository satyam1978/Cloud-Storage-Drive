<?php

require("db.php");
// var_dump($_POST);


if($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $act = $_POST['act'];

    
    $check = "SELECT * FROM user WHERE email ='$email' AND activation_code ='$act'";
    $result = $db->query($check);

    if($result->num_rows != 0){

        
        $update = "UPDATE user SET status ='active' WHERE email ='$email'";

        if($db->query($update)){
            // 
            
            $get_id = "SELECT id FROM user WHERE email = '$email'";
            $id_res = $db->query($get_id);
            $id_array = $id_res->fetch_assoc();//give array
            $user_table_name= "user_" .$id_array['id'];

            $create_user_table = "CREATE TABLE $user_table_name(
            id INT(11) NOT NULL AUTO_INCREMENT,
            file_name VARCHAR(255),
            file_size VARCHAR(100),
            favourite VARCHAR(100) DEFAULT 'no',
            date_time DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY(id)
            )";
            if($db->query( $create_user_table)){
                //Making folder

                if(mkdir("../data/".$user_table_name)){
                    echo "active";
                }else{
                    echo "folder not created";
                }

            }else{
                echo "table not created";
            }
        } else {
            echo "error updating";
        }

    } else {
        echo "Invalid code!";
    }

} else {
    echo "Unauthorized access";
}

?>
