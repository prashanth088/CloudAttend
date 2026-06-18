<?php

include('../includes/auth.php');
include('../config/database.php');
if(isset($_GET['delete']))
{
    $id = (int)$_GET['delete'];

    mysqli_query(
    $conn,
    "DELETE FROM departments WHERE department_id = $id"
    );

    header("Location: departments.php");
    exit();
}

if(isset($_POST['add_department']))
{
    $department_name =
    mysqli_real_escape_string(
    $conn,
    $_POST['department_name']
    );

    $query =
    "INSERT INTO departments
    (department_name)
    VALUES
    ('$department_name')";

    mysqli_query($conn,$query);
}

$departments =
mysqli_query(
$conn,
"SELECT * FROM departments ORDER BY department_id DESC"
);

?>

<?php include('../includes/header.php'); ?>

<div class="d-flex" style="margin-left:40px">

    <?php include('../includes/sidebar.php'); ?>

    <div class="flex-grow-1" style="margin-left:230px;">

        <?php include('../includes/navbar.php'); ?>

        <div class="container-fluid page-content">

            <div class="d-flex justify-content-between align-items-start mb-4">

    <div>

        <h1 class="page-title">
            Departments
        </h1>

        <p class="page-subtitle">
            Manage company departments and teams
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

                <!-- Add Department Form -->

                <div class="col-md-4">

                    <div class="dashboard-card">

                        <div class="p-4">

                            <h4>Add Department</h4>

                            <form method="POST">

                                <div class="mb-3">

                                    <label class="form-label">
                                        Department Name
                                    </label>

                                    <input
                                    type="text"
                                    name="department_name"
                                    class="form-control modern-input"
                                    required>

                                </div>

                                <button
                                type="submit"
                                name="add_department"
                                class="btn modern-btn">

                                Add Department

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                <!-- Department List -->

                <div class="col-md-8">

                    <div class="dashboard-card">

                        <div class="p-4">

                            <h4>Department List</h4>

                            <table class="table modern-table">

                                <thead>

                                    <tr>
                                        <th>ID</th>
                                        <th>Department Name</th>
                                        <th>Actions</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php
                                    while($row = mysqli_fetch_assoc($departments))
                                    {
                                    ?>

                                    <tr>

                                        <td><?php echo $row['department_id']; ?></td>
                                        <td><?php echo $row['department_name']; ?></td>
                                        <td>

                                            <a
href="#"

class="btn action-btn delete-btn"

data-bs-toggle="modal"
data-bs-target="#deleteDepartmentModal"

data-id="<?php echo $row['department_id']; ?>"

onclick="setDepartmentDeleteId(this)">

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
<div
class="modal fade"
id="deleteDepartmentModal"
tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div
class="modal-content border-0 shadow-lg"
style="border-radius:20px;">

<div class="modal-body text-center p-4">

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

<h4 class="fw-bold mt-4">
Delete Department
</h4>

<p class="text-muted">
Are you sure you want to delete this department?
</p>

<div class="d-flex gap-2 justify-content-center mt-4">

<button
type="button"
class="btn action-btn status-btn"
data-bs-dismiss="modal">

Cancel

</button>

<a
id="confirmDepartmentDeleteBtn"
href="#"
class="btn modern-btn">

Delete Department

</a>

</div>

</div>

</div>

</div>

</div>

<script>

function setDepartmentDeleteId(button)
{
    let id = button.getAttribute('data-id');

    document.getElementById(
    'confirmDepartmentDeleteBtn'
    ).href =
    'departments.php?delete=' + id;
}

</script>
<?php include('../includes/footer.php'); ?>