<?php

session_start();

if(!isset($_SESSION['employee_id']))
{
    header("Location: login.php");
    exit();
}

include('../config/database.php');

$user_id = $_SESSION['employee_id'];

$user = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT users.*,
departments.department_name
FROM users
LEFT JOIN departments
ON users.department_id = departments.department_id
WHERE users.user_id='$user_id'"
)
);

?>

<!DOCTYPE html>
<html>

<head>

<title>My Profile</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>

body{

    background:#eef3f9;
    font-family:'Segoe UI',sans-serif;
}

.main-content{

    margin-left:280px;
    padding:30px;
}

.page-header{

    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.page-title{

    font-size:52px;
    font-weight:800;
    color:#0f172a;
}

.page-subtitle{

    color:#64748b;
    font-size:17px;
}

.back-btn{

    background:white;
    padding:14px 24px;
    border-radius:18px;

    text-decoration:none;

    color:#2563eb;

    font-weight:700;

    display:flex;
    align-items:center;
    gap:10px;

    box-shadow:
    0 10px 25px rgba(15,23,42,.08);
}

.profile-card{

    background:white;

    border-radius:32px;

    padding:40px;

    display:flex;

    gap:40px;

    box-shadow:
    0 20px 40px rgba(15,23,42,.08);
}

.profile-left{

    width:320px;

    text-align:center;
}

.profile-image{

    width:220px;
    height:220px;

    object-fit:cover;

    border-radius:30px;

    border:5px solid #3e4043;
}

.employee-name{

    margin-top:20px;

    font-weight:800;

    color:#0f172a;
}

.employee-code{

    color:#64748b;
}

.department-badge{

    background:#dbeafe;

    color:#2563eb;

    padding:10px 20px;

    border-radius:30px;

    font-weight:700;
}

.profile-right{

    flex:1;
}

.info-grid{

    display:grid;

    grid-template-columns:
    repeat(2,1fr);

    gap:20px;
}

.info-card{

    background:#f8fafc;

    padding:25px;

    border-radius:20px;
}

.info-card span{

    color:#64748b;

    display:block;

    margin-bottom:8px;
}

.info-card strong{

    color:#0f172a;

    font-size:18px;
}

.profile-actions{

    margin-top:30px;

    display:flex;

    gap:15px;
}

.action-btn{

    padding:15px 25px;

    border-radius:18px;

    text-decoration:none;

    font-weight:700;

    display:flex;

    align-items:center;

    gap:10px;
}

.primary-btn{

    background:#2563eb;

    color:white;
}

.warning-btn{

    background:#f59e0b;

    color:white;
}

</style>
</head>

<body>

<?php include('sidebar.php'); ?>

<div class="main-content">

<?php include('navbar.php'); ?>

<div class="page-container">

<div class="page-header">

    <div>

        <h1 class="page-title">
            My Profile
        </h1>

        <p class="page-subtitle">
            Manage your personal information and account settings.
        </p>

    </div>

    <a href="dashboard.php" class="back-btn">

        <i class="fas fa-arrow-left"></i>

        Back

    </a>

</div>

<h2 style="margin-bottom: 20px">Employee Profile</h2>


<div class="profile-card">

    <div class="profile-left">

        <?php
        if(!empty($user['profile_photo']))
        {
        ?>

        <img
        src="../uploads/<?php echo $user['profile_photo']; ?>"
        class="profile-image">

        <?php
        }
        else
        {
        ?>

        <img
        src="https://via.placeholder.com/250"
        class="profile-image">

        <?php
        }
        ?>

        <h2 class="employee-name">
            <?php echo $user['full_name']; ?>
        </h2>

        <p class="employee-code">
            <?php echo $user['employee_code']; ?>
        </p>

        <span class="department-badge">
            <?php echo $user['department_name']; ?>
        </span>

    </div>

    <div class="profile-right">

        <div class="info-grid">

            <div class="info-card">

                <span>Email</span>

                <strong>
                    <?php echo $user['email']; ?>
                </strong>

            </div>

            <div class="info-card">

                <span>Phone</span>

                <strong>
                    <?php echo $user['phone']; ?>
                </strong>

            </div>

            <div class="info-card">

                <span>Department</span>

                <strong>
                    <?php echo $user['department_name']; ?>
                </strong>

            </div>

            <div class="info-card">

                <span>Designation</span>

                <strong>
                    <?php echo $user['designation']; ?>
                </strong>

            </div>

        </div>

        <div class="profile-actions">

            <a
            href="edit-profile.php"
            class="action-btn primary-btn">

                <i class="fas fa-user-edit"></i>

                Edit Profile

            </a>

            <a
            href="change-password.php"
            class="action-btn warning-btn">

                <i class="fas fa-key"></i>

                Change Password

            </a>

        </div>

    </div>

</div>

</div>

</div>

</div>

</div>
</div>
</body>

</html>