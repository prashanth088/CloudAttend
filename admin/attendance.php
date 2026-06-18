<?php

include('../includes/auth.php');
include('../config/database.php');
$search = '';
$recordsPerPage = 10;

$page =
isset($_GET['page'])
?
(int)$_GET['page']
:
1;

if($page < 1)
{
    $page = 1;
}

$offset =
($page - 1)
*
$recordsPerPage;
if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );
}
$countQuery =
"SELECT COUNT(*) AS total
FROM attendance
JOIN users
ON attendance.user_id = users.user_id";

if(!empty($search))
{
    $countQuery .= "
    WHERE
    users.full_name LIKE '%$search%'
    OR users.employee_code LIKE '%$search%'";
}

$countResult =
mysqli_query(
$conn,
$countQuery
);

$totalRecords =
mysqli_fetch_assoc($countResult)['total'];

$totalPages =
ceil(
$totalRecords /
$recordsPerPage
);
$query =
"SELECT attendance.*,
users.full_name,
users.employee_code
FROM attendance
JOIN users
ON attendance.user_id = users.user_id";

if(!empty($search))
{
    $query .= "
    WHERE
    users.full_name LIKE '%$search%'
    OR users.employee_code LIKE '%$search%'";
}

$query .= "
ORDER BY attendance_date DESC
LIMIT $offset, $recordsPerPage";

$attendance = mysqli_query(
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
            Attendance
        </h1>

        <p class="page-subtitle">
            Monitor employee attendance records and activity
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
class="attendance-search-btn">

Search

</button>

</div>

</form>
<div class="attendance-card">

<div class="card-header-custom">
    <h3>Attendance Records</h3>
</div>

<table class="table modern-table">

<thead>

<tr>
<th>Employee Code</th>
<th>Name</th>
<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php

while($row = mysqli_fetch_assoc($attendance)) { ?>

<tr>

<td><?php echo $row['employee_code']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['attendance_date']; ?></td>

<td><?php echo $row['check_in']; ?></td>

<td><?php echo $row['check_out']; ?></td>

<td>

<?php if($row['status']=='Present'){ ?>

<span class="status-badge active">
    Present
</span>

<?php } else { ?>

<span class="status-badge inactive">
    Absent
</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>
<div class="pagination-wrapper">

<?php

$searchParam =
!empty($search)
?
"&search=".$search
:
"";

?>

<a
href="?page=<?php echo $page-1; ?><?php echo $searchParam; ?>"
class="pagination-btn
<?php echo ($page <= 1) ? 'disabled-btn' : ''; ?>">

← Previous

</a>

<span class="page-info">

Page <?php echo $page; ?>
of
<?php echo $totalPages; ?>

</span>

<a
href="?page=<?php echo $page+1; ?><?php echo $searchParam; ?>"
class="pagination-btn
<?php echo ($page >= $totalPages) ? 'disabled-btn' : ''; ?>">

Next →

</a>

</div>
</div>

</div>

</div>

</div>

</div>

<?php include('../includes/footer.php'); ?>