<?php
include('config/database.php');
include('includes/session.php');
if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password']))
        {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['full_name'];

            if($user['role'] == 'admin')
            {
                header("Location: admin/dashboard.php");
                exit();
            }
        }
        else
        {
            echo "Invalid Password";
        }
    }
    else
    {
        echo "User Not Found";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CloudAttend Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>

        body{
    background:#f8fafc;
    font-family:'Segoe UI',sans-serif;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}

.login-wrapper{
    width:1250px;
    max-width:95%;
}

.login-card{
    border:none;
    border-radius:32px;
    overflow:hidden;

    background:#ffffff;

    box-shadow:
    0 20px 50px rgba(15,23,42,.08);
}

.left-panel{
    background:linear-gradient(
        135deg,
        #2563eb,
        #3b82f6
    );

    color:white;

    padding:80px 70px;

    position:relative;

    min-height:700px;

    display:flex;
    flex-direction:column;
    justify-content:center;
}

.left-panel::before{
    content:'';

    position:absolute;

    width:280px;
    height:280px;

    background:rgba(255,255,255,.08);

    border-radius:50%;

    top:-80px;
    right:-80px;
}

.left-panel::after{
    content:'';

    position:absolute;

    width:220px;
    height:220px;

    background:rgba(255,255,255,.05);

    border-radius:50%;

    bottom:-60px;
    left:-60px;
}
.brand-icon{
    width:90px;
    height:90px;

    background:rgba(255,255,255,.15);

    border-radius:24px;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:42px;

    margin-bottom:30px;

    position:relative;
    z-index:2;
}
.brand-title{
    font-size:64px;
    font-weight:800;
    line-height:1.2;
    word-break:normal;
    overflow-wrap:normal;
    margin-bottom:20px;
    position:relative;
    z-index:2;
}

.brand-subtitle{
    font-size:24px;
    line-height:1.4;
    font-weight:700;
    line-height:1.4;
    margin-bottom:30px;
    position:relative;
    z-index:2;
}

.brand-text{
    font-size:18px;
    line-height:1.8;
    opacity:.95;
    position:relative;
    z-index:2;
}

.right-panel{
    padding:80px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.login-title{
    font-size:48px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:10px;
}

.login-subtitle{
    color:#64748b;
    font-size:18px;
    margin-bottom:40px;
}
.login-badge{
    display:inline-flex;

    align-items:center;

    padding:10px 18px;

    background:#eff6ff;

    color:#2563eb;

    border-radius:999px;

    font-size:14px;

    font-weight:600;

    margin-bottom:35px;
}
.login-label{
    font-weight:600;
    margin-bottom:8px;
    color:#334155;
}

.login-input{
    height:64px;
    border:1px solid #dbe3ef;
    border-radius:18px;
    padding:0 20px;
    font-size:16px;
    transition:.3s;
}

.login-input:focus{
    border-color:#2563eb;
    box-shadow:
    0 0 0 4px rgba(37,99,235,.15);
}

.btn-login{
    height:64px;

    border:none;

    border-radius:18px;

    background:#2563eb;

    color:white;

    font-size:20px;

    font-weight:700;

    display:flex;

    align-items:center;

    justify-content:center;

    transition:.3s;
}

.btn-login:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

    </style>

</head>
<body>

<div class="login-wrapper">

    <div class="row g-0">

        <div class="col-lg-10">

            <div class="card login-card">

                <div class="row g-0">

                    <div class="col-md-6 left-panel">
                        <div class="brand-icon">
    <i class="fas fa-cloud"></i>
</div>
    <h1 class="brand-title">
        CloudAttend
    </h1>

    <h4 class="brand-subtitle">
        Smart Workforce Attendance Platform
    </h4>

    <p class="brand-text">
        Manage attendance, employees,
        departments, leave requests,
        QR-based check-ins and reports
        from a single powerful dashboard.
    </p>

</div>

                    <div class="col-md-6 right-panel">

    <h2 class="login-title">
    Welcome Back
</h2>

    <p class="login-subtitle">
        Sign in to continue to CloudAttend
    </p>
        <div class="login-badge">
    Administrator Access
</div>
    <form method="POST">

        <div class="mb-4">

            <label class="login-label">
                Email Address
            </label>

            <input
                type="email"
                name="email"
                class="form-control login-input"
                placeholder="Enter your email"
                required>

        </div>

        <div class="mb-4">

            <label class="login-label">
                Password
            </label>

            <input
                type="password"
                name="password"
                class="form-control login-input"
                placeholder="Enter your password"
                required>

        </div>

        <button
            type="submit"
            name="login"
            class="btn btn-login w-100">

            Sign In

        </button>

    </form>

</div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>