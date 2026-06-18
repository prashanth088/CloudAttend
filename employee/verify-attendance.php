<?php

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

include('../config/database.php');
mysqli_query(
$conn,
"UPDATE qr_tokens
SET status='Expired'
WHERE valid_until <= NOW()
AND status='Active'"
);

$token = $_POST['token'];

$query =
mysqli_query(
$conn,
"SELECT *
FROM qr_tokens
WHERE token='$token'
AND status='Active'
AND valid_until > NOW()"
);

if(mysqli_num_rows($query) == 0)
{
    die("<div class='alert alert-danger'>
    QR Expired or Invalid
    </div>");
}

$user_id = $_SESSION['employee_id'];
$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');

$historyShift =
mysqli_query(
$conn,
"SELECT shift_name
FROM employee_shift_history
WHERE user_id='$user_id'
AND effective_from <= '$today'
ORDER BY effective_from DESC,
         created_at DESC,
         id DESC
LIMIT 1"
);

if(mysqli_num_rows($historyShift) > 0)
{
    $shiftRow =
    mysqli_fetch_assoc($historyShift);

    $shift =
    $shiftRow['shift_name'];
}
else
{
    $employee =
    mysqli_fetch_assoc(
    mysqli_query(
    $conn,
    "SELECT shift
    FROM users
    WHERE user_id='$user_id'"
    )
    );

    $shift =
    $employee['shift'];
}
switch($shift)
{
    case 'Morning':

        $shiftStart = '06:00:00';
        break;

    case 'General':

        $shiftStart = '09:30:00';
        break;

    case 'Evening':

        $shiftStart = '14:00:00';
        break;

    case 'Night':

        $shiftStart = '22:00:00';
        break;

    default:

        $shiftStart = '09:30:00';
}
if($shift == 'Night')
{
    if($currentTime < '12:00:00')
    {
        $attendanceDate =
        date(
            'Y-m-d',
            strtotime('-1 day')
        );
    }
    else
    {
        $attendanceDate =
        $currentDate;
    }
}
else
{
    $attendanceDate =
    $currentDate;
}
$lateLimit =
date(
'H:i:s',
strtotime(
$shiftStart . ' +15 minutes'
)
);

$currentTime =
date('H:i:s');
$status = 'Present';

if(
strtotime($currentTime)
>
strtotime($lateLimit)
)
{
    $status = 'Late';
}



$check =
mysqli_query(
$conn,
"SELECT *
FROM attendance
WHERE user_id='$user_id'
AND attendance_date='$attendanceDate'"
);

if(mysqli_num_rows($check) > 0)
{
    $attendanceRow =
    mysqli_fetch_assoc($check);

    if($attendanceRow['check_out'] == NULL)
    {
        $attendanceId =
        $attendanceRow['attendance_id'];

        mysqli_query(
        $conn,
        "UPDATE attendance
        SET check_out = NOW(),
        working_minutes =
        TIMESTAMPDIFF(
            MINUTE,
            check_in,
            NOW()
        )
        WHERE attendance_id='$attendanceId'"
        );

        die(
        "<div class='alert alert-success'>
        Check-Out Marked Successfully
        </div>"
        );
    }

    die(
    "<div class='alert alert-warning'>
    Attendance Already Completed Today
    </div>"
    );
}

mysqli_query(
$conn,
"INSERT INTO attendance
(
user_id,
attendance_date,
check_in,
status
)
VALUES
(
'$user_id',
'$attendanceDate',
NOW(),
'$status'
)"
);

echo
"<div class='alert alert-success'>
Attendance Marked Successfully
<br>
Status : $status
</div>";

?>