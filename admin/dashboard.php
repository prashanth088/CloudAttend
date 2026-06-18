<?php

include('../includes/auth.php');
include('../config/database.php');
$attendanceTrend = mysqli_query(
$conn,
"SELECT
attendance_date,
COUNT(DISTINCT user_id) as total_present
FROM attendance
GROUP BY attendance_date
ORDER BY attendance_date DESC
LIMIT 7"
);
$dates = [];
$presentCounts = [];
if(!$attendanceTrend){
    die(mysqli_error($conn));
}
while($row = mysqli_fetch_assoc($attendanceTrend))
{
    $dates[] = $row['attendance_date'];
    $presentCounts[] = $row['total_present'];
}

$dates = array_reverse($dates);
$presentCounts = array_reverse($presentCounts);
$totalEmployees =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM users
WHERE role='employee'"
)
);

$totalDepartments =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM departments"
)
);

$activeEmployees =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM users
WHERE role='employee'
AND status='active'"
)
);

$inactiveEmployees =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM users
WHERE role='employee'
AND status='inactive'"
)
);

$pendingLeaves =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM leave_requests
WHERE status='Pending'"
)
);
$approvedLeaves =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM leave_requests
WHERE status='Approved'"
)
);

$rejectedLeaves =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM leave_requests
WHERE status='Rejected'"
)
);
$pendingLeavesChart =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM leave_requests
WHERE status='Pending'"
)
);


$activities = mysqli_query(
$conn,
"SELECT
title,
message,
created_at
FROM notifications
ORDER BY notification_id DESC
LIMIT 5"
);
$recentAttendance = mysqli_query(
$conn,
"SELECT attendance.*,
users.full_name
FROM attendance
JOIN users
ON attendance.user_id = users.user_id
ORDER BY attendance.attendance_date DESC
LIMIT 5"
);

$recentLeaves = mysqli_query(
$conn,
"SELECT leave_requests.*,
users.full_name
FROM leave_requests
JOIN users
ON leave_requests.user_id = users.user_id
ORDER BY leave_id DESC
LIMIT 5"
);
$totalEmployeesToday = $totalEmployees;

$presentEmployeesToday =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT DISTINCT user_id
FROM attendance
WHERE attendance_date = CURDATE()"
)
);

$absentEmployeesToday =
$totalEmployeesToday - $presentEmployeesToday;
$departmentAnalytics = mysqli_query(
$conn,
"SELECT departments.department_name,
COUNT(users.user_id) AS total_employees
FROM departments
LEFT JOIN users
ON departments.department_id = users.department_id
AND users.role='employee'
GROUP BY departments.department_id"
);
$departmentNames = [];
$departmentCounts = [];

while($dept = mysqli_fetch_assoc($departmentAnalytics))
{
    $departmentNames[] = $dept['department_name'];
    $departmentCounts[] = $dept['total_employees'];
}
$monthlyAttendance = mysqli_query(
$conn,
"SELECT
attendance_date,
COUNT(*) AS total_present
FROM attendance
WHERE attendance_date >= CURDATE() - INTERVAL 30 DAY
GROUP BY attendance_date
ORDER BY attendance_date"
);
$attendanceDates = [];
$attendanceCounts = [];

while($row = mysqli_fetch_assoc($monthlyAttendance))
{
    $attendanceDates[] =
    $row['attendance_date'];

    $attendanceCounts[] =
    $row['total_present'];
}
$today = date('Y-m-d');

$presentToday = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT DISTINCT user_id
         FROM attendance
         WHERE attendance_date='$today'
         AND status='Present'"
    )
);



$absentToday =
$totalEmployees - $presentToday;

$attendanceRate = 0;

if($totalEmployees > 0)
{
    $attendanceRate =
    round(($presentToday/$totalEmployees)*100);
}
?>

<?php include('../includes/header.php'); ?>
<style>

