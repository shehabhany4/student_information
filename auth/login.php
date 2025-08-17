<?php
session_start();

// لو بالفعل عامل تسجيل دخول، رجّعه لصفحة العرض
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: show.php");
    exit();
}

$message = "";
$jsonFile = __DIR__ . "/users.json";

// عند الضغط على زر Login
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // قراءة بيانات المستخدمين من ملف JSON
    $users = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];

    if (is_array($users) && count($users) > 0) {
        $found = false;

        foreach ($users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $found = true;
                $_SESSION['logged_in'] = true; // حالة تسجيل الدخول
                $_SESSION['logged_in_user'] = $user; // بيانات المستخدم
                break;
            }
        }

        if ($found) {
            header("Location: show.php");
            exit();
        } else {
            $message = "<div class='alert alert-danger'>Invalid email or password</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>No registered users found. Please register first.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
h2 { text-align: center; color: #0d6efd; margin-bottom: 20px; }
form {
    background: #ffffffdd;
    padding: 25px;
    border-radius: 12px;
    max-width: 400px;
    margin: auto;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.form-label { font-weight: 500; color: #0d6efd; }
.btn-success {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
.btn-success:hover {
    background-color: #084298;
    border-color: #084298;
}
.alert {
    max-width: 400px;
    margin: 0 auto 15px auto;
}
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container my-5">
    <h2>Login</h2>
    <?php echo $message; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="d-flex gap-2">
            <a href="../index.php" class="btn btn-danger">Cancel</a>
            <a href="register.php" class="btn btn-success">Register</a>
            <button type="submit" name="login" class="btn btn-success">Login</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
