<?php
session_start();
require("../db.php");

$user_email = $_SESSION['user'];
$user_sql = "SELECT * FROM user WHERE email = '$user_email'";
$user_res = $db->query($user_sql);
$user_data = $user_res->fetch_assoc();

$user_id = $user_data['id'];
$total_storage = $user_data['storage'];

$tab_info = "user_" . $user_id;

?>
<h1 class="text-center mb-5 mt-2">Favourite Files</h1>
<div class="row">
  <?php

  $file_data_sql = "SELECT * FROM $tab_info WHERE favourite = 'yes'";
  $file_res = $db->query($file_data_sql);

  while ($file_array = $file_res->fetch_assoc()) {
    $fd_array =  pathinfo($file_array['file_name']);

    $file_nm = $fd_array['filename'];
    $file_ext = $fd_array['extension'];
    $file_bsnm = $fd_array['basename'];
    $display_name = strlen($file_nm) > 25 
    ? substr($file_nm, 0, 22) . "..." 
    : $file_nm;

    echo '
          
          <div class="col-md-4">
          <div class="d-flex border align-items-center  p-3 mb-3">
          <div class="me-3">';

    if ($file_ext == "mp4") {
      echo "<img src='./Images/video.png' alt='mp4' class='thumb'>";
    } else if ($file_ext == "pdf") {
      echo "<img src='./Images/pdf.png' alt='pdf' class='thumb'>";
    } else if ($file_ext == "txt") {
      echo "<img src='./Images/txt-file.png' alt='txt' class='thumb'>";
    } else if ($file_ext == "mp3") {
      echo "<img src='./Images/mp3.png' alt='mp3' class='thumb'>";
    } else if ($file_ext == "mpeg") {
      echo "<img src='./Images/mpeg-video-file.png' alt='mpeg' class='thumb'>";
    } else if ($file_ext == "docx" || $file_ext == "doc") {
      echo "<img src='./Images/doc.png' alt='docx' class='thumb'>";
    } else if ($file_ext == "pptx" || $file_ext == "ppt") {
      echo "<img src='./Images/ppt-open-file-format-with-pie-chart.png' alt='pptx' class='thumb'>";
    } else if ($file_ext == "xlsx" || $file_ext == "xls") {
      echo "<img src='./Images/xls.png' alt='xlxs' class='thumb'>";
    } else if ($file_ext == "web") {
      echo "<img src='./Images/video-folder.png' alt='web' class='thumb'>";
    } else if ($file_ext == "mov") {
      echo "<img src='./Images/mov.png' alt='mov' class='thumb'>";
    } else if ($file_ext == "wmv") {
      echo "<img src='./Images/wmv.png' alt='wmv' class='thumb'>";
    } else if ($file_ext == "zip") {
      echo "<img src='./Images/zip-folder.png' alt='zip' class='thumb'>";
    } else if ($file_ext == "jpg" || $file_ext == "jpeg" || $file_ext == "png" || $file_ext == "gif" || $file_ext == "webp") {
      echo "<img src='data/$tab_info/$file_bsnm' class='thumb'>";
    }

    echo '</div>
          <div class="w-100"><p>' . $display_name . '</p>
          <hr>
          <div class="d-flex justify-content-around align-items-center w-100">
          <a href="data/' . $tab_info . '/' . $file_bsnm . '" target="blank"><i class="fa fa-eye"></i></a>
          <a href="data/' . $tab_info . '/' . $file_bsnm . '" download><i class="fa fa-download"></i></a>
          <i class="fa fa-trash del pointer " id="' . $file_array['id'] . '" folder="' . $tab_info . '" file="' . $file_bsnm . '"></i>';
          if($file_array['favourite'] == "yes"){
            echo '<i class="fa fa-heart text-warning fav pointer" status="no" id="' . $file_array['id'] .'" folder="' . $tab_info . '"></i>';
          }else{
            echo '<i class="fa fa-heart text-secondary pointer fav " status="yes" id="' . $file_array['id'] .'" folder="' . $tab_info . '"></i>';
          }
          echo '</div>
          </div>
          </div>
          </div> 
          ';
  }
  ?>
</div>

<script>
  $(document).ready(function() {
    $(".del").each(function() {
      $(this).click(function() {
        var id = $(this).attr('id');
        var folder = $(this).attr('folder');
        var file = $(this).attr('file');
        var cd = $(this);
        $.ajax({
          type: "POST",
          url: "php/del_file.php",
          data: {
            id: id,
            folder: folder,
            file: file
          },
          success: function(response) {
            var obj = JSON.parse(response);


            if (obj.msg == "File Deleted Successfully") {

              var new_per = (obj.used_storage * 100) / <?php echo $total_storage ?>;
              $(".used_storage").html(obj.used_storage);
              $(".pro_br").css("width", new_per + "%");

              var div = document.createElement("DIV");
              div.className = "alert alert-success mt-3";
              div.innerHTML = obj.msg;
              $(".upload_msg").append(div);
              $(cd).parent().parent().parent().parent().remove();

              setTimeout(function() {
                $(".upload_msg").html("");
                $(".upload_pr").css("width", "0%");
                $(".upload_pr").html("");
              }, 3000)

            } else {
              var div = document.createElement("DIV");
              div.className = "alert alert-warning mt-3";
              div.innerHTML = obj.msg;
              $(".upload_msg").append(div);

              setTimeout(function() {
                $(".upload_msg").html("");
                $(".upload_pr").css("width", "0%");
                $(".upload_pr").html("");
              }, 3000)
            }
          }
        })
      })
    })

//Favourite Files
$(".fav").each(function(){
  $(this).click(function(){
    var fav_id = $(this).attr('id');
    var fav_status = $(this).attr('status');
    var fav_folder = $(this).attr('folder');
   $.ajax({
    type: "POST",
    url: "php/fav_file.php",
    data:{
      f_id: fav_id,
      f_status: fav_status,
      f_folder: fav_folder
    },
    success: function(response){
      if(response.trim() == "Success"){
        $('[p_link="my_files"]').click();
      }else{
        alert(response);
      }
    }
   })
  })
})

  })
</script>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title></title>
</head>
<style>.pointer {
  cursor: pointer;
}

.fa {
  transition: transform 0.2s ease;
}

.fa:hover {
  transform: scale(1.15);
}
</style>
<body>
  
</body>
</html>