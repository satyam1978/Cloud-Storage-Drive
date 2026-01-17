<?php

session_start();

if (empty($_SESSION['user'])) {
  header("Location:login.php");
}

require("php/db.php");
$user_email = $_SESSION['user'];
$user_sql = "SELECT * FROM user WHERE email = '$user_email'";
$user_res = $db->query($user_sql);
$user_data = $user_res->fetch_assoc();
$user_name = $user_data['full_name'];
$total_storage = $user_data['storage'];
$storage_gb = round($total_storage / 1024, 0);
$used_storage = round($user_data['used_storage'], 2);
// $used_storage_gb = round($used_storage / 1025,0);
$per = round(($used_storage * 100) / $total_storage, 2);
$user_id = $user_data['id'];
$tab_info = "user_" . $user_id;
$free_storage = $total_storage - $used_storage;
$plan = $user_data['plans'];
$plan_status = "";

//Profile Pic
$profile_pic = $user_data['profile_pic']
  ? "data/profile_pics/" . $user_data['profile_pic']
  : "assets/default_user.png";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>STP DRIVE</title>
  <link rel="stylesheet" href="CSS/bootstrap.min.css">
  <script src="Js/bootstrap.bundle.min.js"></script>
  <script src="Js/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <style>
    .main-container {
      width: 100%;
      height: 100vh;
    }

    .left {
      width: 17%;
      height: 100%;
      background-color: #080429;
    }

    .right {
      width: 83%;
      height: 100%;
      overflow: auto;
    }

    #profilePicForm {
      margin-top: 35px;
    }

    .profile_pic {
      width: 100px;
      height: 100px;
      border-radius: 100%;
      border: 4px solid white;
    }

    .line {
      width: 100%;
      background-color: #fff;
    }

    .storage {
      width: 80%;
    }

    .thumb {
      width: 75px;
      height: 75px;
    }

    .my_menu {
      list-style: none;
      margin: 0;
      padding: 0;
      width: 100%;
    }

    .my_menu li {
      width: 100%;
      padding: 10px;
      padding-left: 40px;
      color: white;
    }

    .my_menu li:hover {
      background-color: #fff;
      color: #080429;
      cursor: pointer;
    }

    .msg {
      width: 100%;
      height: 100vh;
      background-color: rgba(0, 0, 0, 0.7);
      position: fixed;
      top: 0;
      left: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 10000000;
    }

    .edit-icon {
      position: absolute;
      bottom: 0;
      right: 2px;
      color: #f8f9faff;
      background-color: #080429;
      padding: 4px;
      border-radius: 50%;
      cursor: pointer;
      font-size: 12px;
    }

    .profile-img-wrap {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      overflow: hidden;
    }

    .profile-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    @media(max-width: 992px) {
      .right {
        width: 100%;
      }

      .mobile_menu {
        position: fixed;
        top: 0;
        left: 0;
        background-color: #080429;
        width: 0%;
        height: 100vh;
        z-index: 10000000000000;
        overflow: hidden;
        transition: 0.4s;
      }

    }

    @media(max-width: 320px) {
      .search {
        width: 50%;
        margin-left: 50px !important;
      }

      .bar {
        position: fixed;
        top: 2.3%;
        cursor: pointer;
      }
    }
  </style>
</head>

