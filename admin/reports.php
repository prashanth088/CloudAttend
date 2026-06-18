<?php

include('../includes/auth.php');
include('../config/database.php');

$employees = mysqli_query(
$conn,
"SELECT user_id, full_name
FROM users
WHERE role='employee'
ORDER BY full_name ASC"
);

?>

<?php include('../includes/header.php'); ?>

<div class="reports-main-content" style="margin-left:20px">

    <?php include('../includes/sidebar.php'); ?>

    <div class="reports-content-wrapper">

        <?php include('../includes/navbar.php'); ?>

        <div class="reports-page-content">

<div class="reports-page-header">

    <div class="d-flex justify-content-between align-items-start">

        <div>

            <h1 class="reports-page-title">
                Attendance Reports
            </h1>

            <p class="reports-page-subtitle">
                Generate employee attendance reports and export records
            </p>

        </div>

        <a
href="javascript:void(0);"
onclick="goBackPage()"
class="cloud-back-btn">

    <i class="fas fa-arrow-left"></i>
    Back

</a>

    </div>

</div>

<div class="reports-filter-card">

<form method="GET">

<div class="reports-filter-row">

<div class="reports-field reports-btn-field">

<label>Employee</label>

<select
id="employeeSelect"
name="user_id"
class="reports-select"
required>


<option value="">
Select Employee
</option>

<?php
while($emp = mysqli_fetch_assoc($employees))
{
?>

<option value="<?php echo $emp['user_id']; ?>">

<?php echo $emp['full_name']; ?>

</option>

<?php
}
?>

</select>

</div>

<div class="reports-field reports-btn-field">

<label>From Date</label>

<input
type="text"
id="fromDate"
name="from_date"
class="reports-input"
placeholder="Select Start Date"
required>

</div>

<div class="reports-field reports-btn-field">

<label>To Date</label>

<input
type="text"
id="toDate"
name="to_date"
class="reports-input"
placeholder="Select End Date"
required>

</div>

<div class="col-md-2">

<label>&nbsp;</label>

<button
type="submit"
name="generate"
class="reports-generate-btn">

Generate

</button>

</div>

</div>

</form>

</div>
<?php

if(isset($_GET['generate']))
{

$user_id = $_GET['user_id'];
$from = $_GET['from_date'];
$to = $_GET['to_date'];
$presentDays = 0;
$absentDays = 0;

?>

<div class="reports-results-card">

<h2 class="reports-results-title">
Attendance Report
</h2>

<table class="reports-table">

<tr>

<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Status</th>

</tr>

<?php

$startDate = strtotime($from);
$endDate = strtotime($to);

while($startDate <= $endDate)
{
    $currentDate = date('Y-m-d', $startDate);

    $record = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT *
             FROM attendance
             WHERE user_id='$user_id'
             AND attendance_date='$currentDate'"
        )
    );
?>

<tr>

<td>
<?php echo $currentDate; ?>
</td>

<td>
<?php echo $record ? $record['check_in'] : '-'; ?>
</td>

<td>
<?php echo $record ? $record['check_out'] : '-'; ?>
</td>

<td>

<?php
if($record)
{
    $presentDays++;
?>
<span class="badge bg-success">
Present
</span>
<?php
}
else
{
    $absentDays++;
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

$startDate = strtotime('+1 day', $startDate);

}

$totalDays = $presentDays + $absentDays;

$attendancePercentage = 0;

if($totalDays > 0)
{
    $attendancePercentage =
    round(
        ($presentDays / $totalDays) * 100,
        2
    );
}
?>

</table>
<div class="reports-summary-grid">

    <div class="reports-present-card">
        <div class="reports-stat-label">
            Present Days
        </div>

        <div class="reports-stat-value">
            <?php echo $presentDays; ?>
        </div>
    </div>

    <div class="reports-absent-card">
        <div class="reports-stat-label">
            Absent Days
        </div>

        <div class="reports-stat-value">
            <?php echo $absentDays; ?>
        </div>
    </div>

    <div class="reports-percent-card">
        <div class="reports-stat-label">
            Attendance %
        </div>

        <div class="reports-stat-value">
            <?php echo $attendancePercentage; ?>%
        </div>
    </div>

</div>
<a
href="export-report.php?user_id=<?php echo $user_id; ?>&from_date=<?php echo $from; ?>&to_date=<?php echo $to; ?>"
class="reports-export-btn">

Export CSV

</a>
</div>

</div>

<?php
}
?>
        </div>

    </div>

</div>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>

flatpickr("#fromDate", {

    dateFormat: "Y-m-d",

    altInput: true,

    altFormat: "d M Y"

});

flatpickr("#toDate", {

    dateFormat: "Y-m-d",

    altInput: true,

    altFormat: "d M Y"

});

</script>
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
<script>

new TomSelect("#employeeSelect",{

    create:false,

    maxOptions:50,

    placeholder:"Select Employee"

});

</script>
<script>

function goBackPage()
{
    if(document.referrer !== '')
    {
        window.history.back();
    }
    else
    {
        window.location.href = 'index.php';
    }
}

</script>
<?php include('../includes/footer.php'); ?>