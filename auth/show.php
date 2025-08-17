<?php
session_start();

// لو مفيش مستخدم عامل لوجين
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: login.php");
    exit();
}

// جلب بيانات المستخدم
$user = $_SESSION['logged_in_user'];
$fullName = htmlspecialchars($user['first'] . ' ' . $user['last']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

h2 {
    text-align: center;
    color: #0d6efd;
    margin-bottom: 20px;
}

.btn-success {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
.btn-success:hover {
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
.actions {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

/* Animation للكارت */
.welcome-card {
    animation: fadeInDown 1s ease-in-out;
}
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container mt-4">

    <!-- كارت ترحيب -->
    <div class="card shadow-lg border-0 rounded-4 mb-4 welcome-card" 
         style="background: linear-gradient(135deg, #0d6efd, #66b2ff); color: white;">
        <div class="card-body text-center p-5">
            <div style="font-size: 3rem;">🎓</div>
            <h3 class="mt-3 fw-bold">Hello <?= $fullName ?>!</h3>
            <p class="lead mb-0">
                Glad to have you back 👋  
                Manage students easily with the options below.
            </p>
        </div>
    </div>

    <div class="actions">
        <a href="../student/add.php" class="btn btn-success flex-fill">➕ Add Student</a>
        <a href="../auth/logout.php" class="btn btn-danger flex-fill">Logout</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
