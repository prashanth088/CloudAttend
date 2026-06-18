<?php

include('../includes/auth.php');
include('../config/database.php');

$today = date('Y-m-d');

$attendance = mysqli_query(
    $conn,
    "SELECT attendance.*,
    users.full_name,
    users.employee_code
    FROM attendance
    JOIN users
    ON attendance.user_id = users.user_id
    WHERE attendance_date='$today'
    ORDER BY full_name"
);

?>

<?php include('../includes/header.php'); ?>

<div class="d-flex" style="margin-left:30px; margin-top:15px">

    <?php include('../includes/sidebar.php'); ?>

    <div class="daily-main-content">

    <?php include('../includes/navbar.php'); ?>

    <div class="daily-page-content">

                <!-- Header -->
                <div class="daily-page-header">
                    <h1 class="daily-page-title">
                        Daily Attendance Report
                    </h1>

                    <p class="daily-page-subtitle">
                        Attendance records for today
                    </p>
                </div>

                <!-- Stats Card -->
                <div class="daily-summary-card mb-4">

                    <div class="daily-summary-item">
                        <h3><?php echo mysqli_num_rows($attendance); ?></h3>
                        <span>Total Records</span>
                    </div>

                    <div class="daily-summary-item">
                        <h3><?php echo date('d M Y'); ?></h3>
                        <span>Report Date</span>
                    </div>

                </div>

                <!-- Attendance Table -->
                <div class="daily-card-header">

                    <div class="card-header-custom">
                        <h3>Today's Attendance</h3>
                    </div>

                    <div class="table-responsive">

                        <table class="table daily-table align-middle">

                            <thead>

                                <tr>
                                    <th>Employee Code</th>
                                    <th>Name</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status</th>
                                </tr>

                            </thead>

                            <tbody>

                            <?php mysqli_data_seek($attendance,0); ?>

                            <?php while($row = mysqli_fetch_assoc($attendance)) { ?>

                                <tr>

                                    <td>
                                        <?php echo $row['employee_code']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['full_name']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['check_in']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['check_out']; ?>
                                    </td>

                                    <td>

                                        <?php if($row['status']=="Present") { ?>

                                            <span class="daily-status-badge daily-danger">
                                                Present
                                            </span>

                                        <?php } else { ?>

                                            <span class="status-badge danger">
                                                <?php echo $row['status']; ?>
                                            </span>

                                        <?php } ?>

                                    </td>

                                </tr>

                            <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

                <div class="mt-4">

                    <a href="index.php" class="back-btn">

                        <i class="fas fa-arrow-left"></i>

                        Back to Reports

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include('../includes/footer.php'); ?>