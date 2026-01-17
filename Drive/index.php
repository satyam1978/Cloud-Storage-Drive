<?php
session_start();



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
    body {
      background: linear-gradient(180deg, #f7fbff 0%, #ffffff 100%);
    }

    #hero {
      margin-top: 2rem !important;
      border: 1px solid #ccc;
      padding: 8rem;
      margin: 2rem;
      border-radius: 20px;
    }

    #plans {
      margin-top: 10rem !important;
    }

    #features {
      margin-top: 7rem !important;
      margin-bottom: 7rem !important;
    }
  </style>
</head>

<body>
  <?php
  require("element/nav.php")
  ?>

  <header class="hero mt-5 " id="hero">
    <div class="container main">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="display-6 fw-bold">Upgrade your storage. Keep everything that matters.</h1>
          <p class="lead text-muted">Choose a premium plan that grows with you. Safe, fast, and accessible from anywhere.</p>

          <div class="d-flex gap-2 flex-wrap align-items-center mt-3">
            <span class="badge-ghost">Secure backups</span>
            <span class="badge-ghost">AES-256 encryption</span>
            <span class="badge-ghost">Share & collaborate</span>
          </div>

          <div class="mt-4">
            <a href="#plans" class="btn btn-primary btn-lg me-2">See plans</a>
            <a href="#features" class="btn btn-outline-secondary btn-lg">Why STPDrive?</a>
          </div>
        </div>
        <div class="col-lg-6 d-none d-lg-block">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Current usage</h5>
              <p class="mb-2 text-muted">You are using <strong>12.4 GB</strong> of 15 GB</p>
              <div class="progress mb-3" style="height:14px">
                <div class="progress-bar" role="progressbar" style="width:82%" aria-valuenow="82" aria-valuemin="0" aria-valuemax="100">82%</div>
              </div>

              <h6 class="card-subtitle mb-2 text-muted">Quick upgrade</h6>
              <div class="d-flex gap-2">
                <a href="php/pay.php" class="btn btn-outline-primary">+50 GB</a>
                <a href="php/pay.php" class="btn btn-primary">+200 GB</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main class="container ">

    <!-- Plans -->
    <section id="plans" class="mb-5">
      <div class="text-center mb-4">
        <h2 class="fw-bold">Choose a plan</h2>
        <p class="text-muted">Flexible billing — monthly or yearly (save up to 20%).</p>
      </div>

      <div class="row g-4">

        <div class="col-md-6 col-lg-4">
          <div class="card card-feature border-0 shadow-sm">
            <div class="card-body d-flex flex-column">
              <h5 class="text-muted">Starter</h5>
              <div class="my-3">
                <div class="plan-price">50 GB <small class="text-muted">/ month</small></div>
                <div class="text-muted">₹199<small class="text-muted">/ mon</small></div>
              </div>
              <ul class="list-unstyled mb-4">
                <li class="mb-2"><span class="check">✔</span>Reliable backups</li>
                <li class="mb-2"><span class="check">✔</span>File previews</li>
                <li class="mb-2"><span class="check">✔</span>Email support</li>
              </ul>
              <div class="mt-auto">
                <a href="#" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Starter" amount="199">Buy Starter</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card card-feature most-popular border-0">
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start">
                <h5 class="mb-0">Pro <span class="badge bg-primary ms-2">Most popular</span></h5>
                <small class="text-muted">Best value</small>
              </div>
              <div class="my-3">
                <div class="plan-price">100 GB <small class="text-muted">/ month</small></div>
                <div class="text-muted">₹399 <small class="text-muted">/ mon</small></div>
              </div>
              <ul class="list-unstyled mb-4">
                <li class="mb-2"><span class="check">✔</span>Priority support</li>
                <li class="mb-2"><span class="check">✔</span>Version history</li>
                <li class="mb-2"><span class="check">✔</span>Secure share links</li>
              </ul>
              <div class="mt-auto">
                <a href="php/pay.php" class="btn btn-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Pro" amount="399">Get Pro</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card card-feature border-0 shadow-sm">
            <div class="card-body d-flex flex-column">
              <h5 class="text-muted">Business</h5>
              <div class="my-3">
                <div class="plan-price">Unlimited GB <small class="text-muted">/ month</small></div>
                <div class="text-muted">₹1299 <small class="text-muted">/ mon</small></div>
              </div>
              <ul class="list-unstyled mb-4">
                <li class="mb-2"><span class="check">✔</span>Admin tools</li>
                <li class="mb-2"><span class="check">✔</span>Team folders</li>
                <li class="mb-2"><span class="check">✔</span>Single sign-on</li>
              </ul>
              <div class="mt-auto">
                <a href="php/pay.php" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Business" amount="1299">Contact sales</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>


    <section id="features" class="mb-5">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h3 class="fw-bold">Built for speed and security</h3>
          <p class="text-muted">Fast uploads, global CDN, and encrypted storage keep your files safe and accessible where you need them.</p>
          <ul>
            <li>End-to-end encryption and AES-256 at rest</li>
            <li>Automatic versioning and restore</li>
            <li>Shareable links with expiration</li>
          </ul>
        </div>
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <h6 class="card-title">Compare plans</h6>
              <div class="table-responsive">
                <table class="table">
                  <thead>
                    <tr>
                      <th>Feature</th>
                      <th>Starter</th>
                      <th>Pro</th>
                      <th>Business</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Storage</td>
                      <td>50 GB</td>
                      <td>100 GB</td>
                      <td>Unlimited</td>
                    </tr>
                    <tr>
                      <td>Version history</td>
                      <td>30 days</td>
                      <td>90 days</td>
                      <td>180 days</td>
                    </tr>
                    <tr>
                      <td>Support</td>
                      <td>Email</td>
                      <td>Priority email</td>
                      <td>Dedicated</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="mb-5">
      <h4 class="fw-bold mb-3">Frequently asked</h4>
      <div class="accordion" id="faq">
        <div class="accordion-item">
          <h2 class="accordion-header" id="q1">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">Can I change plans later?</button>
          </h2>
          <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faq">
            <div class="accordion-body">Yes — upgrade or downgrade at any time. Billing is prorated for mid-cycle changes.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="q2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">Do you support team accounts?</button>
          </h2>
          <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faq">
            <div class="accordion-body">Business plans include team management, roles, and SSO options.</div>
          </div>
        </div>
      </div>
    </section>

  </main>



  <footer class="bg-white border-top mt-5">
    <div class="container text-center py-4">
      <small>© <strong>STPDrive</strong> — Premium cloud storage. All Right Reserved.</small>
    </div>
  </footer>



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