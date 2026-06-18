<?php

include('../includes/auth.php');
include('../config/database.php');

?>

<?php include('../includes/header.php'); ?>

<div class="d-flex">

    <?php include('../includes/sidebar.php'); ?>

    <div class="flex-grow-1">

    <?php include('../includes/navbar.php'); ?>

    <div class="main-content">

        <div class="container-fluid">

            <div class="dashboard-content">

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-start mb-4">

    <div>

        <h1 class="page-title">
            Reports
        </h1>

        <p class="page-subtitle">
            View attendance insights and export employee reports
        </p>

    </div>

    <a
    href="../admin/dashboard.php"
    class="cloud-back-btn">

        <i class="fas fa-arrow-left"></i>
        Back

    </a>

</div>

                <!-- Report Cards -->
                <div class="row g-4">

                    <!-- Daily Report -->
                    <div class="col-lg-4 col-md-6">
                        <div class="report-card">

                            <div class="report-icon">
                                <i class="fas fa-calendar-day"></i>
                            </div>

                            <h3>Today's Attendance</h3>

                            <p>
                                View employee attendance records for today.
                            </p>

                            <a href="../reports/daily-report.php"
                               class="report-btn">
                                Open Report
                            </a>

                        </div>
                    </div>

                    <!-- Monthly Report -->
                    <div class="col-lg-4 col-md-6">
                        <div class="report-card">

                            <div class="report-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>

                            <h3>Monthly Attendance</h3>

                            <p>
                                Analyze attendance trends and monthly summaries.
                            </p>

                            <a href="../reports/monthly-report.php"
                               class="report-btn">
                                Open Report
                            </a>

                        </div>
                    </div>

                    <!-- Export Report -->
                    <div class="col-lg-4 col-md-6">
                        <div class="report-card">

                            <div class="report-icon">
                                <i class="fas fa-file-export"></i>
                            </div>

                            <h3>Export Reports</h3>

                            <p>
                                Generate attendance reports and export CSV files.
                            </p>

                            <a href="../admin/reports.php"
                               class="report-btn">
                                Open Report
                            </a>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
    </div>

</div>

<?php include('../includes/footer.php'); ?>