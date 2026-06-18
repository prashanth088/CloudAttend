<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">

<div class="menu-title" style="margin-top:25px;">
MAIN MENU
</div>

<ul class="nav flex-column">

<li class="nav-item">
<a class="nav-link sidebar-link
<?php if($current_page=='dashboard.php') echo 'active'; ?>"
href="/CloudAttend/admin/dashboard.php">

<i class="fas fa-chart-line"></i>
Dashboard

</a>
</li>

<li class="nav-item">
<a class="nav-link sidebar-link
<?php if($current_page=='employees.php') echo 'active'; ?>"
href="/CloudAttend/admin/employees.php">

<i class="fas fa-users"></i>
Employees

</a>
</li>

<li class="nav-item">
<a class="nav-link sidebar-link
<?php if($current_page=='departments.php') echo 'active'; ?>"
href="/CloudAttend/admin/departments.php">

<i class="fas fa-building"></i>
Departments

</a>
</li>

<li class="nav-item">
<a class="nav-link sidebar-link
<?php if($current_page=='attendance.php') echo 'active'; ?>"
href="/CloudAttend/admin/attendance.php">

<i class="fas fa-calendar-check"></i>
Attendance

</a>
</li>

<li class="nav-item">
<a class="nav-link sidebar-link
<?php if($current_page=='leave-requests.php') echo 'active'; ?>"
href="/CloudAttend/admin/leave-requests.php">

<i class="fas fa-file-alt"></i>
Leave Requests

</a>
</li>

<li class="nav-item">
<a class="nav-link sidebar-link
<?php if($current_page=='generate-qr.php') echo 'active'; ?>"
href="/CloudAttend/admin/generate-qr.php">

<i class="fas fa-qrcode"></i>
Generate QR

</a>
</li>

<li class="nav-item">
<a class="nav-link sidebar-link
<?php if($current_page=='index.php') echo 'active'; ?>"
href="/CloudAttend/reports/index.php">

<i class="fas fa-chart-pie"></i>
Reports

</a>
</li>
<div style="
margin-top:40px;
padding:20px;
text-align:center;
font-size:12px;
color:#94a3b8;
">
CloudAttend Admin
</div>
</ul>

</div>