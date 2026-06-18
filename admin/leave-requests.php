<?php

include('../includes/auth.php');
include('../config/database.php');

$search = '';

if(isset($_GET['search']))
{
    $search =
    mysqli_real_escape_string(
    $conn,
    $_GET['search']
    );
}

$query =
"SELECT leave_requests.*,
users.full_name,
users.employee_code
FROM leave_requests
JOIN users
ON leave_requests.user_id = users.user_id";

if(!empty($search))
{
    $query .= "
    WHERE
    users.full_name LIKE '%$search%'
    OR users.employee_code LIKE '%$search%'";
}

$query .= "
ORDER BY leave_id DESC";

$leaveRequests =
mysqli_query(
$conn,
$query
);

?>

<?php include('../includes/header.php'); ?>

<div class="d-flex">

<?php include('../includes/sidebar.php'); ?>

<div class="flex-grow-1">

<?php include('../includes/navbar.php'); ?>

<div class="main-content">

<div class="d-flex justify-content-between align-items-start mb-4">

    <div>

        <h1 class="page-title">
            Leave Requests
        </h1>

        <p class="page-subtitle">
            Manage employee leave applications and approvals
        </p>

    </div>

    <a
    href="dashboard.php"
    class="cloud-back-btn">

        <i class="fas fa-arrow-left"></i>
        Back

    </a>

</div>
<form method="GET" class="search-form">

<div class="search-wrapper">

<input
type="text"
name="search"
class="search-input"
placeholder="Search employee name or code"
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

<button
type="submit"
class="leave-search-btn">

Search

</button>

</div>

</form>
<div class="leave-card">

<div class="card-header-custom">
    <h3>Leave Applications</h3>
</div>

<table class="table modern-table">

<thead>

<tr>

<th>Employee Code</th>
<th>Name</th>
<th>Leave Type</th>
<th>Start Date</th>
<th>End Date</th>
<th>Reason</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($leaveRequests)) { ?>

<tr>

<td><?php echo $row['employee_code']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['leave_type']; ?></td>

<td><?php echo $row['start_date']; ?></td>

<td><?php echo $row['end_date']; ?></td>

<td><?php echo $row['reason']; ?></td>

<td>

<?php if($row['status']=='Approved'){ ?>

<span class="status-badge approved">
Approved
</span>

<?php } elseif($row['status']=='Rejected'){ ?>

<span class="status-badge rejected">
Rejected
</span>

<?php } else { ?>

<span class="status-badge pending">
Pending
</span>

<?php } ?>

</td>

<td>

<?php if($row['status'] == 'Pending') { ?>

<a
href="approve-leave.php?id=<?php echo $row['leave_id']; ?>"
class="action-btn approve-btn">

Approve

</a>

<a
href="reject-leave.php?id=<?php echo $row['leave_id']; ?>"
class="action-btn reject-btn">

Reject

</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

<?php include('../includes/footer.php'); ?>