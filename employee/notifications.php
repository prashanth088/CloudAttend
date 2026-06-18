<?php

session_start();

if(!isset($_SESSION['employee_id']))
{
    header("Location: login.php");
    exit();
}

include('../config/database.php');

$user_id = $_SESSION['employee_id'];

mysqli_query(
$conn,
"UPDATE notifications
SET is_read=1
WHERE user_id='$user_id'"
);

$notifications =
mysqli_query(
$conn,
"SELECT *
FROM notifications
WHERE user_id='$user_id'
ORDER BY notification_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Notifications</title>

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

.page-container{

    max-width:1400px;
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
    margin:0;
}

.page-subtitle{

    color:#64748b;
    font-size:17px;
    margin-top:8px;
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

    transition:.3s;
}

.back-btn:hover{

    background:#2563eb;
    color:white;
}

.notification-card{

    background:white;
    border-radius:24px;

    padding:25px;

    margin-bottom:20px;

    box-shadow:
    0 10px 30px rgba(15,23,42,.06);

    border-left:6px solid #2563eb;

    transition:.3s;
}

.notification-card:hover{

    transform:translateY(-3px);
}

.notification-card.success{

    border-left-color:#16a34a;
}

.notification-card.danger{

    border-left-color:#ef4444;
}

.notification-header{

    display:flex;
    gap:20px;
}

.notification-icon{

    width:55px;
    height:55px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:#eff6ff;

    color:#2563eb;

    font-size:22px;
}

.notification-card.success .notification-icon{

    background:#dcfce7;
    color:#16a34a;
}

.notification-card.danger .notification-icon{

    background:#fee2e2;
    color:#ef4444;
}

.notification-card h4{

    font-weight:700;
    color:#0f172a;
    margin-bottom:8px;
}

.notification-card p{

    color:#475569;
    margin-bottom:10px;
}

.notification-time{

    color:#94a3b8;
    font-size:14px;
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
            Notifications
        </h1>

        <p class="page-subtitle">
            Stay updated with attendance and leave request activities.
        </p>

    </div>

    <a href="dashboard.php" class="back-btn">

        <i class="fas fa-arrow-left"></i>

        Back

    </a>

</div>

<h2>My Notifications</h2>

<hr>

<?php while($row = mysqli_fetch_assoc($notifications)) { ?>

<div class="notification-card
<?php
if(stripos($row['title'],'approved') !== false)
{
    echo ' success';
}
elseif(stripos($row['title'],'rejected') !== false)
{
    echo ' danger';
}
?>">

<div class="notification-header">

    <div class="notification-icon">

        <?php
        if(stripos($row['title'],'approved') !== false)
        {
            echo '<i class="fas fa-check-circle"></i>';
        }
        else
        {
            echo '<i class="fas fa-times-circle"></i>';
        }
        ?>

    </div>

    <div>

        <h4>
            <?php echo $row['title']; ?>
        </h4>

        <p>
            <?php echo $row['message']; ?>
        </p>

        <span class="notification-time">
            <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
        </span>

    </div>

</div>

</div>

<?php } ?>



</div>
</div>
</body>

</html>