<?php

include('../includes/auth.php');
include('../config/database.php');
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query(
    $conn,
    "DELETE FROM attendance
    WHERE user_id='$id'"
    );

    mysqli_query(
    $conn,
    "DELETE FROM leave_requests
    WHERE user_id='$id'"
    );

    mysqli_query(
    $conn,
    "DELETE FROM users
    WHERE user_id='$id'
    AND role='employee'"
    );

    header("Location: employees.php");
    exit();
}
if(isset($_GET['toggle']))
{
    $id = $_GET['toggle'];

    $employee =
    mysqli_fetch_assoc(
    mysqli_query(
    $conn,
    "SELECT status
    FROM users
    WHERE user_id='$id'"
    )
    );

    if($employee['status'] == 'active')
    {
        $status = 'inactive';
    }
    else
    {
        $status = 'active';
    }

    mysqli_query(
    $conn,
    "UPDATE users
    SET status='$status'
    WHERE user_id='$id'"
    );

    header("Location: employees.php");
    exit();
}
if(isset($_POST['add_employee']))
{
    $full_name =
    mysqli_real_escape_string(
    $conn,
    $_POST['full_name']
    );

    $email =
    mysqli_real_escape_string(
    $conn,
    $_POST['email']
    );

    $phone =
    mysqli_real_escape_string(
    $conn,
    $_POST['phone']
    );

    $department_id =
    $_POST['department_id'];

    $designation =
    mysqli_real_escape_string(
    $conn,
    $_POST['designation']
    );
    $joining_date =
$_POST['joining_date'];
$shift =
$_POST['shift'];
    $password =
    password_hash(
    $_POST['password'],
    PASSWORD_DEFAULT
    );

    $result = mysqli_query(
$conn,
"SELECT employee_code
 FROM users
 WHERE role='employee'
 ORDER BY user_id DESC
 LIMIT 1"
);

$row = mysqli_fetch_assoc($result);

if($row)
{
    $lastNumber =
    (int)substr($row['employee_code'], 3);

    $employee_code =
    "EMP" .
    str_pad(
    $lastNumber + 1,
    3,
    "0",
    STR_PAD_LEFT
    );
}
else
{
    $employee_code = "EMP001";
}

    $result = mysqli_query(
$conn,
"INSERT INTO users
(
employee_code,
full_name,
email,
password,
phone,
department_id,
designation,
joining_date,
shift,
role
)
VALUES
(
'$employee_code',
'$full_name',
'$email',
'$password',
'$phone',
'$department_id',
'$designation',
'$joining_date',
'$shift',
'employee'
)"
);

if(!$result)
{
    die("Insert Error: " . mysqli_error($conn));
}
else
{
    echo "<script>alert('Employee Added Successfully');</script>";
}
}
$departments =
mysqli_query(
$conn,
"SELECT * FROM departments ORDER BY department_name ASC"
);

?>

<?php include('../includes/header.php'); ?>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css">
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
<style>
    .ts-wrapper{
    width:100%;
}

.ts-control{
    min-height:56px !important;
    border:1.5px solid #dbe7f5 !important;
    border-radius:18px !important;
    background:#f8fbff !important;

    padding:14px 18px !important;

    box-shadow:none !important;
}

.ts-control.focus{
    border-color:#3b82f6 !important;
    box-shadow:
    0 0 0 4px rgba(59,130,246,.12) !important;
}

.ts-dropdown{
    margin-top:8px;
    border:none !important;
    border-radius:18px !important;

    overflow:hidden;

    box-shadow:
    0 15px 35px rgba(0,0,0,.12);
}

.ts-dropdown .option{
    padding:14px 18px;
    font-size:15px;
}

.ts-dropdown .active{
    background:#2563eb !important;
    color:#fff !important;
}
.cloud-back-btn{

    display:flex;
    align-items:center;
    gap:10px;

    border:none;

    padding:14px 22px;

    border-radius:16px;

    background:rgba(255,255,255,.85);

    backdrop-filter:blur(12px);

    color:#1e293b;

    font-weight:600;

    font-size:15px;

    transition:.3s ease;

    box-shadow:
    0 10px 30px rgba(0,0,0,.08);

}

.cloud-back-btn:hover{

    transform:translateY(-2px);

    background:#2563eb;

    color:#fff;

    box-shadow:
    0 15px 35px rgba(37,99,235,.25);

}

.cloud-back-btn i{

    font-size:14px;

}
</style>
<div class="d-flex">

    <?php include('../includes/sidebar.php'); ?>

    <div
class="flex-grow-1"
style="
margin-left:270px;
">

        <?php include('../includes/navbar.php'); ?>

            <div class="container-fluid page-content">

            <div class="d-flex justify-content-between align-items-start mb-4">

    <div>

        <h1 class="page-title">
            Employees
        </h1>

        <p class="page-subtitle">
            Manage employee records and account details
        </p>

    </div>

<a
href="dashboard.php"
class="cloud-back-btn">

    <i class="fas fa-arrow-left"></i>
    Back

</a>

</div>

            <div class="row">

                <!-- Add Employee Form -->

                <div class="col-lg-4 mb-4">

                    <div class="dashboard-card">

                        <div class="p-4">

                            <h4>Add Employee</h4>

                            <form method="POST">

                                <div class="mb-3">
                                    <label>Full Name</label>
                                    <input
                                    type="text"
                                    name="full_name"
                                    class="form-control modern-input"
                                    required>
                                </div>

                                <div class="mb-3">
                                    <label>Email</label>
                                    <input
                                    type="email"
                                    name="email"
                                    class="form-control modern-input"
                                    required>
                                </div>

                                <div class="mb-3">
                                    <label>Phone</label>
                                    <input
                                    type="text"
                                    name="phone"
                                    class="form-control modern-input">
                                </div>

                                <div class="mb-3">
                                    <label>Department</label>

                                    <select
