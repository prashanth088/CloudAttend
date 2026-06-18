<?php
include('sidebar.php');
?>
<?php
session_start();

if(!isset($_SESSION['employee_id']))
{
    header("Location: login.php");
    exit();
}

include('../config/database.php');

$user_id = $_SESSION['employee_id'];
$userQuery =
mysqli_query(
    $conn,
    "SELECT joining_date
     FROM users
     WHERE user_id='$user_id'"
);

$user =
mysqli_fetch_assoc(
    $userQuery
);

$joiningDate =
$user['joining_date'];
$query = mysqli_query(
$conn,
"SELECT *
FROM attendance
WHERE user_id='$user_id'
ORDER BY attendance_date DESC"
);

if(!$query)
{
    die(mysqli_error($conn));
}

$attendanceData = [];

while($row = mysqli_fetch_assoc($query))
{
    $attendanceData[
        $row['attendance_date']
    ] = $row['status'];
}
$leaveData = [];

$leaveQuery = mysqli_query(
    $conn,
    "SELECT start_date,end_date
     FROM leave_requests
     WHERE user_id='$user_id'
     AND status='Approved'"
);

while($leave = mysqli_fetch_assoc($leaveQuery))
{
    $start = strtotime($leave['start_date']);
    $end   = strtotime($leave['end_date']);

    for(
        $datePointer = $start;
        $datePointer <= $end;
        $datePointer += 86400
    )
    {
        $leaveData[
            date('Y-m-d',$datePointer)
        ] = true;
    }
}
$currentMonth = $_GET['month'] ?? '';

$currentYear = $_GET['year'] ?? '';

$showCalendar =
(
    !empty($currentMonth)
    &&
    !empty($currentYear)
);
$presentDays = 0;

