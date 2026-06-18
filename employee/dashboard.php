<?php

session_start();

if(!isset($_SESSION['employee_id']))
{
    header("Location: login.php");
    exit();
}

include('../config/database.php');

$user_id = $_SESSION['employee_id'];
$user =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT users.*,
departments.department_name
FROM users
LEFT JOIN departments
ON users.department_id =
departments.department_id
WHERE users.user_id='$user_id'"
)
);
$activeShiftQuery =
mysqli_query(
$conn,
"
SELECT shift_name
FROM employee_shift_history
WHERE user_id='$user_id'
AND effective_from <= CURDATE()
ORDER BY effective_from DESC
LIMIT 1
"
);

if(mysqli_num_rows($activeShiftQuery) > 0)
{
    $activeShift =
    mysqli_fetch_assoc($activeShiftQuery);

    $user['shift'] =
    $activeShift['shift_name'];
}
$joiningDate =
$user['joining_date'];
$todayRecord =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT *
FROM attendance
WHERE user_id='$user_id'
AND attendance_date = CURDATE()
LIMIT 1"
)
);

$shiftEnd = '';

switch($user['shift'])
{
    case 'Morning':
        $shiftEnd = '14:00:00';
        break;

    case 'General':
        $shiftEnd = '18:30:00';
        break;

    case 'Evening':
        $shiftEnd = '22:00:00';
        break;

    case 'Night':
        $shiftEnd = '06:00:00';
        break;

    default:
        $shiftEnd = '18:30:00';
}

$currentTime =
date('H:i:s');

if(!$todayRecord)
{
    if(
        $user['shift'] != 'Night'
        &&
        strtotime($currentTime)
        >
        strtotime($shiftEnd)
    )
    {
        $todayStatus = 'Absent';
    }
    else
    {
        $todayStatus =
        'Not Checked-In Yet';
    }
}
else
{
    $todayStatus =
    $todayRecord['status'];
}
$attendanceDates = [];
$attendanceCounts = [];

$trendQuery =
mysqli_query(
$conn,
"
SELECT attendance_date,status
FROM attendance
WHERE user_id='$user_id'
AND attendance_date >= CURDATE() - INTERVAL 30 DAY
ORDER BY attendance_date
"
);

while($row = mysqli_fetch_assoc($trendQuery))
{
    $attendanceDates[] =
    date(
        'd M',
        strtotime($row['attendance_date'])
    );

    if(
        $row['status'] == 'Present'
        ||
        $row['status'] == 'Late'
    )
    {
        $attendanceCounts[] = 1;
    }
    else
    {
        $attendanceCounts[] = 0;
    }
}
$totalAttendance =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM attendance
WHERE user_id='$user_id'
AND status IN ('Present','Late')"
)
);
$totalLates =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM attendance
WHERE user_id='$user_id'
AND status='Late'"
)
);
$lateThisMonth =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM attendance
WHERE user_id='$user_id'
AND status='Late'
AND MONTH(attendance_date)=MONTH(CURDATE())
AND YEAR(attendance_date)=YEAR(CURDATE())"
)
);
$rejectedLeaves =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM leave_requests
WHERE user_id='$user_id'
AND status='Rejected'"
)
);
// Last Check-In Time

$lastCheckinTime = "--";

$lastCheckinQuery =
mysqli_query(
$conn,
"
SELECT check_in
FROM attendance
WHERE user_id='$user_id'
AND check_in IS NOT NULL
ORDER BY check_in DESC
LIMIT 1
"
);

if(mysqli_num_rows($lastCheckinQuery) > 0)
{
    $lastCheckinRow =
    mysqli_fetch_assoc($lastCheckinQuery);

    $lastCheckinTime =
    date(
        'h:i A',
        strtotime($lastCheckinRow['check_in'])
    );
}


$presentThisMonth =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM attendance
WHERE user_id='$user_id'
AND status IN ('Present','Late')
AND MONTH(attendance_date)=MONTH(CURDATE())
AND YEAR(attendance_date)=YEAR(CURDATE())"
)
);

$totalLeavesTaken = 0;

$leaveQuery =
mysqli_query(
$conn,
"
SELECT start_date,end_date
FROM leave_requests
WHERE user_id='$user_id'
AND status='Approved'
"
);

