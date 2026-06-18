<?php

include('../includes/auth.php');
include('../config/database.php');
include('../config/mail.php');
$id = $_GET['id'];

$leave =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM leave_requests WHERE leave_id='$id'")
);

$user_id =
$leave['user_id'];
$user =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT email, full_name
FROM users
WHERE user_id='$user_id'"
)
);

$leave_type =
$leave['leave_type'];
$start_date =
$leave['start_date'];

$end_date =
$leave['end_date'];
mysqli_query(
$conn,
"UPDATE leave_requests
SET status='Approved'
WHERE leave_id='$id'"
);

$message =
"Your $leave_type leave request from $start_date to $end_date has been approved.";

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
    '$user_id',
    'Leave Approved',
    '$message'
)"
);
$subject = "Leave Approved";

$body =
"
Hello ".$user['full_name'].",<br><br>

Your ".$leave_type." leave request
from ".$start_date."
to ".$end_date."
has been approved.<br><br>

Regards,<br>
CloudAttend
";

sendEmail(
    $user['email'],
    $subject,
    $body
);

header("Location: leave-requests.php");
exit();

?>