<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// اللينك الحالي كامل
$current_url = $_SERVER['REQUEST_URI'];
?>
<nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #1565c0 !important;">
  <style>
    .navbar-nav .nav-link {
      position: relative;
      transition: color 0.3s ease;
    }

    /* underline بس على hover */
    .navbar-nav .nav-link::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 0;
      width: 0%;
      height: 2px;
      background-color: white;
      transition: width 0.3s ease;
    }
    .navbar-nav .nav-link:hover::after {
      width: 100%;
    }

    /* active / selected بس لون مختلف بدون خط */
    .navbar-nav .nav-link.active {
      font-weight: bold;
      color: #3ba3ffff !important; /* لون مميز */
    }
    /* منع ::after يظهر على active */
    .navbar-nav .nav-link.active::after {
      width: 0 !important;
    }

    /* Logout Icon */
    .logout-icon i {
      font-size: 1.5rem;
      color: #fc0808ff !important;
      margin-left: 10px;
      text-shadow:0.0001px 0.0001px white;
    }
    .logout-icon:hover i {
      color: #cc0000 !important;
    }
    .acc-icon i{
      font-size: 1.5rem;
    }
  </style>

  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="/student_information/index.php">High School Portal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link text-white <?= ($current_url=='/student_information/index.php')?'active':'' ?>" href="/student_information/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white <?= ($current_url=='/student_information/student/show.php')?'active':'' ?>" href="/student_information/student/show.php">Students</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white <?= ($current_url=='/student_information/teacher/show.php')?'active':'' ?>" href="/student_information/teacher/show.php">Teachers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white <?= ($current_url=='/student_information/subject/show.php')?'active':'' ?>" href="/student_information/subject/show.php">Subjects</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white <?= ($current_url=='/student_information/classroom/show.php')?'active':'' ?>" href="/student_information/classroom/show.php">Rooms</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white <?= ($current_url=='/student_information/auth/usersdata.php')?'active':'' ?>" href="/student_information/auth/usersdata.php">Users</a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <!-- Register/Profile Icon -->
        <li class="nav-item acc-icon">
          <a class="nav-link text-white <?= ($current_url=='/student_information/auth/profile.php' || $current_url=='/student_information/auth/register.php')?'active':'' ?>" href="<?= $isLoggedIn ? '/student_information/auth/profile.php' : '/student_information/auth/register.php' ?>">
            <i class="fa-solid fa-circle-user"></i>
          </a>
        </li>
        <!-- Logout Icon -->
        <li class="nav-item logout-icon">
          <?php if ($isLoggedIn): ?>
            <a class="nav-link" href="/student_information/auth/logout.php">
              <i class="fas fa-sign-out-alt"></i>
            </a>
          <?php else: ?>
            <a class="nav-link" href="#" onclick="askForRegister(event)">
              <i class="fas fa-sign-out-alt"></i>
            </a>
          <?php endif; ?>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- JavaScript -->
<script>
function askForRegister(event) {
  event.preventDefault(); // Prevent normal link
  if (confirm("⚠️ You are not logged in.\nWould you like to create a new account?")) {
    window.location.href = "/student_information/auth/register.php";
  }
}
</script>