while($leave = mysqli_fetch_assoc($leaveQuery))
{
    $start = strtotime($leave['start_date']);
    $end   = strtotime($leave['end_date']);

    for(
        $pointer = $start;
        $pointer <= $end;
        $pointer += 86400
    )
    {
        $leaveDate =
        date('Y-m-d',$pointer);

        if($leaveDate > date('Y-m-d'))
        {
            continue;
        }

        $attendanceCheck =
        mysqli_num_rows(
            mysqli_query(
                $conn,
                "
                SELECT attendance_id
                FROM attendance
                WHERE user_id='$user_id'
                AND attendance_date='$leaveDate'
                "
            )
        );

        if($attendanceCheck == 0)
        {
            $totalLeavesTaken++;
        }
    }
}
$leaveTakenThisMonth = 0;

$leaveQuery =
mysqli_query(
$conn,
"
SELECT start_date,end_date
FROM leave_requests
WHERE user_id='$user_id'
AND status='Approved'
"
);

while($leave = mysqli_fetch_assoc($leaveQuery))
{
    $start = strtotime($leave['start_date']);
    $end   = strtotime($leave['end_date']);

    for(
        $pointer = $start;
        $pointer <= $end;
        $pointer += 86400
    )
    {
        $leaveDate =
        date('Y-m-d',$pointer);

        if($leaveDate > date('Y-m-d'))
        {
            continue;
        }

        $attendanceCheck =
        mysqli_num_rows(
            mysqli_query(
                $conn,
                "
                SELECT attendance_id
                FROM attendance
                WHERE user_id='$user_id'
                AND attendance_date='$leaveDate'
                "
            )
        );

        if(
            $attendanceCheck == 0
            &&
            date('m',strtotime($leaveDate)) == date('m')
            &&
            date('Y',strtotime($leaveDate)) == date('Y')
        )
        {
            $leaveTakenThisMonth++;
        }
    }
}
$approvedLeaves =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM leave_requests
WHERE user_id='$user_id'
AND status='Approved'"
)
);

$pendingLeaves =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM leave_requests
WHERE user_id='$user_id'
AND status='Pending'"
)
);
// Attendance Percentage

$presentDays =
mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
         FROM attendance
         WHERE user_id='$user_id'
         AND status IN ('Present','Late')"
    )
);

$workingDays = 0;

$startDate =
new DateTime($joiningDate);

$endDate =
new DateTime(date('Y-m-d'));

while($startDate <= $endDate)
{
    $dayOfWeek =
    $startDate->format('N');

    if($dayOfWeek < 6)
    {
        $workingDays++;
    }

    $startDate->modify('+1 day');
}

$effectiveWorkingDays =
$workingDays -
$approvedLeaves;

$totalAttendanceDays =
$presentDays;


// Last Attendance

$lastAttendance =
mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT attendance_date
         FROM attendance
         WHERE user_id='$user_id'
         ORDER BY attendance_date DESC
         LIMIT 1"
    )
);

// Current Month Attendance

$currentMonth =
date('m');

$currentYear =
date('Y');

$monthPresent =
mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
         FROM attendance
         WHERE user_id='$user_id'
         AND status IN ('Present','Late')
         AND MONTH(attendance_date)='$currentMonth'
         AND YEAR(attendance_date)='$currentYear'"
    )
);

$monthAbsent = 0;
$monthLeave = 0;

$totalDays =
cal_days_in_month(
    CAL_GREGORIAN,
    $currentMonth,
    $currentYear
);

$today = date('Y-m-d');

$attendanceData = [];

$attendanceQuery =
mysqli_query(
    $conn,
    "SELECT attendance_date,status
     FROM attendance
     WHERE user_id='$user_id'"
);

while($row =
mysqli_fetch_assoc($attendanceQuery))
{
    $attendanceData[
        $row['attendance_date']
    ] = $row['status'];
}

$leaveData = [];

$leaveQuery =
mysqli_query(
    $conn,
    "SELECT start_date,end_date
     FROM leave_requests
     WHERE user_id='$user_id'
     AND status='Approved'"
);

while($leave =
mysqli_fetch_assoc($leaveQuery))
{
    $start =
    strtotime($leave['start_date']);

    $end =
    strtotime($leave['end_date']);

    for(
        $pointer=$start;
        $pointer<=$end;
        $pointer+=86400
    )
    {
        $leaveData[
            date('Y-m-d',$pointer)
        ] = true;
    }
}

