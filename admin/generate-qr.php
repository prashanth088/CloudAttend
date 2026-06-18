<?php

include('../includes/auth.php');
include('../config/database.php');
date_default_timezone_set('Asia/Kolkata');
require '../vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

$qrImage = '';

if(isset($_POST['generate_qr']))
{
    mysqli_query(
    $conn,
    "UPDATE qr_tokens
    SET status='Expired'
    WHERE status='Active'"
    );
    $token = bin2hex(random_bytes(16));

    $valid_from = date('Y-m-d H:i:s');
    $valid_until = date('Y-m-d H:i:s', strtotime('+5 minutes'));
    $_SESSION['qr_expiry'] = strtotime($valid_until);

    $resultInsert = mysqli_query(
    $conn,
    "INSERT INTO qr_tokens
    (token, generated_by, valid_from, valid_until, status)
    VALUES
    (
    '$token',
    ".$_SESSION['user_id'].",
    '$valid_from',
    '$valid_until',
    'Active'
    )"
);

if(!$resultInsert)
{
    die(mysqli_error($conn));
}

    $result = Builder::create()
        ->writer(new PngWriter())
        ->data($token)
        ->size(300)
        ->build();

    $qrImage =
    'data:image/png;base64,' .
    base64_encode($result->getString());
}
?>
<?php include('../includes/header.php'); ?>

<div class="d-flex">

<?php include('../includes/sidebar.php'); ?>

<div class="flex-grow-1">

<?php include('../includes/navbar.php'); ?>

<div class="main-content">

<div class="d-flex justify-content-between align-items-start mb-4">

    <div>

        <h1 class="page-title">
            Generate QR
        </h1>

        <p class="page-subtitle">
            Create a secure attendance QR code for employees
        </p>

    </div>

    <a
    href="dashboard.php"
    class="cloud-back-btn">

        <i class="fas fa-arrow-left"></i>
        Back

    </a>

</div>

<div class="qr-main-card">

<div class="qr-header">

<div class="qr-icon">
    <i class="fas fa-qrcode"></i>
</div>

<div>
    <h3>Attendance QR System</h3>

    <p>
        Generate a temporary QR code valid for 5 minutes.
    </p>
</div>

</div>

<form method="POST">

<button
type="submit"
name="generate_qr"
class="generate-qr-btn">

Generate QR

</button>

</form>

<?php if($qrImage != '') { ?>

<div class="qr-display-card">

<h3>Active Attendance QR</h3>

<div class="qr-wrapper">
<img
src="<?php echo $qrImage; ?>"
width="300">

<div
id="countdown"
class="qr-timer">

05:00

</div>
</div>
</div>
<?php } ?>

</div>

</div>

</div>

</div>

</div>
<script>

<?php if($qrImage != '') { ?>

var expiry =
<?php echo $_SESSION['qr_expiry']; ?>;

var timer =
setInterval(function(){

var now =
Math.floor(Date.now()/1000);

var remaining =
expiry - now;

if(remaining <= 0)
{
clearInterval(timer);

document.getElementById("countdown").innerHTML =
"Expired";

document.getElementById("countdown").style.background =
"#fee2e2";

document.getElementById("countdown").style.color =
"#dc2626";

location.reload();

return;
}

var minutes =
Math.floor(remaining / 60);

var seconds =
remaining % 60;

document.getElementById(
'countdown'
).innerHTML =
minutes.toString().padStart(2,'0')
+
':'
+
seconds.toString().padStart(2,'0');

},1000);

<?php } ?>

</script>
<?php include('../includes/footer.php'); ?>