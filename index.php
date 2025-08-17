<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Welcome - High School Portal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(120deg, #f0f4f8, #d9e2ec);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .navbar {
        background-color: #1565c0 !important;
    }
    .navbar .nav-link, .navbar .navbar-brand {
        color: #fff !important;
    }
    .navbar .nav-link.active {
        font-weight: bold;
        text-decoration: underline;
    }

    .welcome-section {
        text-align: center;
        padding: 80px 20px;
    }
    .welcome-section h1 {
        font-size: 3rem;
        font-weight: bold;
        color: #0d47a1;
    }
    .welcome-section p {
        font-size: 1.2rem;
        color: #37474f;
        margin-top: 15px;
    }
    .welcome-section .btn {
        margin-top: 30px;
        padding: 10px 25px;
        font-size: 1.1rem;
    }

    .card {
        border-radius: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .card img {
        width: 60px;
        margin-top: 15px;
    }
    .card-title {
        font-weight: bold;
        color: #1565c0;
        margin-top: 10px;
    }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>


<!-- Welcome Section -->
<div class="welcome-section">
  <h1>Welcome to Our High School Portal</h1>
  <p>Access student, teacher, and class information easily. Manage your accounts and stay connected.</p>
  
  <div class="mt-3">
    <a href="auth/register.php" class="btn btn-primary me-2">Create New Account</a>
    <a href="auth/login.php" class="btn btn-outline-primary">LogIn</a>
  </div>
</div>

<!-- Quick Links Section -->
<div class="container my-5">
  <div class="row text-center g-4">
    <!-- First Row: Users / Students / Teachers -->
    <div class="col-md-4">
      <a href="auth/usersdata.php" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <img src="https://img.icons8.com/ios/100/000000/user-group-man-man.png" class="mx-auto" alt="Users"/>
          <div class="card-body">
            <h5 class="card-title">Users</h5>
          </div>
        </div>
      </a>
    </div>    

    <div class="col-md-4">
      <a href="student/show.php" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <img src="https://img.icons8.com/ios/100/000000/student-male.png" class="mx-auto" alt="Students"/>
          <div class="card-body">
            <h5 class="card-title">Students</h5>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="teacher/show.php" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <img src="https://img.icons8.com/ios/100/000000/teacher.png" class="mx-auto" alt="Teachers"/>
          <div class="card-body">
            <h5 class="card-title">Teachers</h5>
          </div>
        </div>
      </a>
    </div>

    <!-- Second Row: Rooms / Subjects -->
    <div class="col-md-6">
      <a href="classroom/show.php" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <img src="https://img.icons8.com/ios/100/000000/classroom.png" class="mx-auto" alt="Rooms"/>
          <div class="card-body">
            <h5 class="card-title">Rooms</h5>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-6">
      <a href="subject/show.php" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <img src="https://img.icons8.com/ios/100/000000/book.png" class="mx-auto" alt="Subjects"/>
          <div class="card-body">
            <h5 class="card-title">Subjects</h5>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
