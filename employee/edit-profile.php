<?php

session_start();

if(!isset($_SESSION['employee_id']))
{
    header("Location: login.php");
    exit();
}

include('../config/database.php');

$user_id = $_SESSION['employee_id'];

if(isset($_POST['update_profile']))
{
    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $phone = mysqli_real_escape_string(
        $conn,
        $_POST['phone']
    );

    $photoName = "";

    if(isset($_FILES['profile_photo']) &&
       $_FILES['profile_photo']['name'] != "")
    {
        $photoName =
        time() . "_" .
        $_FILES['profile_photo']['name'];

        move_uploaded_file(
            $_FILES['profile_photo']['tmp_name'],
            "../uploads/".$photoName
        );

        mysqli_query(
        $conn,
        "UPDATE users
        SET
        email='$email',
        phone='$phone',
        profile_photo='$photoName'
        WHERE user_id='$user_id'"
        );
    }
    else
    {
        mysqli_query(
        $conn,
        "UPDATE users
        SET
        email='$email',
        phone='$phone'
        WHERE user_id='$user_id'"
        );
    }

    header("Location: profile.php");
    exit();
}

$user =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT *
FROM users
WHERE user_id='$user_id'"
)
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Profile</title>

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
    color:#2563eb;
    text-decoration:none;
    padding:14px 24px;
    border-radius:18px;
    font-weight:700;
    display:flex;
    gap:10px;
    align-items:center;
    box-shadow:0 10px 25px rgba(15,23,42,.08);
}

.edit-profile-card{

    background:white;

    border-radius:32px;

    padding:40px;

    box-shadow:
    0 20px 40px rgba(15,23,42,.08);
}

.photo-section{

    text-align:center;

    margin-bottom:35px;
}

.profile-preview{

    width:180px;
    height:180px;

    border-radius:28px;

    object-fit:cover;

    border:5px solid #3e4043;
}

.preview-name{

    margin-top:18px;

    font-weight:800;

    color:#0f172a;
}

.preview-id{

    color:#64748b;
}

.form-group{

    margin-bottom:25px;
}

.form-group label{

    display:block;

    margin-bottom:10px;

    font-weight:700;

    color:#0f172a;
}

.modern-input{

    width:100%;

    padding:16px 20px;

    border:2px solid #dbe3ef;

    border-radius:18px;

    font-size:16px;

    transition:.3s;
}

.modern-input:focus{

    border-color:#2563eb;

    outline:none;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.15);
}

.upload-box{

    background:#f8fafc;

    border:2px dashed #cbd5e1;

    border-radius:20px;

    padding:20px;
}

.modern-file{

    width:100%;
}

.action-buttons{

    margin-top:35px;

    display:flex;

    gap:15px;
}

.save-btn{

    background:#2563eb;

    color:white;

    border:none;

    padding:15px 28px;

    border-radius:18px;

    font-weight:700;
}

.cancel-btn{

    background:#f1f5f9;

    color:#64748b;

    text-decoration:none;

    padding:15px 28px;

    border-radius:18px;

    font-weight:700;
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
            Edit Profile
        </h1>

        <p class="page-subtitle">
            Update your contact information and profile photo.
        </p>

    </div>

    <a href="profile.php" class="back-btn">

        <i class="fas fa-arrow-left"></i>

        Back

    </a>

</div>

<div class="edit-profile-card">

<h2>Edit Profile</h2>

<hr>
<div class="photo-section">

<?php if(!empty($user['profile_photo'])) { ?>

<img
src="../uploads/<?php echo $user['profile_photo']; ?>"
class="profile-preview">

<?php } else { ?>

<img
src="https://via.placeholder.com/180"
class="profile-preview">

<?php } ?>

<h3 class="preview-name">
    <?php echo $user['full_name']; ?>
</h3>

<p class="preview-id">
    <?php echo $user['employee_code']; ?>
</p>

</div>
<form
method="POST"
enctype="multipart/form-data">

<div class="form-group">

<label>
    Email Address
</label>

<input
type="email"
name="email"
class="modern-input"
value="<?php echo $user['email']; ?>"
required>

</div>

<div class="form-group">

<label>
    Phone Number
</label>

<input
type="text"
name="phone"
class="modern-input"
value="<?php echo $user['phone']; ?>">

</div>

<div class="form-group">

<label>
    Profile Photo
</label>

<div class="upload-box">

<input
type="file"
name="profile_photo"
class="modern-file">

</div>

</div>

<div class="action-buttons">

<button
type="submit"
name="update_profile"
class="save-btn">

<i class="fas fa-save"></i>

Save Changes

</button>

<a
href="profile.php"
class="cancel-btn">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>
</div>
<script>

document.querySelector(
'input[name="profile_photo"]'
).addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        document.querySelector(
        '.profile-preview'
        ).src = URL.createObjectURL(file);
    }
});

</script>
</body>

</html>