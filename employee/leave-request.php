<?php

session_start();

if(!isset($_SESSION['employee_id']))
{
    header("Location: login.php");
    exit();
}

include('../config/database.php');
include('../config/mail.php');
if(isset($_POST['submit_leave']))
{
    $user_id = $_SESSION['employee_id'];

    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    if(strtotime($end_date) < strtotime($start_date))
{
    header(
        "Location: leave-request.php?date_error=1"
    );
    exit();
}
    $reason = mysqli_real_escape_string(
        $conn,
        $_POST['reason']
    );

    $reason = mysqli_real_escape_string(
        $conn,
        $_POST['reason']
    );

    $result = mysqli_query(
    $conn,
    "INSERT INTO leave_requests
    (
        user_id,
        leave_type,
        start_date,
        end_date,
        reason,
        status
    )
    VALUES
    (
        '$user_id',
        '$leave_type',
        '$start_date',
        '$end_date',
        '$reason',
        'Pending'
    )"
    );
    $user =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT full_name
FROM users
WHERE user_id='$user_id'"
)
);

$employee_name =
$user['full_name'];
$admin =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT email
FROM users
WHERE role='admin'
LIMIT 1"
)
);

if($admin)
{
    $subject = "New Leave Request";

    $body =
    "
    Employee: $employee_name <br>
    Leave Type: $leave_type <br>
    Start Date: $start_date <br>
    End Date: $end_date <br>
    Reason: $reason
    ";

    sendEmail(
        $admin['email'],
        $subject,
        $body
    );
}
mysqli_query(
$conn,
"INSERT INTO notifications
(
    user_id,
    title,
    message
)
VALUES
(
    1,
    'New Leave Request',
    '$employee_name submitted a $leave_type request.'
)"
);
    if(!$result)
    {
        die(mysqli_error($conn));
    }

    header("Location: leave-request.php?success=1");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Leave Request</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
    body{

    background:#f1f5f9;

    font-family:'Segoe UI',sans-serif;
}

.page-title{

    font-size:56px;

    font-weight:800;

    color:#0f172a;

    margin-bottom:8px;
}

.page-subtitle{

    color:#64748b;

    font-size:18px;

    margin-bottom:35px;
}

.leave-page-card{

    background:white;

    border-radius:30px;

    padding:40px;

    box-shadow:
    0 10px 40px rgba(15,23,42,.08);
}

.leave-form{

    margin-top:20px;
}

.leave-form label{

    font-size:15px;

    font-weight:700;

    color:#334155;

    margin-bottom:10px;
}

.modern-input{

    width:100%;

    height:60px;

    border:1px solid #e2e8f0;

    border-radius:18px;

    padding:0 20px;

    font-size:16px;

    margin-bottom:25px;

    transition:.3s;
}

.modern-input:focus{

    outline:none;

    border-color:#2563eb;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.12);
}

.modern-textarea{

    width:100%;

    height:160px;

    border:1px solid #e2e8f0;

    border-radius:18px;

    padding:18px;

    resize:none;

    margin-bottom:25px;
}

.modern-textarea:focus{

    outline:none;

    border-color:#2563eb;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.12);
}

.submit-btn{

    border:none;

    background:#2563eb;

    color:white;

    height:58px;

    padding:0 35px;

    border-radius:18px;

    font-weight:700;

    transition:.3s;
}

.submit-btn:hover{

    background:#1d4ed8;

    transform:translateY(-2px);
}

.back-btn{

    display:inline-flex;

    align-items:center;

    justify-content:center;

    height:58px;

    padding:0 30px;

    border-radius:18px;

    background:#e2e8f0;

    color:#334155;

    text-decoration:none;

    font-weight:700;

    margin-left:12px;
}

.success-alert{

    background:#dcfce7;

    color:#166534;

    border-radius:18px;

    padding:18px 22px;

    font-weight:600;

    margin-bottom:25px;
}
.flatpickr-calendar{

    border:none !important;

    border-radius:24px !important;

    box-shadow:
    0 20px 40px rgba(15,23,42,.12) !important;

    overflow:hidden;
}

.flatpickr-day.selected{

    background:#2563eb !important;

    border-color:#2563eb !important;
}

.flatpickr-day.today{

    border-color:#2563eb !important;
}

.flatpickr-months{

    background:#ffffff;
}

.flatpickr-current-month{

    font-weight:700;
}
.choices__inner{

    min-height:60px !important;

    border-radius:18px !important;

    border:1px solid #e2e8f0 !important;

    padding:12px 18px !important;

    background:#fff !important;
}

.choices.is-focused .choices__inner{

    border-color:#2563eb !important;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.12);
}

.choices__list--dropdown{
    border:none !important;
    border-radius:18px !important;
    box-shadow:
    0 15px 35px rgba(15,23,42,.12);
}
.error-alert{

    background:#fef2f2;

    color:#dc2626;

    border-radius:18px;

    padding:18px 22px;

    font-weight:600;

    margin-bottom:25px;
}
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
    <body class="bg-light">
            <?php include('sidebar.php'); ?>
            <div class="employee-content">
                <?php include('navbar.php'); ?>
                <div class="leave-page-card">
                    <div class="page-header">
                        <h1 class="page-title">Leave Request</h1>
                        <p class="page-subtitle">Submit leave applications and track approval status.</p>
                    </div>
                    <?php if(isset($_GET['date_error'])) { ?>

<div class="error-alert">

    <i class="fas fa-triangle-exclamation"></i>

    End Date cannot be earlier than Start Date.

</div>

<?php } ?>
                    <?php if(isset($_GET['success'])) { ?>
                    <div class="success-alert">
                        <i class="fas fa-check-circle"></i>
                        Leave Request Submitted Successfully
                    </div>
                    <?php } ?>
                    <form method="POST" class="leave-form">
                        <div class="mb-3">
                            <div class="mb-3">
                                <label>Leave Type</label>
                                <select id="leaveType" name="leave_type" class="modern-input" required>
                                    <option value="">Select Leave Type</option>
                                    <option value="Sick">Sick Leave</option>
                                    <option value="Casual">Casual Leave</option>
                                    <option value="Emergency">Emergency Leave</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Start Date</label>
                                <input type="text" name="start_date" id="start_date" class="modern-input" placeholder="Select Start Date" required>
                            </div>
                            <div class="mb-3">
                                <label>End Date</label>
                                <input type="text" name="end_date" id="end_date" class="modern-input" placeholder="Select End Date" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Reason</label>
                            <textarea name="reason" class="modern-textarea" placeholder="Describe the reason for leave..." required></textarea>
                        </div>
                        <button type="submit" name="submit_leave" class="submit-btn">Submit Request</button>
                        <a href="dashboard.php" class="back-btn">Back</a>
                    </form>
                </div>
            </div>
            <script>

const startPicker =
flatpickr("#start_date", {

    minDate: "today",

    dateFormat: "Y-m-d",

    disableMobile: true,

    onChange: function(selectedDates,dateStr)
    {
        endPicker.set(
            'minDate',
            dateStr
        );
    }

});

const endPicker =
flatpickr("#end_date", {

    dateFormat: "Y-m-d",

    disableMobile: true

});

</script>
            <script>
                new Choices('#leaveType',{
                    searchEnabled:false,
                    itemSelectText:''
                });
            </script>
    </body>
</html>