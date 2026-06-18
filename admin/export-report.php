<?php

include('../includes/auth.php');
include('../config/database.php');

$user_id = $_GET['user_id'];
$from = $_GET['from_date'];
$to = $_GET['to_date'];

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="attendance_report.csv"');

$output = fopen('php://output', 'w');

fputcsv(
$output,
array(
'Date',
'Check In',
'Check Out',
'Status'
)
);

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

    if($record)
    {
        fputcsv(
        $output,
        array(
            $currentDate,
            $record['check_in'],
            $record['check_out'],
            'Present'
        )
        );
    }
    else
    {
        fputcsv(
        $output,
        array(
            $currentDate,
            '-',
            '-',
            'Absent'
        )
        );
    }

    $startDate = strtotime('+1 day', $startDate);
}

fclose($output);
exit();

?>