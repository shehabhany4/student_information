<?php
$message = "";

// تحديد ملف JSON
$jsonFile = __DIR__ . "/users.json";

// لو الملف مش موجود نعمله ببيانات مبدئية
if (!file_exists($jsonFile)) {
    $defaultUsers = [
        ["first" => "Ali", "last" => "Omar", "email" => "ali@gmail.com", "password" => "123456", "role" => "user"],
        ["first" => "Sara", "last" => "Ahmed", "email" => "sara@gmail.com", "password" => "pass123", "role" => "admin"]
    ];
    file_put_contents($jsonFile, json_encode($defaultUsers, JSON_PRETTY_PRINT));
}

// دالة لقراءة البيانات
function loadUsers($file) {
    $data = file_get_contents($file);
    return json_decode($data, true) ?? [];
}

// دالة لحفظ البيانات
function saveUsers($file, $users) {
    file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
}

// عند الإرسال
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $users = loadUsers($jsonFile);

    $newUser = [
        "first"    => trim($_POST['firstName'] ?? ''),
        "last"     => trim($_POST['lastName']  ?? ''),
        "email"    => trim($_POST['email']     ?? ''),
        "password" => trim($_POST['password']  ?? ''),
        "role"     => $_POST['role'] ?? 'user'
    ];

    // التحقق من عدم تكرار الإيميل
    foreach ($users as $user) {
        if (strtolower($user['email']) === strtolower($newUser['email'])) {
            $message = "<div class='alert alert-danger'>This email is already registered ❌</div>";
            goto skipSave;
        }
    }

    // إضافة المستخدم الجديد
    $users[] = $newUser;
    saveUsers($jsonFile, $users);

    $message = "<div class='alert alert-success'>User Registered Successfully as <strong>{$newUser['role']}</strong> ✅</div>";

    skipSave:
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Registration</title>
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
form {
    background: #ffffffdd;
    padding: 25px;
    border-radius: 12px;
    max-width: 500px;
    margin: auto;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.form-label { font-weight: 500; color: #0d6efd; }
.btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
.btn-primary:hover {
    background-color: #084298;
    border-color: #084298;
}
.alert-success, .alert-danger {
    max-width: 500px;
    margin: 0 auto 15px auto;
}
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>


<div class="container my-5">
    <h2>User Registration</h2>

    <?php echo $message; ?>

    <form method="POST">
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">First Name</label>
                <input type="text" name="firstName" class="form-control" required>
            </div>
            <div class="col">
                <label class="form-label">Last Name</label>
                <input type="text" name="lastName" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Account Type</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="role" value="user" id="roleUser" checked>
                <label class="form-check-label" for="roleUser">User</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="role" value="admin" id="roleAdmin">
                <label class="form-check-label" for="roleAdmin">Admin</label>
            </div>
        </div>

    <div class="d-flex gap-2">
        <a href="../index.php" class="btn btn-danger">Cancel</a>
        <a href="login.php" class="btn btn-primary flex-fill">Login</a>
        <button type="submit" name="register" class="btn btn-primary">Register</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
