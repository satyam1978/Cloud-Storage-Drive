<?php
session_start();
require("db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../phpmailer/PHPMailer.php';
require_once __DIR__ . '/../phpmailer/SMTP.php';
require_once __DIR__ . '/../phpmailer/Exception.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$user_email = $_SESSION['user'];

$stmt = $db->prepare("SELECT * FROM user WHERE email=?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();

/* ---------- EMAIL FUNCTION ---------- */
function sendPaymentMail($to, $plan, $amount, $pay_type) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'youremail@gmail.com';      
        $mail->Password = 'xxxx xxxx xxxx xxxx';        
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('youremail@gmail.com', 'STP Drive');
        $mail->addReplyTo('noreply@stpdrive.com', 'No Reply');

        // Receiver Those who recieve the mail
        
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = 'Payment Successful - STP Drive';
        $mail->Body = "
            <h2>Payment Successful ✅</h2>
            <p><b>Plan:</b> $plan</p>
            <p><b>Amount:</b> ₹$amount</p>
            <p><b>Payment Method:</b> $pay_type</p>
            <br>
            <p>Your storage has been upgraded.</p>
            <p>— STP Drive Team</p>
        ";

        $mail->send();
    } catch (Exception $e) {
        // silent fail
    }
}


if (isset($_POST['pay_type'])) {

    $plan = $_POST['plan'];
    $amount = $_POST['amount'];
    $pay_type = $_POST['pay_type'];

    // fake success
    $success = true;

    if ($success) {

        if ($plan == "Starter") {
            $added_storage = 50000;
            $months = 1;
            $new_storage = $user_data['storage'] + $added_storage;
        } elseif ($plan == "Pro") {
            $added_storage = 100000;
            $months = 3;
            $new_storage = $user_data['storage'] + $added_storage;
        } elseif ($plan == "Business") {
            $months = 6;
            $new_storage = -1; // unlimited
        } else {
            echo json_encode(["status"=>"fail"]);
            exit;
        }

        $update = $db->prepare("
            UPDATE user SET 
                storage=?, 
                purchase_date=CURRENT_TIMESTAMP(),
                expiry_date=DATE_ADD(CURRENT_TIMESTAMP(), INTERVAL ? MONTH),
                plans=?
            WHERE email=?
        ");
        $update->bind_param("iiss", $new_storage, $months, $plan, $user_email);
        $update->execute();

        sendPaymentMail($user_email, $plan, $amount, $pay_type);

        echo json_encode(["status"=>"success"]);
        exit;
    }
}

$plan = $_GET['plans'] ?? "";
$amount = $_GET['amount'] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
<title>Secure Payment - Drive</title>
<link rel="stylesheet" href="../CSS/bootstrap.min.css">
<script src="../Js/jquery.min.js"></script>

<style>
body{
    background:linear-gradient(135deg,#f5f7fa,#e4ecf7);
    font-family:Segoe UI,sans-serif;
}
.pay-card{
    max-width:420px;
    margin:60px auto;
    background:#fff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 10px 35px rgba(0,0,0,.15);
}
.amount-box{
    background:#f8fafc;
    padding:15px;
    border-radius:12px;
    text-align:center;
}
.amount-box h2{color:#0d6efd;font-weight:700}
.btn-pay{
    width:100%;
    padding:12px;
    border-radius:10px;
}
#cardBox input{border-radius:8px}
#successScreen{
    position:fixed;
    inset:0;
    background:#fff;
    z-index:9999;
    text-align:center;
    padding-top:150px;
}
.checkmark{
    width:90px;height:90px;
    border-radius:50%;
    background:#28a745;
    color:#fff;
    font-size:50px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:30px auto;
    animation:pop .4s ease;
}
@keyframes pop{from{transform:scale(0)}to{transform:scale(1)}}
</style>
</head>

<body>

<div class="pay-card">
    <h4 class="text-center">STP Drive Secure Checkout</h4>

    <div id="timerBox" class="alert alert-warning text-center d-none mt-3">
        ⏳ Complete payment in <b><span id="timer">14:00</span></b>
    </div>

    <div class="amount-box my-3">
        <p><?= $plan ?> Plan</p>
        <h2>₹<?= $amount ?></h2>
    </div>

    <p><b>Email:</b> <?= $user_email ?></p>
    <p><b>Storage:</b>
        <?= ($user_data['storage']==-1)?"Unlimited":$user_data['storage']." MB" ?>
    </p>

    <label>Payment Method</label>
    <select id="pay_type" class="form-control mb-3">
        <option value="">Select</option>
        <option>UPI</option>
        <option>Credit Card</option>
        <option>Debit Card</option>
        <option>Net Banking</option>
    </select>

    <div id="cardBox" class="d-none">
        <label>Card Number</label>
        <input class="form-control mb-2" value="4111 1111 1111 1111" readonly>
        <div class="row">
            <div class="col-6">
                <input class="form-control" value="12/26" readonly>
            </div>
            <div class="col-6">
                <input type="password" class="form-control" value="123" readonly>
            </div>
        </div>
        <small class="text-muted">Demo card</small>
    </div>

    <button id="payNowBtn" class="btn btn-primary btn-pay mt-3">
        Pay Securely
    </button>
</div>

<div id="successScreen" class="d-none">
    <div class="checkmark">✔</div>
    <h3 class="text-success">Payment Successful</h3>
    <p>Redirecting to dashboard...</p>
</div>

<script>
let started=false,time=14*60,interval;

$("#pay_type").change(function(){
    let v=$(this).val();
    if(v && !started){
        $("#timerBox").removeClass("d-none");
        startTimer(); started=true;
    }
    (v=="Credit Card"||v=="Debit Card")?
        $("#cardBox").removeClass("d-none"):
        $("#cardBox").addClass("d-none");
});

function startTimer(){
    interval=setInterval(()=>{
        let m=Math.floor(time/60),s=time%60;
        $("#timer").text(
            m.toString().padStart(2,"0")+":"+
            s.toString().padStart(2,"0")
        );
        if(time<=0){alert("Session expired");location.reload();}
        time--;
    },1000);
}

$("#payNowBtn").click(function(){
    let method=$("#pay_type").val();
    if(!method){alert("Select payment method");return;}

    $(this).text("Processing...").prop("disabled",true);

    setTimeout(()=>{
        $.post("",{
            pay_type:method,
            plan:"<?= $plan ?>",
            amount:"<?= $amount ?>"
        },res=>{
            let r=JSON.parse(res);
            if(r.status=="success"){
                clearInterval(interval);
                $("#successScreen").removeClass("d-none");
                setTimeout(()=>location.href="../profile.php",3500);
            }
        });
    },2500);
});
</script>

</body>
</html>