body{
background:#eef5fd;
}
.card-heading{
font-size:36px;
font-weight:800;
margin-top:10px;
margin-bottom:10px;
color:#0f172a;
}
.dashboard-card{
background:white;
border:none;
border-radius:20px;
margin:10px 0;
box-shadow:0 8px 25px rgba(15,23,42,0.06);
transition:.3s;
}

.dashboard-card:hover{
transform:translateY(-3px);
box-shadow:0 12px 30px rgba(15,23,42,0.1);
}

.stat-number{
font-size:42px;
font-weight:700;
color:#2563eb;
}

.section-card{
background:white;
border:none;
border-radius:20px;
box-shadow:0 8px 25px rgba(15,23,42,0.06);
padding:20px;
}
.dashboard-card .card-body{
padding:24px;
}
.dashboard-title{
    font-size:76px;
    font-weight:900;
    color:#0b132b;
    line-height:0.95;
    margin-bottom:12px;
    letter-spacing:-3px;
}
.dashboard-subtitle{
    font-size:18px;
    color:#64748b;
    margin-bottom:40px;
    font-weight:500;
}
.modern-table{
    border-collapse:separate;
    border-spacing:0 12px;
    width:100%;
}

.modern-table thead th{
    border:none;
    background:#f8fbff;
    color:#0f172a;
    font-size:15px;
    font-weight:700;
    padding:18px;
}

.modern-table tbody tr{
    background:white;
    box-shadow:0 4px 12px rgba(15,23,42,0.04);
    transition:.3s;
}

.modern-table tbody tr:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(15,23,42,0.08);
}

.modern-table td{
    border:none;
    padding:18px;
    vertical-align:middle;
}

.modern-table tbody tr td:first-child{
    border-radius:14px 0 0 14px;
}

.modern-table tbody tr td:last-child{
    border-radius:0 14px 14px 0;
}

.status-present{
    background:#dcfce7;
    color:#15803d;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.status-late{
    background:#fff7ed;
    color:#ea580c;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.status-absent{
    background:#fee2e2;
    color:#dc2626;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}
.status-approved{
    background:#dcfce7;
    color:#15803d;
}

.status-rejected{
    background:#fee2e2;
    color:#dc2626;
}

.status-pending{
    background:#fef3c7;
    color:#b45309;
}
</style>

<div class="d-flex">

<?php include('../includes/sidebar.php'); ?>

<div class="flex-grow-1" style="margin-left:265px;">

<?php include('../includes/navbar.php'); ?>

<div
class="container-fluid"
style="
padding-top:120px;
padding-left:30px;
padding-right:30px;
">

<h1 class="dashboard-title">
Dashboard
</h1>

<p class="dashboard-subtitle">
Welcome to CloudAttend Administration Panel
</p>

<div class="row">

    <div class="col-md-3">

        <div class="card dashboard-card gradient-blue">

            <div class="card-body">

                <h6>Total Employees</h6>

                <h2 class="stat-number">
<?php echo $totalEmployees; ?>
</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card dashboard-card gradient-green">

            <div class="card-body">

                <h6>Departments</h6>

                <h2 class="stat-number">
                <?php echo $totalDepartments; ?>
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card dashboard-card gradient-orange">

            <div class="card-body">

                <h6>Active Employees</h6>

                <h2 class="stat-number">
                <?php echo $activeEmployees; ?>
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card dashboard-card gradient-red">

            <div class="card-body">

                <h6>Inactive Employees</h6>

                <h2 class="stat-number">
                <?php echo $inactiveEmployees; ?>
                </h2>

            </div>

        </div>

    </div>


<div class="col-md-3">

    <div class="card dashboard-card gradient-red">

        <div class="card-body">

            <h6>Pending Leaves</h6>

            <h2 class="stat-number">
            <?php echo $pendingLeaves; ?>
            </h2>

        </div>

    </div>

</div>
</div>
<div class="row mt-4">

<div class="col-md-4">

<div class="card dashboard-card">

<div class="card-body">

<h5 class="text-success mb-3">
Present Today
</h5>

<h2 class="stat-number text-success">
<?php echo $presentToday; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card dashboard-card">

<div class="card-body">

<h5 class="text-danger mb-3">
Absent Today
</h5>

<h2 class="stat-number text-danger">
<?php echo $absentToday; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card dashboard-card">

<div class="card-body">

<h5 class="text-primary mb-3">
Attendance Rate
</h5>

<h2 class="stat-number text-primary">
<?php echo $attendanceRate; ?>%
</h2>

</div>

</div>

</div>

</div>
<!-- Recent Attendance -->
<div class="row">
    <div class="col-12">
        <div class="dashboard-card mt-4">
            <div class="card-body">
                <h3 class="card-heading">Recent Attendance</h3>
<table class="modern-table">
    <thead>
        <tr>
            <th>Employee</th>
            <th>Date</th>
            <th>Check In</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($recentAttendance)) { ?>
        <tr>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['attendance_date']; ?></td>
            <td><?php echo $row['check_in']; ?></td>
            <td>

<?php

if($row['status']=='Present')
{
    echo "<span class='status-present'>Present</span>";
}
elseif($row['status']=='Late')
{
    echo "<span class='status-late'>Late</span>";
}
else
{
    echo "<span class='status-absent'>Absent</span>";
}

?>

</td>
        </tr>
        <?php } ?>
    </tbody>
