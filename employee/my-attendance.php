<?php

session_start();

if(!isset($_SESSION['employee_id']))
{
    header("Location: login.php");
    exit();
}

include('../config/database.php');

$user_id = $_SESSION['employee_id'];

$attendance =
mysqli_query(
$conn,
"SELECT *
FROM attendance
WHERE user_id='$user_id'
ORDER BY attendance_date DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>My Attendance</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-body">

<h2>My Attendance</h2>

<hr>

<table class="table table-bordered">

<thead>

<tr>
<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Working Minutes</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($attendance)) { ?>

<tr>

<td><?php echo $row['attendance_date']; ?></td>

<td><?php echo $row['check_in']; ?></td>

<td><?php echo $row['check_out']; ?></td>

<td><?php echo $row['working_minutes']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<br>

<a
href="dashboard.php"
class="btn btn-primary">

Back

</a>

</div>

</div>

</div>

</body>

</html>