for($day=1;$day<=$totalDays;$day++)
{
    $date =
    date(
        'Y-m-d',
        strtotime("$currentYear-$currentMonth-$day")
    );

    $dayOfWeek =
    date(
        'N',
        strtotime($date)
    );

    if(
        $date < $joiningDate
        ||
        $date >= $today
    )
    {
        continue;
    }

    if(isset($attendanceData[$date]))
    {
        continue;
    }

    if(isset($leaveData[$date]))
    {
        $monthLeave++;
        continue;
    }

    if($dayOfWeek != 6 && $dayOfWeek != 7)
    {
        $monthAbsent++;
    }
}

$absentThisMonth = $monthAbsent;

$monthEffectiveTotal =
$monthPresent +
$monthAbsent +
$monthLeave;
if($monthEffectiveTotal > 0)
{
    $attendancePercentage =
    round(
        (
            $monthPresent
            /
            $monthEffectiveTotal
        ) * 100
    );
}
else
{
    $attendancePercentage = 0;
}
$leaveThisMonth =
mysqli_num_rows(
mysqli_query(
$conn,
"
SELECT *
FROM leave_requests
WHERE user_id='$user_id'
AND status='Approved'
AND MONTH(start_date)=MONTH(CURDATE())
AND YEAR(start_date)=YEAR(CURDATE())
"
)
);
$recentNotifications =
mysqli_query(
$conn,
"SELECT *
FROM notifications
WHERE user_id='$user_id'
ORDER BY notification_id DESC
LIMIT 5"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Employee Dashboard</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    .employee-dashboard-body{
    background:#f8fafc;
    margin:0;
}



.employee-sidebar{
    width:260px;
    height:100vh;

    position:fixed;
    left:0;
    top:0;

    background:white;

    border-right:1px solid #e5e7eb;

    padding:20px;

    overflow-y:auto;

    z-index:1000;
}

.employee-logo{

    display:flex;
    align-items:center;

    gap:14px;

    padding:14px 10px 20px 12px;

    margin-bottom:30px;

    color:#2563eb;

    font-size:34px;
    font-weight:800;
}

.employee-menu{
    list-style:none;
    padding:0;
}

.employee-menu li{
    margin-bottom:10px;
}

.employee-menu a{
    display:flex;
    align-items:center;
    gap:12px;

    padding:14px 18px;

    text-decoration:none;

    color:#475569;

    border-radius:14px;

    font-weight:600;

    transition:.3s;
}

