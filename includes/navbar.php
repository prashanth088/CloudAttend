<nav class="topbar">

<div class="navbar-brand-custom">

<i class="fas fa-cloud"></i>

<span>CloudAttend</span>

</div>

<div class="dropdown">

<button
class="admin-dropdown"
type="button"
data-bs-toggle="dropdown">

<i class="fas fa-user"></i>

<?php echo $_SESSION['name']; ?>

<i class="fas fa-chevron-down ms-2 small"></i>

</button>

<ul class="dropdown-menu dropdown-menu-end shadow border-0">

<li>

<a
class="dropdown-item logout-item"
href="../logout.php">

<i class="fas fa-sign-out-alt me-2"></i>

Logout

</a>

</li>

</ul>

</div>

</nav>