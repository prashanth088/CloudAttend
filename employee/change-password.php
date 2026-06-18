<?php

session_start();

if(!isset($_SESSION['employee_id']))
{
    header("Location: login.php");
    exit();
}

include('../config/database.php');

$message = "";

if(isset($_POST['change_password']))
{
    $user_id = $_SESSION['employee_id'];

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $user = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT * FROM users WHERE user_id='$user_id'"
        )
    );

    if(!password_verify(
    $current_password,
    $user['password']
))
{
    $message =
    "<div class='alert alert-danger'>
    Current password is incorrect.
    </div>";
}
    elseif($new_password != $confirm_password)
    {
        $message =
        "<div class='alert alert-warning'>
        Password confirmation does not match.
        </div>";
    }
    else
    {
        $hashedPassword =
password_hash(
    $new_password,
    PASSWORD_DEFAULT
);

mysqli_query(
    $conn,
    "UPDATE users
    SET password='$hashedPassword'
    WHERE user_id='$user_id'"
);

        $message =
        "<div class='alert alert-success'>
        Password changed successfully.
        </div>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Change Password</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>

body{
    background:#eef3f9;
    font-family:'Segoe UI',sans-serif;
}

.main-content{
    margin-left:280px;
    padding:30px;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.page-title{
    font-size:52px;
    font-weight:800;
    color:#0f172a;
}

.page-subtitle{
    color:#64748b;
    font-size:17px;
}

.back-btn{
    background:white;
    color:#2563eb;
    text-decoration:none;
    padding:14px 24px;
    border-radius:18px;
    font-weight:700;
    display:flex;
    gap:10px;
    align-items:center;
    box-shadow:0 10px 25px rgba(15,23,42,.08);
}

.security-card{

    background:white;

    border-radius:30px;

    padding:40px;

    box-shadow:
    0 20px 40px rgba(15,23,42,.08);
}

.security-banner{

    display:flex;

    align-items:center;

    gap:20px;

    margin-bottom:30px;
}

.security-icon{

    width:70px;
    height:70px;

    border-radius:20px;

    background:
    linear-gradient(
    135deg,
    #2563eb,
    #3b82f6
    );

    color:white;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:28px;
}

.form-group{

    margin-bottom:25px;
}

.form-group label{

    font-weight:700;

    margin-bottom:10px;

    display:block;
}

.password-wrapper{

    position:relative;
}

.modern-input{

    width:100%;

    padding:16px 20px;

    border:2px solid #dbe3ef;

    border-radius:18px;

    transition:.3s;
}

.modern-input:focus{

    outline:none;

    border-color:#2563eb;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.15);
}

.toggle-password{

    position:absolute;

    right:18px;

    top:50%;

    transform:translateY(-50%);

    cursor:pointer;

    color:#64748b;
}

#password-strength{

    margin-top:10px;

    color:#64748b;

    font-size:14px;

    font-weight:600;
}

.save-btn{

    background:#2563eb;

    color:white;

    border:none;

    padding:15px 28px;

    border-radius:18px;

    font-weight:700;
}

.message-box .alert{

    border-radius:18px;

    border:none;

    padding:16px;
}

</style>
</head>

<body>

<?php include('sidebar.php'); ?>

<div class="main-content">

<?php include('navbar.php'); ?>

<div class="page-container">

<div class="page-header">

    <div>

        <h1 class="page-title">
            Change Password
        </h1>

        <p class="page-subtitle">
            Keep your account secure by updating your password regularly.
        </p>

    </div>

    <a href="profile.php" class="back-btn">

        <i class="fas fa-arrow-left"></i>

        Back

    </a>

</div>

<div class="security-card">

<h2>Change Password</h2>

<hr>

<?php if($message!=""){ ?>
<div class="message-box">
    <?php echo $message; ?>
</div>
<?php } ?>

<form method="POST">

<div class="form-group">

<label>
Current Password
</label>

<div class="password-wrapper">

<input
type="password"
name="current_password"
id="current_password"
class="modern-input"
required>

<i
class="fas fa-eye toggle-password"
onclick="togglePassword('current_password', this)">
</i>

</div>

</div>

<div class="form-group">

<label>
New Password
</label>

<div class="password-wrapper">

<input
type="password"
name="new_password"
id="new_password"
class="modern-input"
required>

<i
class="fas fa-eye toggle-password"
onclick="togglePassword('new_password', this)">
</i>

</div>

<div id="password-strength">

Password Strength

</div>

</div>

<div class="form-group">

<label>
Confirm Password
</label>

<div class="password-wrapper">

<input
type="password"
name="confirm_password"
id="confirm_password"
class="modern-input"
required>

<i
class="fas fa-eye toggle-password"
onclick="togglePassword('confirm_password', this)">
</i>

</div>

</div>

<div class="action-buttons">

<button
type="submit"
name="change_password"
class="save-btn">

<i class="fas fa-lock"></i>

Update Password

</button>

</div>

</form>

</div>

</div>

</div>
</div>
<script>

function togglePassword(id, icon)
{
    const input =
    document.getElementById(id);

    if(input.type === "password")
    {
        input.type = "text";

        icon.classList.remove("fa-eye");

        icon.classList.add("fa-eye-slash");
    }
    else
    {
        input.type = "password";

        icon.classList.remove("fa-eye-slash");

        icon.classList.add("fa-eye");
    }
}

document
.getElementById("new_password")
.addEventListener("keyup", function(){

    let value = this.value;

    let text = "Weak";

    if(value.length >= 8)
        text = "Medium";

    if(
        value.length >= 10 &&
        /[A-Z]/.test(value) &&
        /[0-9]/.test(value)
    )
        text = "Strong";

    document.getElementById(
        "password-strength"
    ).innerHTML =
    "Strength: <b>" + text + "</b>";

});

</script>
</body>

</html>