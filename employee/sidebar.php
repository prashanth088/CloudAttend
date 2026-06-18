<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="employee-sidebar">

    <ul class="employee-menu">

        <li>
            <a href="dashboard.php" class="<?php echo ($current_page=='dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="scan-qr.php" class="<?php echo ($current_page=='scan-qr.php') ? 'active' : ''; ?>">
                <i class="fas fa-qrcode"></i>
                Scan QR
            </a>
        </li>

        <li>
            <a href="attendance-calendar.php" class="<?php echo ($current_page=='attendance-calendar.php') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-check"></i>
                Attendance
            </a>
        </li>

        <li>
            <a href="leave-request.php" class="<?php echo ($current_page=='leave-request.php') ? 'active' : ''; ?>">
                <i class="fas fa-paper-plane"></i>
                Request Leave
            </a>
        </li>

        <li>
            <a href="my-leaves.php" class="<?php echo ($current_page=='my-leaves.php') ? 'active' : ''; ?>">
                <i class="fas fa-file-alt"></i>
                Leave Requests
            </a>
        </li>

        <li>
            <a href="notifications.php" class="<?php echo ($current_page=='notifications.php') ? 'active' : ''; ?>">
                <i class="fas fa-bell"></i>
                Notifications
            </a>
        </li>

        <li>
            <a href="profile.php" class="<?php echo ($current_page=='profile.php') ? 'active' : ''; ?>">
                <i class="fas fa-user"></i>
                Profile
            </a>
        </li>

        <li>
            <a href="logout.php" class="logout-link">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </li>

    </ul>
<style>
    
.employee-sidebar{

    width:280px;

    background:#ffffff;

    padding:80px 18px 30px;

    position:fixed;

    left:0;
    top:0;

    height:100vh;

    border-right:none;

    border-top-right-radius:32px;
    border-bottom-right-radius:32px;

    box-shadow:
        12px 0 35px rgba(15,23,42,.06);

    z-index:1000;

    overflow-y:auto;
}

.employee-sidebar::-webkit-scrollbar{
    width:6px;
}

.employee-sidebar::-webkit-scrollbar-track{
    background:transparent;
}

.employee-sidebar::-webkit-scrollbar-thumb{
    background:#dbeafe;
    border-radius:999px;
}

.employee-menu{
    list-style:none;
    padding:0;
    margin:0;
}

.employee-menu li{
    margin-bottom:12px;
}

.employee-menu li a{

    height: 62px;

    border-radius:20px;

    padding:0 20px;

    display:flex;
    align-items:center;

    gap:18px;

    text-decoration:none;

    color:#475569;

    font-size:18px;

    font-weight:600;

    transition:.3s;
}

.employee-menu li a:hover{

    background:#eff6ff;

    color:#2563eb;
}

.employee-menu .active{

    background:#2563eb;

    color:white;
}

.logout-link{

    color:#ef4444 !important;
}
</style>
<div style="
margin-top:180px;
padding:20px;
text-align:center;
font-size:12px;
color:#94a3b8;
">
CloudAttend Employee
</div>
</div>