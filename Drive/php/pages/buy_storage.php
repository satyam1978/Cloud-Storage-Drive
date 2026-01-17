<?php

session_start();

if (empty($_SESSION['user'])) {
  header("Location:login.php");
}

require("../db.php");
$user_email = $_SESSION['user'];
$user_sql = "SELECT * FROM user WHERE email = '$user_email'";
$user_res = $db->query($user_sql);
$user_data = $user_res->fetch_assoc();
$plan = $user_data['plans'];
$plan_status = "";
if ($plan != "free") {
    $exp_date = $user_data['expiry_date'];
    $cur_date = date('Y-m-d');
if ($exp_date < $cur_date) {
      $plan_status = "deactivate";
      
    } else {
      $plan_status = "activate";
    }

}

$starter = ' <div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Starter" amount="199">Buy Starter</a>
              </div>';
$pro = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Pro" amount="399">Get Pro</a>
              </div>';
$business = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Business" amount="1299">Contact sales</a>
              </div>';

if ($plan == "Starter" && $plan_status == "activate") {
  $starter = ' <div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy disabled" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Starter" amount="199">Current Plan</a>
              </div>';
  $pro = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Pro" amount="399">Get Pro</a>
              </div>';
  $business = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Business" amount="1299">Contact sales</a>
              </div>';
} else if($plan == "Starter" && $plan_status == "deactivate"){

  $starter = ' <div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Starter" amount="199">Buy Starter</a>
              </div>';
$pro = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Pro" amount="399">Get Pro</a>
              </div>';
$business = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Business" amount="1299">Contact sales</a>
              </div>';

}
else if ($plan == "Pro" && $plan_status == "activate") {
  $starter = ' <div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy disabled" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Starter" amount="199">Buy Starter</a>
              </div>';
  $pro = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-primary w-100 buy disabled" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Pro" amount="399">Current Plan</a>
              </div>';
  $business = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Business" amount="1299">Contact sales</a>
              </div>';
}else if($plan == "Starter" && $plan_status == "deactivate"){

  $starter = ' <div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy disabled" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Starter" amount="199">Buy Starter</a>
              </div>';
$pro = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Pro" amount="399">Get Pro</a>
              </div>';
$business = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Business" amount="1299">Contact sales</a>
              </div>';

} else if ($plan == "Business" && $plan_status == "activate"){
  $starter = ' <div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy disabled" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Starter" amount="199">Buy Starter</a>
              </div>';
  $pro = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-primary w-100 buy disabled" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Pro" amount="399">Get Pro</a>
              </div>';
  $business = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy disabled" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Business" amount="1299">Current Plan</a>
              </div>';
}else if($plan == "Starter" && $plan_status == "deactivate"){

  $starter = ' <div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy disabled" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Starter" amount="199">Buy Starter</a>
              </div>';
$pro = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-primary w-100 buy disabled" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Pro" amount="399">Get Pro</a>
              </div>';
$business = '<div class="mt-auto">
                <a href="#checkout" class="btn btn-outline-primary w-100 buy" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-plan="Business" amount="1299">Contact sales</a>
              </div>';

}

?>





<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Upgrade Storage — Premium Plans</title>

  <link rel="stylesheet" href="CSS/bootstrap.min.css">
  <script src="Js/bootstrap.bundle.min.js"></script>
  <script src="Js/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <style>
    body {
      background: #fff;
    }

    .hero {
      padding: 3rem 0;
    }

    .badge-ghost {
      background: rgba(0, 0, 0, 0.04);
      border-radius: 8px;
      padding: .35rem .6rem;
    }

    .card-feature {
      min-height: 260px;
    }

    .plan-price {
      font-weight: 700;
      font-size: 1.9rem;
    }

    .check {
      color: #0d6efd;
      margin-right: .5rem;
    }

    .most-popular {
      transform: translateY(-12px);
      box-shadow: 0 8px 30px rgba(13, 110, 253, 0.12);
    }

    footer {
      padding: 2rem 0;
      color: #6c757d;
    }
  </style>
</head>

<body>

  <main class="container mb-5 hero">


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
              <?php echo $starter; ?>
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
              <?php echo $pro; ?>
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
              <?php echo $business; ?>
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

  <script>
    $(document).ready(function() {
      $(".buy").each(function() {
        $(this).click(function() {
          var plans = $(this).attr("data-plan");
          var amount = $(this).attr("amount");
          location.href = "php/pay.php?plans=" + plans + "&amount=" + amount;
        })
      });
    })
  </script>
</body>

</html>