.employee-menu a:hover{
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
.employee-logo i{
    font-size:38px;
    flex-shrink:0;
}

.employee-logo span{
    line-height:1;
    letter-spacing:-0.5px;
}
.employee-logo{
    border-bottom:1px solid #e5e7eb;
}
.employee-main-content{

    margin-left:280px;

    padding:28px;

    min-height:100vh;
}



.employee-page-content{
    padding:0;
}

.employee-page-title{
    font-weight:700;
    color:#0f172a;
}


.dashboard-main-card{
    border:none;
    background:transparent;
}

.employee-hero-card{

    position:relative;

    overflow:hidden;

    border-radius:32px;

    padding:40px;

    background:
linear-gradient(
135deg,
#7dd3fc,
#93c5fd,
#bfdbfe
);

    box-shadow:
    0 10px 10px rgba(37,99,235,.18);

    border:none;
}
.employee-hero-card::before{

    content:'';

    position:absolute;

    width:280px;
    height:280px;

    background:
    rgba(255,255,255,.35);

    border-radius:50%;

    top:-100px;
    right:-80px;
}

.employee-hero-card::after{

    content:'';

    position:absolute;

    width:220px;
    height:220px;

    background:
    rgba(255,255,255,.20);

    border-radius:50%;

    bottom:-80px;
    left:-80px;
}
.employee-profile-img{

    width:120px;
    height:120px;

    object-fit:cover;

    border-radius:50%;

    border:4px solid rgba(255,255,255,.8);

    box-shadow:
    0 10px 25px rgba(0,0,0,.15);
}
.employee-hero-card h2{

    font-size:48px;

    font-weight:800;

    margin-bottom:20px;

    color:#0f172a;
}

.employee-hero-card p{

    font-size:22px;

    color:#475569;

    margin-bottom:10px;
}
@media(max-width:992px){

.employee-sidebar{
    width:100%;
    position:relative;
    height:auto;
}

.employee-main-content{
    margin-left:0;
}

.employee-page-content{
    padding:20px;
}

}
/* ===========================
   GLASS CARDS
=========================== */

.employee-glass-card,
.employee-stats-card,
.employee-chart-card{

    background:white;

    border:none;

    border-radius:28px;

    padding:28px;

    box-shadow:
    0 10px 30px rgba(15,23,42,.05);

    margin-bottom:25px;
}

.employee-card-body{
    padding:0;
}

/* ===========================
   NOTIFICATIONS
=========================== */

.employee-notification-item{

    padding:18px 0;

    border-bottom:
    1px solid #eef2f7;

    transition:.3s;
}

.employee-notification-item:hover{

    padding-left:10px;

    background:#f8fafc;
}

.employee-notification-item strong{

    color:#0f172a;

    font-size:18px;
}

.employee-notification-item small{

    color:#94a3b8;
}

/* ===========================
   STAT GRID
=========================== */

.employee-stat-grid{

    display:grid;

    grid-template-columns:
    repeat(4,1fr);

    gap:20px;

    margin-top:25px;
}

.employee-stat-box{

    background:#f8fafc;

    border-radius:20px;

    padding:25px;

    text-align:center;
}

.employee-stat-box h3{

    font-size:38px;

    font-weight:800;

    margin-bottom:10px;
}

.employee-stat-box p{

    color:#64748b;

    margin:0;
}

/* ===========================
   CHART
=========================== */

.employee-chart-card canvas{

    margin-top:15px;
}

/* ===========================
   TITLES
=========================== */

.employee-stats-card h4,
.employee-chart-card h4{

    font-size:32px;

    font-weight:700;

    color:#0f172a;

    margin-bottom:25px;
}
.employee-metric-card{

    background:white;

    border-radius:24px;

    padding:28px;

    border:none;

    box-shadow:
    0 8px 25px rgba(15,23,42,.05);

    transition:.3s;
}

.employee-metric-card:hover{

    transform:translateY(-6px);
}

.employee-metric-card h2{

    font-size:46px;

    font-weight:800;
}
.employee-detail-badge{

    display:inline-block;

    padding:10px 18px;

    margin-right:10px;
    margin-bottom:10px;

    border-radius:14px;

    background:
    rgba(255,255,255,.35);

    backdrop-filter:blur(12px);

    color:#1e3a8a;

    font-weight:600;
}
.employee-status-present{

    background:#10b981;

    color:white;

    padding:8px 16px;

    border-radius:12px;

    font-weight:700;
}
.employee-status-badge{

    display:inline-flex;

    align-items:center;

    gap:6px;

    padding:6px 12px;

    border-radius:999px;

    font-size:13px;

    font-weight:700;
}

.employee-status-present{

    background:#dcfce7;

    color:#15803d;
}

.employee-status-late{

    background:#ffedd5;

    color:#ea580c;
}

.employee-status-pending{

    background:#fef3c7;

    color:#92400e;
}

.employee-status-absent{

    background:#fee2e2;

    color:#dc2626;
}
.employee-status-absent{
    display:inline-flex;
    align-items:center;
    gap:6px;

    background:#fee2e2;
    color:#dc2626;

    padding:8px 14px;

    border-radius:999px;

    font-size:14px;
    font-weight:700;

    border:1px solid #fecaca;
}
.employee-hero-layout{

    display:flex;

    align-items:center;

    gap:40px;

    position:relative;

    z-index:2;
}
.employee-metric-card{

    background:white;

    border-radius:28px;

    padding:28px;

    border:none;

    box-shadow:
    0 10px 30px rgba(15,23,42,.05);

    transition:.35s ease;

    height:100%;
}

.employee-metric-card:hover{

    transform:translateY(-6px);

    box-shadow:
    0 20px 40px rgba(15,23,42,.08);
}

.employee-metric-card h6{

    font-size:15px;

    color:#64748b;

    font-weight:600;

    margin-bottom:12px;
}

.employee-metric-card h2{

    font-size:44px;

    font-weight:800;

    margin:0;
}
.col-lg-2-4{
    flex:0 0 20%;
    max-width:20%;
}

@media(max-width:992px){
    .col-lg-2-4{
        flex:0 0 50%;
        max-width:50%;
    }
}

@media(max-width:576px){
    .col-lg-2-4{
        flex:0 0 100%;
        max-width:100%;
    }
}
</style>
</head>

<body class="employee-dashboard-body">



<?php include('sidebar.php'); ?>

<div class="employee-main-content">

<?php include('navbar.php'); ?>

<div class="employee-page-content">

<div class="dashboard-main-card">

<div class="employee-card-body">

<div class="employee-hero-card">

<div class="employee-card-body">

<div class="employee-hero-layout">

<div class="col-md-2 text-center">

<?php
if(!empty($user['profile_photo']))
{
?>

<img
src="../uploads/<?php echo $user['profile_photo']; ?>"
class="employee-profile-img"
width="120"
height="120"
style="object-fit:cover;">

<?php
}
else
{
?>

<img
src="https://via.placeholder.com/120"
class="employee-profile-img">

<?php
}
?>

</div>

<div class="col-md-10">

<h2>
Welcome Back,
<?php echo $user['full_name']; ?>
</h2>

<div class="employee-detail-badge">
    Employee ID:
    <?php echo $user['employee_code']; ?>
</div>

<div class="employee-detail-badge">
Department:
<?php echo $user['department_name']; ?>
</div>

<div class="employee-detail-badge">
Designation:

<?php echo $user['designation']; ?>
</div>
<div class="employee-detail-badge">

Shift:

<?php echo $user['shift']; ?>

</div>
<p class="mb-0" style="font-size: 18px; margin-left:7px">

Today's Status:


<?php

if($todayStatus == "Present")
{
?>

<span class="employee-status-badge employee-status-present">
<i class="fas fa-circle-check"></i>
Present
</span>

<?php
}
elseif($todayStatus == "Late")
{
?>

<span class="employee-status-badge employee-status-late">
<i class="fas fa-clock"></i>
Late
</span>

<?php
}
elseif($todayStatus == "Not Checked-In Yet")
{
?>

<span class="employee-status-badge employee-status-pending">
<i class="fas fa-hourglass-half"></i>
Not Checked-In Yet
</span>

<?php
}
else
{
?>

<span class="employee-status-badge employee-status-absent">
<i class="fas fa-circle-xmark"></i>
Absent
</span>

<?php
}
?>

</p>

</div>

</div>

</div>

</div>


<div class="row g-4 mb-4" style="margin-top: 10px">

    <div class="col-lg-2-4 col-md-4 col-sm-6">
        <div class="employee-metric-card">
            <h6>Total Present Days</h6>
            <h2 class="text-primary">
                <?php echo $totalAttendance; ?>
            </h2>
        </div>
    </div>

    <div class="col-lg-2-4 col-md-4 col-sm-6">
        <div class="employee-metric-card">
            <h6>Present This Month</h6>
            <h2 class="text-success">
                <?php echo $presentThisMonth; ?>
            </h2>
        </div>
    </div>

    <div class="col-lg-2-4 col-md-4 col-sm-6">
        <div class="employee-metric-card">
            <h6>Absent This Month</h6>
            <h2 class="text-danger">
                <?php echo $absentThisMonth; ?>
            </h2>
        </div>
    </div>

    <div class="col-lg-2-4 col-md-4 col-sm-6">
        <div class="employee-metric-card">
            <h6>Late This Month</h6>
            <h2 style="color:#ea580c;">
                <?php echo $lateThisMonth; ?>
            </h2>
        </div>
    </div>
    <div class="col-lg-2-4 col-md-4 col-sm-6">
        <div class="employee-metric-card">

            <h6>Last Check-In</h6>

            <h2 style="color:#06b6d4;">
                <?php echo $lastCheckinTime; ?>
            </h2>

        </div>
    </div>
</div>


<div class="row g-4 mb-4">

    <div class="col-lg-2-4">
        <div class="employee-metric-card">
            <h6>Total Leaves Taken</h6>
            <h2 class="text-warning">
                <?php echo $totalLeavesTaken; ?>
            </h2>
        </div>
    </div>

    <div class="col-lg-2-4">
        <div class="employee-metric-card">
            <h6>Leaves Taken This Month</h6>
            <h2 style="color:#8b5cf6;">
                <?php echo $leaveTakenThisMonth; ?>
            </h2>
        </div>
    </div>

    <div class="col-lg-2-4">
        <div class="employee-metric-card">
            <h6>Approved Leaves</h6>
            <h2 class="text-success">
                <?php echo $approvedLeaves; ?>
            </h2>
        </div>
    </div>

    <div class="col-lg-2-4">
        <div class="employee-metric-card">
            <h6>Pending Leaves</h6>
            <h2 class="text-info">
                <?php echo $pendingLeaves; ?>
            </h2>
        </div>
    </div>

    <div class="col-lg-2-4">
        <div class="employee-metric-card">
            <h6>Rejected Leaves</h6>
            <h2 class="text-danger">
                <?php echo $rejectedLeaves; ?>
            </h2>
        </div>
    </div>

</div>
<div class="employee-stats-card mb-4">

<div class="employee-card-body">

<h4>Attendance Statistics</h4>

<div class="employee-stat-grid">

<div class="employee-stat-box">

<h3 class="text-primary">
<?php echo $attendancePercentage; ?>%
</h3>

<p>Attendance Percentage</p>

</div>

<div class="employee-stat-box">

<h3 class="text-success">
<?php echo $monthPresent; ?>
</h3>

<p>Present This Month</p>

</div>

<div class="employee-stat-box">

<h3 class="text-info">

<?php
if($lastAttendance)
{
    echo date(
        "d M Y",
        strtotime($lastAttendance['attendance_date'])
    );
}
?>

</h3>

<p>Last Attendance</p>

</div>

<div class="employee-stat-box">

<h3 class="text-warning">
<?php echo $monthPresent; ?>/<?php echo ($monthPresent + $absentThisMonth + $monthLeave); ?>
</h3>

<p>Monthly Record</p>

</div>

</div>

</div>

</div>
<div class="employee-glass-card mb-4">

<div class="employee-card-body">

<h4 style="font-weight:700; font-size:32px;">Recent Notifications</h4>

<?php

while($notification =
mysqli_fetch_assoc($recentNotifications))
{
?>

<div class="employee-notification-item">

<strong>
<?php echo $notification['title']; ?>
</strong>

<br>

<?php echo $notification['message']; ?>

<br>

<small class="text-muted">
<?php echo $notification['created_at']; ?>
</small>

</div>

<?php
}
?>

</div>

</div>
<div class="employee-glass-card mb-4">

<div class="employee-card-body">

<h4 style="font-weight:700; font-size:32px;">
Attendance Overview
</h4>

<div class="row align-items-center">

<div class="col-md-6 text-center">

<div
style="
width:350px;
height:350px;
margin:auto;
">

<canvas id="attendanceSummaryChart"></canvas>

</div>

</div>

<div class="col-md-6">

<div class="mb-4">

<h6>Present Days</h6>

<h2 class="text-success">
<?php echo $presentThisMonth; ?>
</h2>

</div>

<div class="mb-4">

<h6>Late Days</h6>

<h2 style="color:#ea580c;">
<?php echo $lateThisMonth; ?>
</h2>

</div>

<div class="mb-4">

<h6>Absent Days</h6>

<h2 class="text-danger">
<?php echo $absentThisMonth; ?>
</h2>

</div>

<div>

<h6>Leave Days</h6>

<h2 style="color:#8b5cf6;">
<?php echo $leaveThisMonth; ?>
</h2>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

const summaryCtx =
document.getElementById(
'attendanceSummaryChart'
);

new Chart(
summaryCtx,
{
type:'doughnut',

data:
{
labels:
[
'Present',
'Late',
'Absent',
'Leave'
],

datasets:
[
{
data:
[
<?php echo $presentThisMonth; ?>,
<?php echo $lateThisMonth; ?>,
<?php echo $absentThisMonth; ?>,
<?php echo $leaveThisMonth; ?>
],

backgroundColor:
[
'#22c55e',
'#f97316',
'#ef4444',
'#8b5cf6'
],

borderWidth:0
}
]
},

options:
{
responsive:true,

plugins:
{
legend:
{
position:'bottom'
}
}
}
}
);

</script>
</body>

</html>