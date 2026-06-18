<?php

session_start();

if(!isset($_SESSION['employee_id']))
{
    header("Location: login.php");
    exit();
}

include('../config/database.php');

$user_id = $_SESSION['employee_id'];

$leaves =
mysqli_query(
$conn,
"SELECT *
FROM leave_requests
WHERE user_id='$user_id'
ORDER BY leave_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>My Leave Requests</title>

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

.leave-history-card{

    background:white;

    border-radius:30px;

    padding:40px;

    box-shadow:
    0 10px 40px rgba(15,23,42,.08);
}

.page-title{

    font-size:52px;

    font-weight:800;

    color:#0f172a;

    margin-bottom:8px;
}

.page-subtitle{

    color:#64748b;

    margin-bottom:30px;

    font-size:18px;
}

.stats-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));

    gap:20px;

    margin-bottom:35px;
}

.stat-card{

    background:#f8fafc;

    border-radius:24px;

    padding:28px;

    box-shadow:
    0 10px 20px rgba(15,23,42,.04);
}

.stat-card h6{

    color:#64748b;

    margin-bottom:10px;
}

.stat-card h2{

    font-size:42px;

    font-weight:800;

    color:#2563eb;
}

.approved-card h2{
    color:#16a34a;
}

.pending-card h2{
    color:#f59e0b;
}

.rejected-card h2{
    color:#ef4444;
}

.modern-table{

    width:100%;

    border-collapse:separate;

    border-spacing:0 14px;
}

.modern-table thead th{

    background:#f8fafc;

    padding:18px;

    font-weight:700;

    color:#0f172a;
}

.modern-table tbody tr{

    background:white;

    box-shadow:
    0 5px 20px rgba(15,23,42,.05);

    transition:.3s;
}

.modern-table tbody tr:hover{

    transform:translateY(-2px);
}

.modern-table td{

    padding:18px;

    vertical-align:middle;
}

.status-approved{

    background:#dcfce7;

    color:#15803d;

    padding:8px 16px;

    border-radius:999px;

    font-weight:700;
}

.status-rejected{

    background:#fee2e2;

    color:#dc2626;

    padding:8px 16px;

    border-radius:999px;

    font-weight:700;
}

.status-pending{

    background:#fef3c7;

    color:#b45309;

    padding:8px 16px;

    border-radius:999px;

    font-weight:700;
}
.page-header{

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    margin-bottom:30px;

    gap:20px;
}

.back-btn{

    background:white;

    color:#2563eb;

    text-decoration:none;

    padding:14px 24px;

    border-radius:18px;

    font-weight:700;

    display:flex;

    align-items:center;

    gap:10px;

    box-shadow:
    0 10px 25px rgba(15,23,42,.08);

    transition:.3s;
}

.back-btn:hover{

    transform:translateY(-2px);

    background:#2563eb;

    color:white;
}
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
</head>

<body class="bg-light">
<?php include('sidebar.php'); ?>

<div class="employee-content">

<?php include('navbar.php'); ?>
<div class="leave-history-card">

<div class="page-header">

    <div>

        <h1 class="page-title">
            My Leave Requests
        </h1>

        <p class="page-subtitle">
            View all submitted leave applications and their approval status.
        </p>

    </div>

    <a href="dashboard.php" class="back-btn">

        <i class="fas fa-arrow-left"></i>

        Back

    </a>

</div>
<?php

$total_leaves = mysqli_num_rows($leaves);

mysqli_data_seek($leaves,0);

$approved = 0;
$rejected = 0;
$pending = 0;

while($x = mysqli_fetch_assoc($leaves))
{
    if($x['status']=='Approved')
        $approved++;

    elseif($x['status']=='Rejected')
        $rejected++;

    else
        $pending++;
}

mysqli_data_seek($leaves,0);

?>

<div class="stats-grid">

    <div class="stat-card">

        <h6>Total Requests</h6>

        <h2>
            <?php echo $total_leaves; ?>
        </h2>

    </div>

    <div class="stat-card approved-card">

        <h6>Approved</h6>

        <h2>
            <?php echo $approved; ?>
        </h2>

    </div>

    <div class="stat-card pending-card">

        <h6>Pending</h6>

        <h2>
            <?php echo $pending; ?>
        </h2>

    </div>

    <div class="stat-card rejected-card">

        <h6>Rejected</h6>

        <h2>
            <?php echo $rejected; ?>
        </h2>

    </div>

</div>
<table class="modern-table">

<thead>

<tr>

<th>Leave Type</th>
<th>Start Date</th>
<th>End Date</th>
<th>Reason</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($leaves)) { ?>

<tr>

<td><?php echo $row['leave_type']; ?></td>

<td><?php echo $row['start_date']; ?></td>

<td><?php echo $row['end_date']; ?></td>

<td><?php echo $row['reason']; ?></td>

<td>

<?php

$status = $row['status'];

$class = 'status-pending';

if($status == 'Approved')
{
    $class = 'status-approved';
}
elseif($status == 'Rejected')
{
    $class = 'status-rejected';
}

?>

<span class="<?php echo $class; ?>">
    <?php echo $status; ?>
</span>

</td>

</tr>

<?php } ?>

</tbody>

</table>


</div>
</div>
</body>

</html>