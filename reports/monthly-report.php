<?php

include('../includes/auth.php');
include('../config/database.php');

$month =
isset($_GET['month'])
? $_GET['month']
: '';

if($month != '')
{
    $attendance =
    mysqli_query(
    $conn,
    "SELECT attendance.*,
    users.full_name,
    users.employee_code
    FROM attendance
    JOIN users
    ON attendance.user_id = users.user_id
    WHERE DATE_FORMAT(attendance_date,'%Y-%m')='$month'
    ORDER BY attendance_date DESC"
    );
}
else
{
    $attendance = false;
}

?>

<?php include('../includes/header.php'); ?>

<div class="monthly-main-content" style="margin-left:20px; margin-top:10px;">

    <?php include('../includes/sidebar.php'); ?>

    <div class="monthly-content-wrapper">

        <?php include('../includes/navbar.php'); ?>

        <div class="monthly-page-content">

<div class="monthly-page-header">

    <h1 class="monthly-page-title">
        Monthly Attendance
    </h1>

    <p class="monthly-page-subtitle">
        View attendance records for any selected month
    </p>

</div>

<form method="GET" class="monthly-filter-card">

    <div class="monthly-filter-label">
        Select Month
    </div>

    <input
    type="text"
    id="monthPicker"
    name="month"
    value="<?php echo $month ?: date('Y-m'); ?>"
    class="monthly-month-input">

</form>

<?php if($month != '') { ?>

<div class="monthly-table-card">

<h2 class="monthly-table-title">
    Attendance Records
</h2>

<table class="monthly-table">

<tr>

<th>Employee Code</th>
<th>Name</th>
<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Status</th>

</tr>

<?php while($row = mysqli_fetch_assoc($attendance)) { ?>

<tr>

<td><?php echo $row['employee_code']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['attendance_date']; ?></td>

<td><?php echo $row['check_in']; ?></td>

<td><?php echo $row['check_out']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>
</div>
<?php } else { ?>

<div class="monthly-empty-card">

    <i class="fas fa-calendar-alt"></i>

    <h3>Select a Month</h3>

    <p>
        Choose a month above to view attendance records.
    </p>

</div>

<?php } ?>
<a
href="index.php"
class="monthly-back-btn">

    <i class="fas fa-arrow-left"></i>
    Back to Reports

</a>

        </div> <!-- monthly-page-content -->

    </div> <!-- monthly-content-wrapper -->

</div> <!-- monthly-main-content -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
<script>

flatpickr("#monthPicker", {

    plugins: [
        new monthSelectPlugin({
            shorthand: true,
            dateFormat: "Y-m",
            altFormat: "F Y"
        })
    ],

    defaultDate: "<?php echo $month; ?>",

    onChange: function() {
        this.input.form.submit();
    }

});

</script>
<?php include('../includes/footer.php'); ?>