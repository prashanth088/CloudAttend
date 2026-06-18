<?php

session_start();

include('../config/database.php');

$error = "";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE email='$email'
         AND role='employee'"
    );

    if(mysqli_num_rows($query) > 0)
    {
        $user = mysqli_fetch_assoc($query);

        if(password_verify(
            $password,
            $user['password']
        ))
        {
            $_SESSION['employee_id']
                = $user['user_id'];

            $_SESSION['employee_name']
                = $user['full_name'];

            header(
                "Location: dashboard.php"
            );
            exit();
        }
    }

    $error = "Invalid Login";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Employee Login</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    .employee-login-body{
    margin:0;
    min-height:100vh;
    background:#f8fafc;
    font-family:'Segoe UI',sans-serif;

    display:flex;
    align-items:center;
    justify-content:center;
}

.employee-login-wrapper{
    width:1100px;
    max-width:95%;

    background:white;
    border-radius:30px;

    overflow:hidden;

    display:grid;
    grid-template-columns:1fr 1fr;

    box-shadow:0 20px 60px rgba(15,23,42,.08);
}

.employee-brand-panel{
    background:linear-gradient(
        135deg,
        #2563eb,
        #3b82f6
    );

    color:white;

    padding:70px 60px;

    display:flex;
    flex-direction:column;
    justify-content:center;

    position:relative;
}

.employee-brand-panel::before{
    content:'';

    position:absolute;

    width:250px;
    height:250px;

    background:rgba(255,255,255,.08);

    border-radius:50%;

    top:-80px;
    right:-80px;
}

.employee-brand-panel::after{
    content:'';

    position:absolute;

    width:220px;
    height:220px;

    background:rgba(255,255,255,.08);

    border-radius:50%;

    bottom:-100px;
    left:-80px;
}

.employee-brand-icon{
    width:90px;
    height:90px;

    background:rgba(255,255,255,.15);

    border-radius:24px;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:35px;

    margin-bottom:30px;
}

.employee-brand-title{
    font-size:60px;
    font-weight:800;
    margin-bottom:10px;
}

.employee-brand-subtitle{
    font-size:32px;
    font-weight:700;
    margin-bottom:25px;
}

.employee-brand-text{
    font-size:20px;
    line-height:1.8;
    opacity:.95;
}

.employee-login-panel{
    padding:70px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.employee-login-title{
    font-size:60px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:10px;
}

.employee-login-subtitle{
    font-size:22px;
    color:#64748b;
    margin-bottom:40px;
}

.employee-label{
    font-weight:600;
    color:#334155;
    margin-bottom:10px;
    display:block;
}

.employee-input{
    width:100%;
    height:64px;

    border:1px solid #dbe4f0;
    border-radius:18px;

    padding:0 20px;

    font-size:17px;

    outline:none;
}

.employee-input:focus{
    border-color:#2563eb;
}

.employee-login-btn{
    width:100%;
    height:64px;

    border:none;
    border-radius:18px;

    background:#2563eb;
    color:white;

    font-size:20px;
    font-weight:700;

    transition:.3s;
}

.employee-login-btn:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

.employee-alert{
    border-radius:16px;
}
</style>
</head>

<body class="employee-login-body">

<div class="employee-login-wrapper">

    <!-- Left Side -->
    <div class="employee-brand-panel">

        <div class="employee-brand-icon">
            <i class="fas fa-user"></i>
        </div>

        <h1 class="employee-brand-title">
            Employee Portal
        </h1>

        <h3 class="employee-brand-subtitle">
            CloudAttend Workforce System
        </h3>

        <p class="employee-brand-text">
            Access attendance records, submit leave requests,
            scan QR attendance and manage your profile
            from a single dashboard.
        </p>

    </div>

    <!-- Right Side -->
    <div class="employee-login-panel">

        <h1 class="employee-login-title">
            Welcome Back
        </h1>

        <p class="employee-login-subtitle">
            Sign in to continue
        </p>

        <?php if($error!="") { ?>

        <div class="alert alert-danger employee-alert">
            <?php echo $error; ?>
        </div>

        <?php } ?>

        <form method="POST">

            <div class="mb-4">

                <label class="employee-label">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    class="employee-input"
                    placeholder="Enter your email"
                    required>

            </div>

            <div class="mb-4">

                <label class="employee-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="employee-input"
                    placeholder="Enter your password"
                    required>

            </div>

            <button
                type="submit"
                name="login"
                class="employee-login-btn">

                Sign In

            </button>

        </form>

    </div>

</div>

</body>
</html>