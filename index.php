
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>CloudAttend</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
margin:0;
font-family:'Segoe UI',sans-serif;
background:#f8fafc;
min-height:100vh;
overflow:hidden;
}

.bg-circle-1{
position:absolute;
width:400px;
height:400px;
background:rgba(37,99,235,.06);
filter:blur(60px);
border-radius:50%;
top:-100px;
right:-100px;
}

.bg-circle-2{
position:absolute;
width:300px;
height:300px;
background:rgba(37,99,235,.05);
filter:blur(60px);
border-radius:50%;
bottom:-100px;
left:-100px;
}

.hero{
min-height:100vh;
display:flex;
align-items:center;
position:relative;
z-index:2;
}

.logo{
font-size:72px;
font-weight:800;
color:#2563eb;
margin-bottom:20px;
line-height:1;
}

.feature{
display:inline-flex;
align-items:center;

padding:12px 20px;

margin:8px;

background:white;

border-radius:999px;

font-size:15px;
font-weight:600;

color:#334155;

box-shadow:
0 8px 20px rgba(15,23,42,.05);
}

.feature{
margin-bottom:18px;
font-size:17px;
color:#334155;
}

.feature i{
color:#2563eb;
margin-right:12px;
}

.login-card{
background:white;

border:none;

border-radius:32px;

padding:50px;

box-shadow:
0 20px 50px rgba(15,23,42,.08);
}

.login-btn{
    height:64px;

    display:flex;
    align-items:center;
    justify-content:center;
    gap:12px;

    font-size:18px;
    font-weight:700;

    border-radius:18px;

    transition:.3s;
}

.login-btn:hover{
transform:translateY(-3px);
}
.login-btn i{
    margin:0 !important;
    font-size:18px;
}
.admin-btn{
background:#2563eb;
border:none;
}

.employee-btn{
background:#0f172a;
border:none;
}

.footer-text{
margin-top:25px;
font-size:14px;
color:#94a3b8;
}
.portal-icon{
width:80px;
height:80px;

margin:0 auto 25px;

display:flex;
align-items:center;
justify-content:center;

background:#eef4ff;

color:#2563eb;

border-radius:24px;

font-size:34px;
}
.portal-text{
color:#64748b;
margin-bottom:30px;
}
</style>

</head>

<body>

<div class="bg-circle-1"></div>
<div class="bg-circle-2"></div>

<div class="container hero">

<div class="row align-items-center w-100">

<div class="col-lg-8">

<h1 class="logo">
<i class="fas fa-cloud me-2"></i>
CloudAttend
</h1>

<p class="subtitle">
QR Based Attendance Management System
</p>
<span class="badge bg-primary mb-4">
Version 1.0
</span>
<div class="feature">
<i class="fas fa-users"></i>
Employee Management
</div>

<div class="feature">
<i class="fas fa-qrcode"></i>
QR Attendance Tracking
</div>

<div class="feature">
<i class="fas fa-calendar-check"></i>
Attendance Reports & Analytics
</div>

<div class="feature">
<i class="fas fa-paper-plane"></i>
Email Notifications
</div>

<div class="feature">
<i class="fas fa-building"></i>
Department Management
</div>

<div class="feature">
<i class="fas fa-file-alt"></i>
Leave Management
</div>

<p class="footer-text">
Modern cloud-based attendance and employee
management platform.
</p>

</div>

<div class="col-lg-4">

<div class="login-card">
<div class="portal-icon">
    <i class="fas fa-user-shield"></i>
</div>
<h3 class="login-title text-center">
Choose Login Type
</h3>
<p class="portal-text text-center">
Choose how you would like to access CloudAttend
</p>
<a href="login.php"
class="btn btn-primary login-btn admin-btn w-100 mb-3">

    <i class="fas fa-user-shield"></i>
    <span>Admin Login</span>

</a>

<a href="employee/login.php"
class="btn btn-dark login-btn employee-btn w-100">

    <i class="fas fa-user"></i>
    <span>Employee Login</span>

</a>

</div>

</div>

</div>

</div>
<div
style="
position:fixed;
bottom:15px;
right:20px;
color:#64748b;
font-size:14px;
">
© 2026 CloudAttend
</div>
</body>

</html>