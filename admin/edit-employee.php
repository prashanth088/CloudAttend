<?php

include('../includes/auth.php');
include('../config/database.php');

$id = $_GET['id'];

if(isset($_POST['update_employee']))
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

$effective_from =
$_POST['shift_effective_from'];

if($currentShift != $shift)
{
    $insertShift =
    mysqli_query(
    $conn,
    "INSERT INTO employee_shift_history
    (
    user_id,
    shift_name,
    effective_from
    )
    VALUES
    (
    '$id',
    '$shift',
    '$effective_from'
    )"
    );

    if(!$insertShift)
    {
        die(mysqli_error($conn));
    }
}
    if(!empty($_FILES['profile_photo']['name']))
{
    $file_name =
    time() . '_' .
    $_FILES['profile_photo']['name'];

    move_uploaded_file(
        $_FILES['profile_photo']['tmp_name'],
        "../uploads/" . $file_name
    );

    mysqli_query(
    $conn,
    "UPDATE users SET
    full_name='$full_name',
    email='$email',
    phone='$phone',
    department_id='$department_id',
    designation='$designation',
    joining_date='$joining_date',
    profile_photo='$file_name'
    WHERE user_id='$id'"
    );
}
else
{
    mysqli_query(
    $conn,
    "UPDATE users SET
    full_name='$full_name',
    email='$email',
    phone='$phone',
    department_id='$department_id',
    designation='$designation',
    joining_date='$joining_date'
    WHERE user_id='$id'"
    );
}

    header("Location: employees.php");
    exit();
}

$employee =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM users
WHERE user_id='$id'"
)
);
$currentShift =
$employee['shift'];
$activeShiftQuery =
mysqli_query(
$conn,
"
SELECT shift_name
FROM employee_shift_history
WHERE user_id='$id'
AND effective_from <= CURDATE()
ORDER BY effective_from DESC
LIMIT 1
"
);

if(mysqli_num_rows($activeShiftQuery) > 0)
{
    $activeShift =
    mysqli_fetch_assoc($activeShiftQuery);

    $employee['shift'] =
    $activeShift['shift_name'];
}

$departments =
mysqli_query(
$conn,
"SELECT * FROM departments
ORDER BY department_name"
);

?>

<?php include('../includes/header.php'); ?>

<div class="d-flex" style="margin-left: 42px">

<?php include('../includes/sidebar.php'); ?>

<div
class="flex-grow-1"
style="
margin-left:230px;
">

<?php include('../includes/navbar.php'); ?>

<div
class="container-fluid"
style="
margin-top:130px;
padding-left:25px;
padding-right:25px;
">

<div class="mb-4">

<h1 class="page-title">
Edit Employee
</h1>

<p class="page-subtitle">
Update employee information and profile details
</p>

</div>

<?php
if(!empty($employee['profile_photo']))
{
?>

<img
src="../uploads/<?php echo $employee['profile_photo']; ?>"
class="rounded-circle mb-4"
style="
width:140px;
height:140px;
object-fit:cover;
border:5px solid white;
box-shadow:0 10px 25px rgba(15,23,42,.12);
">

<?php
}
else
{
$initials = strtoupper(substr($employee['full_name'],0,1));
?>

<div
class="default-avatar mb-4">

<?php echo $initials; ?>

</div>

<?php
}
?>
<div class="dashboard-card">

<div class="p-5">

<form
method="POST"
enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
Full Name
</label>

<input
type="text"
name="full_name"
class="form-control"
value="<?php echo $employee['full_name']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Email
</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo $employee['email']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Phone
</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo $employee['phone']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Department
</label>

<select
name="department_id"
class="form-control"
required>

<?php
while($dept = mysqli_fetch_assoc($departments))
{
?>

<option
value="<?php echo $dept['department_id']; ?>"

<?php
if(
$dept['department_id']
==
$employee['department_id']
)
{
echo "selected";
}
?>

>

<?php echo $dept['department_name']; ?>

</option>

<?php
}
?>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Designation
</label>

<input
type="text"
name="designation"
class="form-control"
value="<?php echo $employee['designation']; ?>"
required>
</div>
<div class="col-md-6 mb-3">

<label class="form-label">
Joining Date
</label>

<input
type="date"
name="joining_date"
class="form-control"
value="<?php echo $employee['joining_date']; ?>"
required>

</div>
<div class="col-md-6 mb-3">

<label class="form-label">
Shift
</label>

<select
name="shift"
class="form-control"
required>

<option
value="Morning"
<?php if($employee['shift']=='Morning') echo 'selected'; ?>>
Morning Shift
</option>

<option
value="General"
<?php if($employee['shift']=='General') echo 'selected'; ?>>
General Shift
</option>

<option
value="Evening"
<?php if($employee['shift']=='Evening') echo 'selected'; ?>>
Evening Shift
</option>
<option
value="Night"
<?php if($employee['shift']=='Night') echo 'selected'; ?>>
Night Shift
</option>
</select>

</div>
<div class="col-md-6 mb-3">
<label>
Shift Effective From
</label>

<input
type="date"
name="shift_effective_from"
class="form-control"
value="<?php echo date('Y-m-d'); ?>">
</div>
</div>

<hr class="my-4">


<div class="col-md-6 mb-3">

<label>Profile Photo</label>

<input
type="file"
name="profile_photo"
class="form-control"
accept="image/*">

</div>
<button
type="submit"
name="update_employee"
class="btn save-btn">

<i class="fas fa-save me-2"></i>
Update Employee

</button>

<a
href="employees.php"
class="btn cancel-btn">

<i class="fas fa-arrow-left me-2"></i>
Back

</a>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include('../includes/footer.php'); ?>