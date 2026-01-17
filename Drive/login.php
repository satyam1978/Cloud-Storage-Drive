<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>STP DRIVE</title>
  <link rel="stylesheet" href="CSS/bootstrap.min.css">
  <link rel="stylesheet" href="CSS/style.css">
  <script src="Js/bootstrap.bundle.min.js"></script>
  <script src="Js/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

</head>

<body>
  <?php
  require("element/brand.php")
  // var_dump($_POST);
  ?>
  <!-- Form -->
  <div class="container main_con ">
    <div class="row">
      <div class="col-md-6"></div>
      <div class="col-md-6  p-5">
        <form class="bg-light rounded p-5 login-form" autocomplete="off">
          <h1 class="text-center bold">Login Now</h1>


          <label for="email-id" class="form-label">Email Id</label>
          <input type="email" id="email-id" class="form-control mb-3" required="required">

          <div class="passw mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" class="form-control" required="required">
            <i class="fa fa-eye pass-eye"></i>
          </div>

          <div class="text-center mb-3">
            <button class="btn btn-primary w-50 login mb-2" >Login Now!</button>
          <P class="mt-2">Create account? <a href="register.php" class="text-decoration-none">sign-up</a></p></div>
          <div class="login-msg"></div>
        </form>

        <!-- Activation code form -->

        <form class="bg-white rounded p-5 activ_form d-none" autocomplete="off">
          <h1 class="text-center bold mb-4">Activate Your Account</h1>

          <div class="mb-3">
            <label for="a_code" class="form-label">Activation code</label>
            <input type="text" id="a_code" class="form-control mb-3" required="required">
          </div>

          <div class="text-center mb-3">
            <button class="btn btn-primary w-50 act_code">Activate Now!</button>
          </div>
          
          <div class="act_msg"></div>
        </form>
      </div>
    </div>
  </div>


  <script>
    $(document).ready(function() {
      $(".pass-gen").click(function(e) {
        e.preventDefault();
        $("#password").attr("type", "text");
        $(".pass-eye").toggleClass("fa-eye fa-eye-slash");
        $.ajax({
          type: "POST",
          url: "php/pass_gene.php",
          success: function(response) {
            $("#password").val(response.trim());

          }
        });
      });

      //Password Show/Hide
      $(".pass-eye").click(function() {
        if ($("#password").attr("type") == "password") {
          $("#password").attr("type", "text");
          $(this).toggleClass("fa-eye fa-eye-slash");
        } else {
          $("#password").attr("type", "password");
          $(this).toggleClass("fa-eye-slash fa-eye");
        }
      })

      //Email Validation
      $("#email-id").on('change', function() {
        $.ajax({
          type: "POST",
          url: "php/email_val.php",
          data: {
            email: $(this).val(),
          },
          success: function(response) {
            console.log("Response:", response);
            if (response.trim() == "User Matched") {
              $(".login").removeAttr("disabled");
              $("#email-id").css("border", "1px solid #ccc");

            } else {
              $("#email-id").css("border", "2px solid red");
              $(".login").attr("disabled", "disabled");
            }
          }
        });

      });

      

      //Activation code validation
      $(".login-form").submit(function(e) {
        e.preventDefault();

        $.ajax({
          type: "POST",
          url: "php/login_val.php",
          data: {
            email: $("#email-id").val(),
            psw: $("#password").val()
          },
          beforeSend: function() {
            $(".login").html("Logging...");
            $(".login").attr("disabled", "disabled");
          },
          success: function(response) {
            $(".login").html("Login Now!");
            $(".login").removeAttr("disabled");
            if (response.trim() == "User Matched") {

              var div = document.createElement("DIV");
              div.className = "alert alert-success";
              div.innerHTML = "Successfully Login!";
              $(".login-msg").append(div);

              setTimeout(function() {
                $(".login-msg").html("");
                window.location = "./profile.php";
              }, 1000)
            } else {
              var div = document.createElement("DIV");
              div.className = "alert alert-warning";
              div.innerHTML = response;
              $(".login-msg").append(div);

              setTimeout(function() {
                $(".login-msg").html("");
              }, 1000)
            }

          }
        })
      })

    });
  </script>

</body>

</html>