id="department_select"
name="department_id"
required>

                                        <option value="">
                                        Select Department
                                        </option>

                                        <?php
                                        while($dept = mysqli_fetch_assoc($departments))
                                        {
                                        ?>

                                        <option value="<?php echo $dept['department_id']; ?>">

                                        <?php
                                        echo $dept['department_name'];
                                        ?>

                                        </option>

                                        <?php
                                        }
                                        ?>

                                    </select>

                                </div>

                                <div class="mb-3">
                                    <label>Designation</label>
                                    <input
                                    type="text"
                                    name="designation"
                                    class="form-control modern-input"
                                    required>
                                </div>

                                <div class="mb-3">
    <label>Joining Date</label>

    <input
type="text"
id="joining_date"
name="joining_date"
class="form-control modern-input"
placeholder="Select Joining Date"
required>
</div>
<div class="mb-3">

<label>Shift</label>

<select
id="shift_select"
name="shift"
required>

<option value="General">
General Shift
</option>

<option value="Morning">
Morning Shift
</option>

<option value="Evening">
Evening Shift
</option>
<option value="Night">
Night Shift
</option>
</select>

</div>

                                <div class="mb-3">
                                    <label>Password</label>
                                    <input
                                    type="password"
                                    name="password"
                                    class="form-control modern-input"
                                    required>
                                </div>

                                <button
                                name="add_employee"
                                type="submit"
                                class="btn modern-btn">

                                Add Employee

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                <!-- Employee List -->

                <div class="col-lg-8" style="margin-bottom:20px;">

                    <div class="dashboard-card">

                        <div class="p-4">

                            <h4>Employee List</h4>
<form method="GET" class="mb-3">

<div class="input-group">

<input
type="text"
name="search"
class="form-control modern-input"
placeholder="Search by name, code or email"
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

<button
type="submit"
class="btn search-btn">

Search

</button>

</div>

</form>
<div class="table-responsive">
                            <table class="table modern-table">

<thead>
<tr>
    <th>Code</th>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php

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
"SELECT users.*, departments.department_name
FROM users
LEFT JOIN departments
ON users.department_id=departments.department_id
WHERE role='employee'";

if(!empty($search))
{
    $query .=
    " AND
    (
    full_name LIKE '%$search%'
    OR employee_code LIKE '%$search%'
    OR email LIKE '%$search%'
    )";
}

$query .= " ORDER BY user_id DESC";

$employees =
mysqli_query(
$conn,
$query
);

while($emp = mysqli_fetch_assoc($employees))
{
?>

<tr>

<td>
<?php echo $emp['employee_code']; ?>
</td>

<td>
<?php echo $emp['full_name']; ?>
</td>

<td>
<?php echo $emp['email']; ?>
</td>

<td>
<?php echo $emp['department_name']; ?>
</td>

<td>

<?php
if($emp['status'] == 'active')
{
?>

<span class="status-active">
Active
</span>

<?php
}
else
{
?>

<span class="status-inactive">
Inactive
</span>

<?php
}
?>

</td>

<td>
<a href="employee-details.php?id=<?php echo $emp['user_id']; ?>"
class="btn action-btn view-btn">
View
</a>
<a
href="edit-employee.php?id=<?php echo $emp['user_id']; ?>"
class="btn action-btn edit-btn">

Edit

</a>

<a
href="employees.php?toggle=<?php echo $emp['user_id']; ?>"
class="btn action-btn status-btn">

Status

</a>

<a
href="#"
class="btn action-btn delete-btn"

data-bs-toggle="modal"
data-bs-target="#deleteModal"

data-id="<?php echo $emp['user_id']; ?>"

onclick="setDeleteId(this)">

Delete

</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>
</div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
</div>
<div
class="modal fade"
id="deleteModal"
tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div
class="modal-content border-0 shadow-lg"
style="
border-radius:20px;
">

<div class="modal-body p-4 text-center">

<div
style="
width:70px;
height:70px;
margin:auto;
background:#fef2f2;
color:#ef4444;
border-radius:50%;

display:flex;
align-items:center;
justify-content:center;

font-size:28px;
">

<i class="fas fa-trash"></i>

</div>

<h4 class="mt-4 fw-bold">
Delete Employee
</h4>

<p class="text-muted">
Are you sure you want to delete this employee?
<br>
This action cannot be undone.
</p>

<div class="d-flex gap-2 justify-content-center mt-4">

<button
type="button"
class="btn action-btn status-btn"
data-bs-dismiss="modal">

Cancel

</button>

<a
id="confirmDeleteBtn"
href="#"
class="btn modern-btn">

Delete Employee

</a>

</div>

</div>

</div>

</div>

</div>
<script>

function setDeleteId(button)
{
    let id = button.getAttribute('data-id');

    document.getElementById('confirmDeleteBtn').href =
    'employees.php?delete=' + id;
}

</script>
<script>
flatpickr("#joining_date", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "d F Y"
});
</script>
<script>

new TomSelect("#department_select",{
    create:false,
    sortField:{
        field:"text",
        direction:"asc"
    }
});

new TomSelect("#shift_select",{
    create:false
});

</script>
<?php include('../includes/footer.php'); ?>