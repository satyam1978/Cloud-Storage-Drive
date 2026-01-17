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
  ?>
  <!-- Form -->
  <div class="container main_con ">
    <div class="row">
      <div class="col-md-6"></div>
      <div class="col-md-6  p-5">
        <form class="bg-light rounded p-5 sign-up" autocomplete="off">
          <h1 class="text-center bold">Sign Up</h1>
          <label for="username" class="form-label">Username</label>
          <input type="text" id="username" class="form-control mb-3" required="required">

          <input type="hidden" id="hidden-email">
          <label for="email-id" class="form-label">Email Id</label>
          <input type="email" id="email-id" class="form-control mb-3" required="required">

          <div class="passw mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" class="form-control" required="required">
            <i class="fa fa-eye pass-eye"></i>
            <small class=" text-danger d-none" id="passError"></small>
          </div>

          <div class="mb-4 d-flex justify-content-between">
            <div class="form-text">Click generate to improve security.</div>
            <button class="btn btn-sm btn-danger pass-gen">Generate</button>
          </div>

          <div class="text-center mb-3">
            <button class="btn btn-primary w-50 regis" disabled="disabled">Register Now!</button>
            <P class="mt-2">Already account? <a href="login.php" class="text-decoration-none">log-in</a></p>
          </div>
          <div class="msg"></div>
        </form>

        <!-- Activation code form -->

        <form class="bg-white rounded p-5 activ_form d-none" autocomplete="off">
          <h1 class="text-center bold mb-4">Activate Your Account</h1>

          <input type="hidden" id="hidden_email">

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


  <!-- Password Generator Script -->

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

      //Password Validation
      $("#password").on("keyup", function() {
        var pass = $(this).val();

        var strongPass = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

        if (!strongPass.test(pass)) {
          $("#passError")
            .removeClass("d-none")
            .addClass("text-danger")
            .text("Password must be 8+ chars, include uppercase, lowercase, number & special character");
         } 
         else {
          $("#passError")
           .text(" ");
         }
      });

      //Email Validation
      $("#email-id").on('change', function() {
        $.ajax({
          type: "POST",
          url: "php/email_val.php",
          data: {
            email: $(this).val()
          },
          success: function(response) {
            console.log("Response:", response);
            if (response.trim() == "No User Match") {
              $(".regis").removeAttr("disabled");
              $("#email-id").css("border", "1px solid #ccc");
              if ($("#email-id").val() === " ") {
                $("#email-id").css("border", "2px solid primary");
                $(".regis").attr("disabled", "disabled");
              }
            } else {
              $("#email-id").css("border", "2px solid red");
              $(".regis").attr("disabled", "disabled");
            }
          }
        });

      });

      //Data Send To Database
      $(".sign-up").submit(function(e) {
        e.preventDefault();
        $.ajax({
          type: "POST",
          url: "php/register_ur.php",
          data: {
            username: $("#username").val(),
            email: $("#email-id").val(),
            password: $("#password").val()
          },
          beforeSend: function() {
            $(".regis").html("Please Wait...");
            $(".regis").attr("disabled", "disabled");
          },
          success: function(response) {
            $(".regis").html("Register Now !");
            $(".regis").removeAttr("disabled");
            if (response.trim() == "Registration Successful.") {

              //for alert
              var div = document.createElement("DIV");
              div.className = "alert alert-success";
              div.innerHTML = "Registration Successful !";
              $(".msg").append(div);

              setTimeout(function() {
                $(".msg").html("");
                $("#hidden_email").val($("#email-id").val());

                $(".sign-up").trigger('reset');
                $("#email-id").css("border", "1px solid #ccc");
                $(".sign-up").addClass("d-none");
                $(".activ_form").removeClass("d-none");
              }, 2000)
            } else if (response.trim() == "Registration Failed !") {
              var div = document.createElement("DIV");
              div.className = "alert alert-warning";
              div.innerHTML = "User Already exist!";
              $(".msg").append(div);

              setTimeout(function() {
                $(".msg").html("");
                $(".sign-up").trigger('reset');
                $("#email-id").css("border", "1px solid #ccc");
              }, 2000)
            } else {
              var div = document.createElement("DIV");
              div.className = "alert alert-danger";
              div.innerHTML = "Registration Failed try after some time !";
              $(".msg").append(div);

              setTimeout(function() {
                $(".msg").html("");
                $(".sign-up").trigger('reset');
                $("#email-id").css("border", "1px solid #ccc");
              }, 2000)
            }
          }
        });

      });

      //Activation code validation
      $(".activ_form").submit(function(e) {
        e.preventDefault();

        $.ajax({
          type: "POST",
          url: "php/actvcode.php",
          data: {
            email: $("#hidden_email").val(),
            act: $("#a_code").val()
          },
          beforeSend: function() {
            $(".act_code").html("Validating...");
            $(".act_code").attr("disabled", "disabled");
          },
          success: function(response) {
            $(".act_code").html("Activate Now!");
            $(".act_code").removeAttr("disabled");
            if (response.trim() == "active") {

              var div = document.createElement("DIV");
              div.className = "alert alert-success";
              div.innerHTML = "Account Activated!";
              $(".act_msg").append(div);

              setTimeout(function() {
                $(".act_msg").html("");
                window.location = "./login.php";
              }, 2000)
            } else {
              var div = document.createElement("DIV");
              div.className = "alert alert-warning";
              div.innerHTML = response;
              $(".act_msg").append(div);

              setTimeout(function() {
                $(".act_msg").html("");
              }, 2000)
            }

          }
        })
      })

    });
  </script>
</body>

</html>