if($showCalendar)
{
    $presentQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM attendance
     WHERE user_id='$user_id'
     AND status IN ('Present','Late')
     AND MONTH(attendance_date)='$currentMonth'
     AND YEAR(attendance_date)='$currentYear'"
);

    $presentRow = mysqli_fetch_assoc($presentQuery);

    $presentDays = $presentRow['total'];
}
$absentDays = 0;
$leaveDays = 0;
$lateDays = 0;
if($showCalendar)
{
    $lateQuery = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM attendance
         WHERE user_id='$user_id'
         AND status='Late'
         AND MONTH(attendance_date)='$currentMonth'
         AND YEAR(attendance_date)='$currentYear'"
    );

    $lateRow =
    mysqli_fetch_assoc($lateQuery);

    $lateDays =
    $lateRow['total'];
}
if($showCalendar)
{
    $totalDays = cal_days_in_month(
        CAL_GREGORIAN,
        $currentMonth,
        $currentYear
    );

    $today = date('Y-m-d');

    for($day=1;$day<=$totalDays;$day++)
    {
        $date = date(
            'Y-m-d',
            strtotime("$currentYear-$currentMonth-$day")
        );

        $dayOfWeek =
        date(
            'N',
            strtotime($date)
        );

        if(
            $date < $joiningDate ||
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
            $leaveDays++;
            continue;
        }

        if($dayOfWeek != 6 && $dayOfWeek != 7)
        {
            $absentDays++;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>

<title>Attendance Calendar</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>
body{
    background:#f8fafc;
}

.employee-calendar-card{

    background:white;

    border-radius:32px;

    padding:35px;

    box-shadow:
    0 10px 30px rgba(15,23,42,.05);
}

.employee-calendar-day{

    height:140px;

    border-radius:22px;

    background:white;

    padding:18px;

    transition:.3s;

    box-shadow:
    0 6px 18px rgba(15,23,42,.04);
}

.employee-calendar-day:hover{

    transform:translateY(-4px);
}

.employee-day-number{

    font-size:22px;

    font-weight:700;

    color:#0f172a;
}

.employee-day-status{

    margin-top:18px;

    font-size:15px;

    font-weight:700;
}

.present-day{

    background:#ecfdf5;

    border:2px solid #22c55e;
    border:2px solid #22c55e;
}

.present-day .employee-day-status{

    color:#15803d;
}

.absent-day{

   background:#fef2f2;

    border:2px solid #ef4444;
}
.weekend-day{

    background:#eff6ff;

    border:2px solid #93c5fd;
}
.leave-day{

    background:#faf5ff;

    border:2px solid #a855f7;
}
.late-day{

    background:#fff7ed;

    border:2px solid #f97316;
}

.late-day .employee-day-status{

    color:#ea580c;
}

.leave-day .employee-day-status{

    color:#7e22ce;
}

.weekend-day .employee-day-status{

    color:#2563eb;
}
.absent-day .employee-day-status{

    color:#dc2626;
}

.today-day{

    box-shadow:
    0 0 0 4px rgba(37,99,235,.15);

    border:2px solid #2563eb;
}
.employee-stat-card{

    background:white;

    border-radius:24px;

    padding:25px;

    box-shadow:
    0 8px 25px rgba(15,23,42,.05);
}
.employee-body{
    background:#f8fafc;
    margin:0;
}

.employee-main-content{
    margin-left:280px;
    padding:28px;
    min-height:100vh;
}
.employee-filter-card{

    background:white;

    border-radius:32px;

    padding:32px;

    margin-bottom:25px;
    box-shadow:
    0 10px 30px rgba(15,23,42,.06);
    box-shadow:
    0 8px 20px rgba(15,23,42,.05);
}
.employee-filter-select{

    height:60px;

    border:none;

    border-radius:18px;

    background:#f8fafc;

    padding:0 20px;

    font-size:16px;

    font-weight:600;

    color:#334155;

    box-shadow:
    0 4px 15px rgba(15,23,42,.05);

    transition:.3s;
}
.employee-page-title{

    font-size:56px;

    font-weight:800;

    color:#0f172a;

    letter-spacing:-1px;

    margin-bottom:8px;
}

.employee-page-subtitle{

    font-size:20px;

    color:#64748b;

    margin-bottom:35px;
}
.employee-filter-select:focus{

    outline:none;

    background:white;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.15);
}
.employee-filter-btn{

    width:100%;

    height:60px;

    border-radius:18px;

    font-size:17px;

    font-weight:700;

    background:linear-gradient(
        135deg,
        #2563eb,
        #3b82f6
    );

    box-shadow:
    0 10px 25px rgba(37,99,235,.25);
}
.employee-calendar-actions{

    margin-top:30px;
}

.employee-back-btn{

    display:inline-flex;

    align-items:center;

    gap:10px;

    padding:14px 24px;

    border-radius:14px;

    text-decoration:none;

    background:white;

    color:#0f172a;

    font-weight:600;

    box-shadow:
    0 8px 20px rgba(15,23,42,.05);
}

.employee-back-btn:hover{

    color:#2563eb;
}
.employee-page{
    width:100%;
}
.employee-header{

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    margin-bottom:30px;
}

.employee-back-top-btn{

    display:flex;

    align-items:center;

    gap:10px;

    padding:14px 24px;

    background:white;

    color:#2563eb;

    text-decoration:none;

    border-radius:18px;

    font-weight:700;

    box-shadow:
    0 10px 25px rgba(15,23,42,.08);

    transition:.3s;
}

.employee-back-top-btn:hover{

    transform:translateY(-2px);

    color:#1d4ed8;

    text-decoration:none;
}
.employee-empty-state{

    background:white;

    border-radius:30px;

    padding:80px;

    text-align:center;

    box-shadow:
    0 10px 30px rgba(15,23,42,.05);
}

.employee-empty-state i{

    font-size:70px;

    color:#2563eb;

    margin-bottom:20px;
}

.employee-empty-state h3{

    font-weight:800;

    color:#0f172a;

    margin-bottom:10px;
}

.employee-empty-state p{

    color:#64748b;

    font-size:18px;
}
.ts-wrapper{
    width:100%;
}

.ts-control{

    min-height:60px !important;

    border:none !important;

    border-radius:20px !important;

    background:#ffffff !important;

    padding:14px 20px !important;

    font-size:16px !important;

    font-weight:600 !important;

    color:#334155 !important;

    box-shadow:
    0 8px 20px rgba(15,23,42,.06) !important;
}

.ts-control.focus{

    box-shadow:
    0 0 0 4px rgba(37,99,235,.15) !important;
}

.ts-dropdown{

    border:none !important;

    border-radius:20px !important;

    overflow:hidden !important;

    margin-top:10px !important;

    box-shadow:
    0 20px 40px rgba(15,23,42,.15) !important;
}

.ts-dropdown .option{

    padding:15px 20px !important;

    font-size:15px !important;

    font-weight:600 !important;

    color:#334155 !important;
}

.ts-dropdown .active{

    background:#2563eb !important;

    color:white !important;
}

.ts-dropdown .option:hover{

    background:#eff6ff !important;

    color:#2563eb !important;
}
.employee-day-header{

    display:flex;

    justify-content:space-between;

    align-items:center;
}

.employee-day-name{

    font-size:13px;

    font-weight:700;

    color:#64748b;

    background:#f1f5f9;

    padding:4px 10px;

    border-radius:999px;
}
.employee-stat-card{

    background:white;

    border-radius:24px;

    padding:25px;

    text-align:center;

    box-shadow:
    0 8px 25px rgba(15,23,42,.05);

    transition:.3s;
}

.employee-stat-card:hover{

    transform:translateY(-4px);
}
</style>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css">
</head>


<body class="employee-body">

<?php include('sidebar.php'); ?>

<div class="employee-main-content">

<?php include('navbar.php'); ?>

<div class="employee-page">

<div class="employee-header">

    <div>

        <h1 class="employee-page-title">
            <i class="fas fa-calendar-check text-primary me-3"></i>
            Attendance Calendar
        </h1>

        <p class="employee-page-subtitle">
            Track your daily attendance history and monthly records
        </p>

    </div>

    <a href="dashboard.php" class="employee-back-top-btn">

        <i class="fas fa-arrow-left"></i>

        Back

    </a>

</div>
<div class="employee-filter-card">

<form method="GET">

<div class="row">

<div class="col-md-4">

<select
name="month"
class="form-control employee-filter-select"
required>

<option value="">
Select Month
</option>

<?php
for($m=1;$m<=12;$m++)
{
?>

<option
value="<?php echo sprintf('%02d',$m); ?>"
<?php if($currentMonth==$m) echo 'selected'; ?>>

<?php echo date('F',mktime(0,0,0,$m,1)); ?>

</option>

<?php
}
?>

</select>

</div>

<div class="col-md-4">

<select
name="year"
class="form-control employee-filter-select"
required>

<option value="">
Select Year
</option>

<?php
for($y=date('Y');$y>=2024;$y--)
{
?>

<option
value="<?php echo $y; ?>"
<?php if($currentYear==$y) echo 'selected'; ?>>

<?php echo $y; ?>

</option>

<?php
}
?>

</select>

</div>

<div class="col-md-4">

<button
type="submit"
class="btn employee-filter-btn">

View Calendar

</button>

</div>

</div>

</form>

</div>
<?php if($showCalendar){ ?>

<div class="row mb-4">

<div class="col-md-3">

<div class="employee-stat-card">

<h6>Present Days</h6>

<h2 class="text-success">
<?php echo $presentDays; ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="employee-stat-card">

<h6>Absent Days</h6>

<h2 class="text-danger">
<?php echo $absentDays; ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="employee-stat-card">

<h6>Leave Days</h6>

<h2 style="color:#7e22ce;">
<?php echo $leaveDays; ?>
</h2>

</div>

</div>
<div class="col-md-3">

<div class="employee-stat-card">

<h6>Late Days</h6>

<h2 style="color:#ea580c;">
<?php echo $lateDays; ?>
</h2>

</div>

</div>

</div>

<?php } ?>
<?php if($showCalendar){ ?>

<?php

$totalDays = cal_days_in_month(
    CAL_GREGORIAN,
    $currentMonth,
    $currentYear
);

?>

<div class="row">

<?php

for($day=1;$day<=$totalDays;$day++)
{

$date = date(
'Y-m-d',
strtotime("$currentYear-$currentMonth-$day")
);
$shortDay =
date(
'D',
strtotime($date)
);

$class = '';
$status = '';

$today = date('Y-m-d');
$dayOfWeek =
date(
    'N',
    strtotime($date)
);
if(isset($attendanceData[$date]))
{
    if($attendanceData[$date] == 'Late')
    {
        $class = 'late-day';
        $status = 'Late';
    }
    else
    {
        $class = 'present-day';
        $status = 'Present';
    }
}
elseif(
    isset($leaveData[$date])
    &&
    $date < $today
)
{
    $class = 'leave-day';
    $status = 'Leave';
}
elseif(
    $date >= $joiningDate &&
    $date < $today
)
{
    if($dayOfWeek == 6 || $dayOfWeek == 7)
    {
        $class = 'weekend-day';
        $status = 'Weekend';
    }
    else
    {
        $class = 'absent-day';
        $status = 'Absent';
    }
}

if($date == $today)
{
    $class .= ' today-day';
}

echo "
<div class='col-lg-2 col-md-3 col-sm-4 col-6 mb-4'>
<div class='employee-calendar-day $class'>

<div class='employee-day-header'>

<div class='employee-day-number'>
$day
</div>

<div class='employee-day-name'>
$shortDay
</div>

</div>

<div class='employee-day-status'>
$status
</div>
";

if(isset($attendanceData[$date]))
{
    echo ucfirst($attendanceData[$date]);
}

echo "
</div>
</div>
";

}

?>

</div>

<?php } else { ?>

<div class="employee-empty-state">

    <i class="fas fa-calendar-alt"></i>

    <h3>Select Month & Year</h3>

    <p>
        Choose a month and year above to view your attendance calendar.
    </p>

</div>

<?php } ?>

</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

<script>

new TomSelect("select[name='month']",{
    create:false,
    sortField:false
});

new TomSelect("select[name='year']",{
    create:false,
    sortField:false
});

</script>
</body>
</html>