</table>
            </div>
        </div>
    </div>
</div>

<!-- Recent Leave Requests -->
<div class="row">
<div class="col-12">

<div class="dashboard-card mt-4">

<div class="card-body">

<h3 class="card-heading">Recent Leave Requests</h3>


<table class="modern-table">

<thead>

<tr>

<th>Employee</th>
<th>Leave Type</th>
<th>Start Date</th>
<th>End Date</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($recentLeaves)) { ?>

<tr>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['leave_type']; ?></td>

<td><?php echo $row['start_date']; ?></td>

<td><?php echo $row['end_date']; ?></td>

<td>

<?php

if($row['status'] == 'Approved')
{
    echo "<span class='status-present'>Approved</span>";
}
elseif($row['status'] == 'Rejected')
{
    echo "<span class='status-absent'>Rejected</span>";
}
else
{
    echo "<span class='status-late'>Pending</span>";
}

?>

</td>

</tr>

<?php } ?>

</tbody>

</table>
</div>
</div>
</div>
</div>
<div class="row">
<div class="col-12">

<div class="dashboard-card mt-4">

<div class="card-body">

<h3 class="card-heading">Today's Attendance Analytics</h3>

<div class="row">

<div class="col-md-6">

<div style="height:250px; width:250px; margin:auto;">
<canvas id="attendanceChart"></canvas>
</div>

</div>

<div class="col-md-6">

<h5 class="mt-4">Summary</h5>

<p>
Present Employees:
<strong class="text-success">
<?php echo $presentEmployeesToday; ?>
</strong>
</p>

<p>
Absent Employees:
<strong class="text-danger">
<?php echo $absentEmployeesToday; ?>
</strong>
</p>

<p>
Attendance Rate:
<strong class="text-success">
<?php echo $attendanceRate; ?>%
</strong>
</p>

</div>

</div>

</div>
</div>
</div>
</div>
<div class="row">
<div class="col-12">

<div class="dashboard-card mt-4">

<div class="card-body">

<h3 class="card-heading">Attendance Trend (Last 7 Days)</h3>

<div style="height:350px;">
    <canvas id="trendChart"></canvas>
</div>

</div>
</div>
</div>
</div>
<div class="row">
<div class="col-12">

<div class="dashboard-card mt-4">

<div class="card-body">

<h3 class="card-heading">Leave Analytics</h3>

<div class="row">

<div class="col-md-6">

<div style="height:300px;">
<canvas id="leaveChart"></canvas>
</div>

</div>

<div class="col-md-6">

<h5 class="mt-4">Summary</h5>