<body>

  <div class="main-container d-flex">
    <!--Desktop Menu start-->
    <div class="left d-none d-lg-block">
      <div class="d-flex justify-content-center align-items-center flex-column pt-3">
        <form id="profilePicForm" enctype="multipart/form-data">
          <div class="profile_pic d-flex justify-content-center align-items-center position-relative">

            <?php if (!empty($profile_pic) && file_exists($profile_pic)) { ?>
              <div class="profile-img-wrap">
              <img src="<?= htmlspecialchars($profile_pic) ?>"
                class="rounded-circle mb-3"
                width="100"
                height="100"
                style="object-fit:cover; overflow:hidden;">
                </div>
            <?php } else { ?>
              <i class="fa fa-user fs-1 text-white"></i>
            <?php } ?>

            <label for="profile_upload" class="edit-icon">
              <i class="fa fa-camera fs-5"></i>
            </label>

            <input type="file" name="profile_pic" id="profile_upload" hidden>
          </div>
        </form>

        <div id="picMsg"></div>

        <span class="text-white fs-5 mt-2"><?php echo $user_name; ?></span>
        <hr class="line">
        <button class="btn  btn-light rounded-pill upload"><i class="fa fa-upload"></i>Upload File</button>
        <div class="progress storage mt-3 d-none u_pro">
          <div class="progress-bar bg-success upload_pr" style="width: 0%;"></div>
        </div>
        <div class="upload_msg"></div>
        <hr class="line">
        <ul class="my_menu">
          <li class="menu" p_link="my_files"><i class="fa fa-folder-open"></i> My Files</li>
          <li class="menu" p_link="f_files"><i class="fa fa-heart"></i> Favourite Files</li>
          <li class="menu" p_link="buy_storage"><i class="fa fa-shopping-cart"></i> Buy Storage</li>
        </ul>
        <hr class="line">
        <?php

        if ($plan != "Business") {
        ?>
          <span class="text-light mb-2"><i class="fa fa-database"></i> STORAGE</span>
          <div class="progress storage">
            <div class="progress-bar bg-primary pro_br" style="width: <?php echo $per; ?>%;"></div>
          </div>
          <span class="text-white"><span class="used_storage"><?php echo $used_storage ?></span>MB / <?php echo $storage_gb ?>GB</span>

        <?php
        } else {
        ?>
          <span class="text-light mb-2"><i class="fa fa-database"></i> USED STORAGE</span>
          <span class="text-white"><span class="used_storage"><?php echo $used_storage ?></span>MB </span>
        <?php
        }
        ?>

        <a href="php/logout.php" class="btn btn-light mt-4">Logout</a>
      </div>

    </div>
    <!--Desktop menu end-->

    <!-- Mobile Menu Start-->
    <div class="mobile_menu d-block d-lg-none">
      <i class="fa fa-times text-light pt-3 ps-3 fs-2 close btn"></i>
      <div class="d-flex justify-content-center align-items-center flex-column pt-2">
        <div class="profile_pic d-flex justify-content-center align-items-center">
          <i class="fa fa-user fs-1 text-white "></i>
        </div>
        <span class="text-white fs-5 mt-2"><?php echo $user_name; ?></span>
        <hr class="line">
        <button class="btn  btn-light rounded-pill upload"><i class="fa fa-upload"></i>Upload File</button>
        <div class="progress storage mt-3 d-none u_pro">
          <div class="progress-bar bg-success upload_pr" style="width: 0%;"></div>
        </div>
        <div class="upload_msg"></div>
        <hr class="line">
        <ul class="my_menu">
          <li class="menu mm" p_link="my_files"><i class="fa fa-folder-open"></i> My Files</li>
          <li class="menu mm" p_link="f_files"><i class="fa fa-heart"></i> Favourite Files</li>
          <li class="menu mm" p_link="buy_storage"><i class="fa fa-shopping-cart"></i> Buy Storage</li>
        </ul>
        <hr class="line">
        <?php

        if ($plan != "Business") {
        ?>
          <span class="text-light mb-2"><i class="fa fa-database"></i> STORAGE</span>
          <div class="progress storage">
            <div class="progress-bar bg-primary pro_br" style="width: <?php echo $per; ?>%;"></div>
          </div>
          <span class="text-white"><span class="used_storage"><?php echo $used_storage ?></span>MB / <?php echo $storage_gb ?>GB</span>

        <?php
        } else {
        ?>
          <span class="text-light mb-2"><i class="fa fa-database"></i> USED STORAGE</span>
          <span class="text-white"><span class="used_storage"><?php echo $used_storage ?></span>MB </span>
        <?php
        }
        ?>

        <a href="php/logout.php" class="btn btn-light mt-4">Logout</a>
      </div>

    </div>
    <!-- Mobile Menu End -->


    <div class="right">
      <!-- Nav -->
      <nav class="navbar navbar-light bg-light shadow-sm sticky-top">
        <div class="container-fluid">
          <i class="fa fa-bars fs-2 bar btn d-block d-lg-none"></i>
          <form class="d-flex ms-auto p-2 search_form">
            <input class="form-control me-2 search" type="search" placeholder="Search" aria-label="Search" id="search">
            <button class="btn btn-outline-primary" type="submit">Search</button>
          </form>
        </div>
      </nav>
      <div class="content p-3">

      </div>
    </div>
  </div>

  <!-- //loading msg -->

  <div class="msg d-none"></div>


  <?php

  if ($plan != "free") {
    $exp_date = $user_data['expiry_date'];
    $cur_date = date('Y-m-d');
    if ($exp_date < $cur_date) {
      $plan_status = "deactivate";
      echo "<style>.upload,[p_link='my_files'],[p_link='f_files']{pointer-events:none;</style>";
    } else {
      $plan_status = "activate";
    }
    echo $plan_status;
  }

  ?>
  <!-- Script for uploading file -->

  <script>
    $(document).ready(function() {
      $(".upload").click(function() {
        var input = document.createElement("input");
        input.setAttribute("type", "file");
        input.click();
        input.onchange = function() {
          $(".u_pro").removeClass("d-none");
          var file = new FormData();
          file.append("data", input.files[0]);
          var file_size = Math.floor(input.files[0].size / 1024 / 1024);
          var free_storage = <?php echo $free_storage ?>;
          var plan = "<?php echo $plan; ?>";

          function upload() {
            $.ajax({
              type: "POST",
              url: "php/upload.php",
              data: file,
              processData: false,
              contentType: false,
              cache: false,
              //for percentage
              xhr: function() {
                var request = new XMLHttpRequest();
                request.upload.onprogress = function(e) {
                  var loaded = (e.loaded / 1024 / 1024).toFixed(2);
                  var total = (e.total / 1024 / 1024).toFixed(2);
                  var upload_per = ((loaded * 100) / total).toFixed(0);
                  $(".upload_pr").css("width", upload_per + "%");
                  $(".upload_pr").html(upload_per + "%");
                }
                return request;
              },
              success: function(response) {
                var obj = JSON.parse(response);
                $(".u_pro").addClass("d-none");

                if (obj.msg == "File Uploaded Successfully") {

                  var new_per = (obj.used_storage * 100) / <?php echo $total_storage ?>;
                  $(".used_storage").html(obj.used_storage);
                  $(".pro_br").css("width", new_per + "%");

                  var div = document.createElement("DIV");
                  div.className = "alert alert-success mt-3";
                  div.innerHTML = obj.msg;
                  $(".upload_msg").append(div);
                  uploaded_file();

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
          }

          if (plan == "Business") {
            upload();
          } else {
            if (file_size < free_storage) {
              upload();
            } else {
              var div = document.createElement("DIV");
              div.className = "alert alert-warning mt-3";
              div.innerHTML = "File size too large. kindly purchase storage";
              $(".upload_msg").append(div);

              setTimeout(function() {
                $(".upload_msg").html("");
                $(".upload_pr").css("width", "0%");
                $(".upload_pr").html("");
                $(".u_pro").addClass("d-none");
              }, 3000)
            }
          }
        }
      });
      $(".menu").each(function() {
        $(this).click(function() {
          var page_link = $(this).attr("p_link");
          $.ajax({
            type: "POST",
            url: "php/pages/" + page_link + ".php",
            beforeSend: function() {
              var div = document.createElement("DIV");
              $(div).addClass("alert alert-primary");
              $(div).html("<i class='fa fa-spinner fa-spin fs-1'><i>");
              $(".msg").html(div);
              $(".msg").removeClass("d-none");
            },
            success: function(response) {
              $(".content").html(response);
              $(".msg").addClass("d-none");
            }
          })
        })
      })

      function uploaded_file() {
        if ('<?php echo $plan_status; ?>' == "") {
          $('[p_link="my_files"]').click();
        } else if ('<?php echo $plan_status; ?>' == "activate") {
          $('[p_link="my_files"]').click();
        } else {
          $('[p_link="buy_storage"]').click();
        }
      }
      uploaded_file();


      //mobile menu code
      $(".close").click(function() {
        $(".mobile_menu").css({
          "width": "0%"
        });
      })

      //mobile bar
      $(".bar").click(function() {
        $(".mobile_menu").css({
          "width": "75%"
        });
      })

      $(".mm").each(function() {
        $(this).click(function() {
          $(".mobile_menu").css({
            "width": "0%"
          });
        })
      })

      //file search jquery

      $(".search_form").submit(function(e) {
        e.preventDefault();
        var query = $("#search").val();

        $.ajax({
          type: "POST",
          url: "php/pages/search.php",
          data: {
            query: query
          },
          beforeSend: function() {
            var div = document.createElement("DIV");
            $(div).addClass("alert alert-primary");
            $(div).html("<i class='fa fa-spinner fa-spin fs-1'><i>");
            $(".msg").html(div);
            $(".msg").removeClass("d-none");
          },
          success: function(response) {
            $(".content").html(response);
            $(".msg").addClass("d-none");
          }
        })
      })

      //Profile pic updation
      $("#profile_upload").change(function() {
        $("#profilePicForm").submit();
      });

      $("#profilePicForm").submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
          type: "POST",
          url: "php/profile_pic.php",
          data: formData,
          contentType: false,
          processData: false,
          success: function(res) {
            alert(res);
            let obj = JSON.parse(res);
            $("#picMsg").html(obj.msg);

            if (obj.status === "success") {
              setTimeout(() => location.reload(), 1000);
            }
          }
        });
      });


    })
  </script>

</body>

</html>