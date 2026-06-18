<?php

session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin')
{
    header("Location: ../login.php");
    exit();
}

include('../config/database.php');

$user_id = $_GET['id'];

$user = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT users.*,
departments.department_name
FROM users
LEFT JOIN departments
ON users.department_id=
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
$totalAttendance =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM attendance
WHERE user_id='$user_id'"
)
);

$totalLeaves =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM leave_requests
WHERE user_id='$user_id'"
)
);
$approvedLeaves = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
         FROM leave_requests
         WHERE user_id='$user_id'
         AND status='approved'"
    )
);

$pendingLeaves = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
         FROM leave_requests
         WHERE user_id='$user_id'
         AND status='pending'"
    )
);

$rejectedLeaves = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
         FROM leave_requests
         WHERE user_id='$user_id'
         AND status='rejected'"
    )
);
$attendanceHistory = mysqli_query(
    $conn,
    "SELECT *
     FROM attendance
     WHERE user_id='$user_id'
     ORDER BY attendance_date DESC
     LIMIT 10"
);
?>
<?php include('../includes/header.php'); ?>

<div class="d-flex">

<?php include('../includes/sidebar.php'); ?>

<div
class="flex-grow-1"
style="
margin-left:250px;
">

<?php include('../includes/navbar.php'); ?>

<div class="container-fluid page-content">

<div class="container mt-4">

<div class="dashboard-card">

<div class="p-4">

<div class="mb-4">

<h1 class="page-title">
Employee Details
</h1>

<p class="page-subtitle">
Employee profile, attendance and leave analytics
</p>

</div>

<div class="row">

<div class="col-md-3 text-center">
    <?php

if(!empty($user['profile_photo']))
{
?>

<img
src="../uploads/<?php echo $user['profile_photo']; ?>"
width="180"
height="180"
class="rounded-circle"

style="
width:180px;
height:180px;
object-fit:cover;
border:6px solid white;
box-shadow:0 10px 30px rgba(15,23,42,.12);
"
style="object-fit:cover;">

<?php
}
?>

</div>
<div class="col-md-9">

<table class="table modern-table">

<tr>
<th>Employee Code</th>
<td><?php echo $user['employee_code']; ?></td>
</tr>

<tr>
<th>Name</th>
<td><?php echo $user['full_name']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo $user['email']; ?></td>
</tr>

<tr>
<th>Phone</th>
<td><?php echo $user['phone']; ?></td>
</tr>

<tr>
<th>Department</th>
<td><?php echo $user['department_name']; ?></td>
</tr>

<tr>
<th>Designation</th>
<td><?php echo $user['designation']; ?></td>
</tr>
<tr>
<th>Shift</th>
<td><?php echo $user['shift']; ?></td>
</tr>

<tr>
<th>Total Attendance</th>
<td><?php echo $totalAttendance; ?></td>
</tr>

<tr>
<th>Total Leaves</th>
<td><?php echo $totalLeaves; ?></td>
</tr>

</table>

<a
href="employees.php"
class="btn back-btn">
Back
</a>

</div>

</div>

</div>

</div>

</div>
<div class="row g-4 mt-1">

<div class="col-md-3">
<div class="dashboard-card p-4 text-center">

<h6>Total Attendance</h6>

<h2 class="text-primary">
<?php echo $totalAttendance; ?>
</h2>

</div>
</div>

<div class="col-md-3">
<div class="dashboard-card p-4 text-center">

<h6>Total Leaves</h6>

<h2 class="text-danger">
<?php echo $totalLeaves; ?>
</h2>

</div>
</div>

<div class="col-md-3">
<div class="dashboard-card p-4 text-center">

<h6>Approved</h6>

<h2 class="text-success">
<?php echo $approvedLeaves; ?>
</h2>

</div>
</div>

<div class="col-md-3">
<div class="dashboard-card p-4 text-center">

<h6>Rejected</h6>

<h2 class="text-warning">
<?php echo $rejectedLeaves; ?>
</h2>

</div>
</div>

</div>
<!-- Leave Analytics Card Starts Here -->

<div class="container mt-4">

<div class="dashboard-card">

<div class="p-4">

    <h4 class="mb-4">
    Leave Analytics
    </h4>

<div class="row g-4">

<div class="col-md-4">

<div class="dashboard-card text-center p-4">

<h2 class="text-success">
<?php echo $approvedLeaves; ?>
</h2>

<p class="mb-0">
Approved Leaves
</p>

</div>

</div>

<div class="col-md-4">

<div class="dashboard-card text-center p-4">

<h2 class="text-warning">
<?php echo $pendingLeaves; ?>
</h2>

<p class="mb-0">
Pending Leaves
</p>

</div>

</div>

<div class="col-md-4">

<div class="dashboard-card text-center p-4">

<h2 class="text-danger">
<?php echo $rejectedLeaves; ?>
</h2>

<p class="mb-0">
Rejected Leaves
</p>

</div>

</div>

</div>

</div>

</div>

</div>
<div class="container mt-4" style="margin-bottom:20px">

<div class="dashboard-card">

<div class="p-4">

<h4>Attendance History</h4>

<div class="table-responsive">

<table class="table modern-table">

<thead>

<tr>
<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php
while($att = mysqli_fetch_assoc($attendanceHistory))
{
?>
<tr>

<td>
<?php echo $att['attendance_date']; ?>
</td>

<td>
<?php echo $att['check_in']; ?>
</td>

<td>
<?php echo $att['check_out']; ?>
</td>

<td>

<?php
if(strtolower($att['status']) == 'present')
{
?>
<span class="badge bg-success">
Present
</span>
<?php
}
else
{
?>
<span class="badge bg-danger">
Absent
</span>
<?php
}
?>

</td>

</tr>

<?php
}
?>

</tbody>

</table>
</div>
</div>

</div>

</div>
</div>
</div>
</div>

<?php include('../includes/footer.php'); ?>