<p>
Approved Leaves:
<strong class="text-success">
<?php echo $approvedLeaves; ?>
</strong>
</p>

<p>
Pending Leaves:
<strong class="text-warning">
<?php echo $pendingLeavesChart; ?>
</strong>
</p>

<p>
Rejected Leaves:
<strong class="text-danger">
<?php echo $rejectedLeaves; ?>
</strong>
</p>

</div>

</div>
</div>
</div>
</div>
</div>
<div class="row">
<div class="col-12">

<div class="dashboard-card mt-4">

<div class="card-body">

<h3 class="card-heading">Department Analytics</h3>

<div class="row">

<div class="col-md-6">

<div style="height:350px;">
<canvas id="departmentChart"></canvas>
</div>

</div>

<div class="col-md-6">

<h5 class="mt-4">Department Summary</h5>

<?php
for($i=0; $i<count($departmentNames); $i++)
{
?>
<p>
<strong><?php echo $departmentNames[$i]; ?></strong> :
<?php echo $departmentCounts[$i]; ?> Employees
</p>
<?php
}
?>

</div>

</div>
</div>
</div>
</div>
</div>

<!-- Recent Activity -->

<div class="row">
<div class="col-12">

<div class="dashboard-card mt-4">

<div class="card-body">

<h3 class="card-heading">Recent Activity</h3>

<ul class="list-group">

<?php while($activity = mysqli_fetch_assoc($activities)) { ?>

<li class="list-group-item">

<strong>
<?php echo $activity['title']; ?>
</strong>

<br>

<small>
<?php echo $activity['message']; ?>
</small>

<br>

<small class="text-muted">

<?php echo $activity['created_at']; ?>

</small>

</li>

<?php } ?>

</ul>

</div>

</div>

</div>
</div>
</div>
</div>
</div>

<?php include('../includes/footer.php'); ?>
<script>

window.onload = function()
{
const attendanceChart =
document.getElementById(
'attendanceChart'
);

new Chart(attendanceChart,{
responsive:true,
maintainAspectRatio:false,
type: 'doughnut',

data:
{
labels:
[
'Present',
'Absent'
],

datasets:
[
{
data:
[
<?php echo $presentEmployeesToday; ?>,
<?php echo $absentEmployeesToday; ?>
],

backgroundColor:
[
'#198754',
'#dc3545'
]
}
]
}
}
);
};

</script>
<script>

const trendChart =
document.getElementById('trendChart');

new Chart(
trendChart,
{
type:'line',

data:
{
labels:
<?php echo json_encode($dates); ?>,

datasets:
[
{
label:'Present Employees',

data:
<?php echo json_encode($presentCounts); ?>,

borderColor:'#0d6efd',

backgroundColor:
'rgba(13,110,253,0.2)',

fill:true,

tension:0.4
}
]
},

options:
{
responsive:true,
maintainAspectRatio:false
}
}
);

</script>
<script>

const leaveChart =
document.getElementById('leaveChart');

new Chart(
leaveChart,
{
type:'doughnut',

data:
{
labels:
[
'Approved',
'Pending',
'Rejected'
],

datasets:
[
{
data:
[
<?php echo $approvedLeaves; ?>,
<?php echo $pendingLeavesChart; ?>,
<?php echo $rejectedLeaves; ?>
],

backgroundColor:
[
'#198754',
'#ffc107',
'#dc3545'
]
}
]
},

options:
{
responsive:true,
maintainAspectRatio:false
}
}
);

</script>
<script>

const departmentCtx =
document.getElementById('departmentChart');

new Chart(departmentCtx, {

type: 'pie',

data: {

labels:
<?php echo json_encode($departmentNames); ?>,

datasets: [{

data:
<?php echo json_encode($departmentCounts); ?>,

backgroundColor: [
'#0d6efd',
'#198754',
'#ffc107',
'#dc3545',
'#6f42c1',
'#20c997'
]

}]
}

});

</script>
