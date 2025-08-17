<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// لو مفيش مستخدم عامل لوجين
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: login.php");
    exit();
}

// جلب بيانات المستخدم
$user = $_SESSION['logged_in_user'];
$fullName = htmlspecialchars($user['first'] . ' ' . $user['last']);
$email = htmlspecialchars($user['email']);
$role = htmlspecialchars($user['role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .profile-card {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #0d6efd;
      margin-bottom: 20px;
    }
    .info {
      font-size: 18px;
      margin: 10px 0;
    }
    .actions {
      display: flex;
      gap: 10px;
      margin-top: 20px;
    }
    .btn-primary {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }
    .btn-primary:hover {
      background-color: #084298;
      border-color: #084298;
    }
    .btn-danger {
      background-color: #dc3545;
      border-color: #dc3545;
    }
    .btn-danger:hover {
      background-color: #a71d2a;
      border-color: #a71d2a;
    }
  </style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container">
  <div class="profile-card">
    <h2>👤 Profile</h2>
    <p class="info"><strong>Full Name:</strong> <?= $fullName ?></p>
    <p class="info"><strong>Email:</strong> <?= $email ?></p>
    <p class="info"><strong>Role:</strong> <?= ucfirst($role) ?></p>
    
    <div class="actions">
      <a href="../student/add.php" class="btn btn-primary flex-fill">➕ Add Student</a>
      <a href="logout.php" class="btn btn-danger flex-fill">Logout</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
