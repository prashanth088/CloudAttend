<nav class="employee-navbar">
    <style>
    .employee-navbar{

    height:95px;

    background:#ffffff;

    border-radius:30px;

    padding:0 40px;

    display:flex;

    align-items:center;

    justify-content:space-between;

    box-shadow:
    0 10px 30px rgba(15,23,42,.08);

    margin-bottom:30px;

    position:sticky;

    top:20px;

    z-index:999;
}
.employee-navbar-logo{

    display:flex;
    align-items:center;

    gap:16px;

    color:#2563eb;

    font-size:22px;
    font-weight:800;
}

.employee-navbar-logo i{

    font-size:46px;
}
.employee-navbar-user{

    display:flex;
    align-items:center;

    gap:12px;

    padding:18px 30px;

    min-width:280px;

    justify-content:center;

    border:1px solid #e2e8f0;

    border-radius:22px;

    background:#f8fafc;

    color:#334155;

    font-weight:700;

    font-size:17px;
}

.employee-navbar-user .fa-user{

    color:#475569;

    font-size:24px;
}

.employee-navbar-user .fa-chevron-down{

    color:#475569;

    font-size:18px;

    margin-left:10px;
}
.employee-content{

    margin-left:280px;

    padding:28px;

    min-height:100vh;
}
.employee-user-dropdown{

    position:relative;
}

.employee-navbar-user{

    cursor:pointer;

    border:none;

    outline:none;

    transition:.3s;
}

.employee-navbar-user:hover{

    transform:translateY(-2px);
}

.employee-dropdown-menu{

    position:absolute;

    top:80px;

    right:0;

    width:250px;

    background:white;

    border-radius:20px;

    padding:12px;

    box-shadow:
    0 20px 40px rgba(15,23,42,.12);

    opacity:0;

    visibility:hidden;

    transform:translateY(10px);

    transition:.25s;

    z-index:9999;
}

.employee-dropdown-menu.show{

    opacity:1;

    visibility:visible;

    transform:translateY(0);
}

.employee-dropdown-menu a{

    display:flex;

    align-items:center;

    gap:12px;

    padding:14px 16px;

    border-radius:14px;

    text-decoration:none;

    color:#334155;

    font-weight:600;

    transition:.3s;
}

.employee-dropdown-menu a:hover{

    background:#eff6ff;

    color:#2563eb;
}

.employee-dropdown-divider{

    height:1px;

    background:#e2e8f0;

    margin:10px 0;
}

.logout-item{

    color:#ef4444 !important;
}

.logout-item:hover{

    background:#fef2f2 !important;

    color:#dc2626 !important;
}
    </style>
    <div class="employee-navbar-logo">

        <i class="fas fa-cloud"></i>

        <span>CloudAttend</span>

    </div>

    <div class="employee-user-dropdown">

    <button
        class="employee-navbar-user"
        id="employeeDropdownBtn">

        <i class="fas fa-user"></i>

        <span>
            <?php echo $_SESSION['employee_name']; ?>
        </span>

        <i class="fas fa-chevron-down dropdown-arrow"></i>

    </button>

    <div
        class="employee-dropdown-menu"
        id="employeeDropdownMenu">

        <a href="profile.php">

            <i class="fas fa-user-circle"></i>

            My Profile

        </a>

        <a href="change-password.php">

            <i class="fas fa-lock"></i>

            Change Password

        </a>

        <div class="employee-dropdown-divider"></div>

        <a
            href="logout.php"
            class="logout-item">

            <i class="fas fa-right-from-bracket"></i>

            Logout

        </a>

    </div>

</div>
<script>

const dropdownBtn =
document.getElementById(
'employeeDropdownBtn'
);

const dropdownMenu =
document.getElementById(
'employeeDropdownMenu'
);

dropdownBtn.addEventListener(
'click',
function(e)
{
    e.stopPropagation();

    dropdownMenu.classList.toggle('show');
}
);

document.addEventListener(
'click',
function()
{
    dropdownMenu.classList.remove('show');
}
);

</script>
</nav>