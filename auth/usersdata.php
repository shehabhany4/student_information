<?php
session_start(); // بداية السيشن

// 🔹 كود الحماية: التحقق إذا كان المستخدم مسجل دخول
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: login.php"); // لو مش مسجل دخول يرجع لصفحة تسجيل الدخول
    exit();
}

$usersFile = __DIR__ . "/users.json";

// لو الملف مش موجود نعمله فاضي
if (!file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT));
}

// قراءة البيانات من الملف
$users = json_decode(file_get_contents($usersFile), true) ?? [];

// لو في رسالة بعد تعديل أو حذف
$message = "";
if (!empty($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

h4 {
    text-align: center;
    margin-bottom: 20px;
}
.table-container {
    background: #ffffffdd;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container my-4 table-container">

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <h4 class="text-primary">Users Data</h4>
    <table class="table table-bordered">
        <thead class="table-secondary">
            <tr>
                <th>Id</th>
                <th>First</th>
                <th>Last</th>
                <th>Email</th>
                <th>Password</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $index => $user): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($user["first"]) ?></td>
                    <td><?= htmlspecialchars($user["last"]) ?></td>
                    <td><?= htmlspecialchars($user["email"]) ?></td>
                    <td>*********</td>
                    <td><?= htmlspecialchars($user["role"] ?? 'user') ?></td>
                    <td>
                        <a href="#" 
                           class="btn btn-primary btn-sm"
                           onclick="return confirmEdit('<?= $user['password'] ?>', <?= $index ?>)">Edit</a>
                        <a href="#" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirmDelete('<?= $user['password'] ?>', <?= $index ?>)">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">No users found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="d-flex gap-2">
        <a href="../index.php" class="btn btn-danger">Cancel</a>
        <a href="register.php" class="btn btn-primary flex-fill">Register</a>
        <a href="login.php" class="btn btn-primary flex-fill">Login</a>
    </div>
</div>

<script>
function confirmEdit(correctPassword, userId) {
    let enteredPassword = prompt("Enter the password of this account to edit:");
    if (enteredPassword === null) return false;

    if (enteredPassword === correctPassword) {
        window.location.href = "edit.php?id=" + userId;
        return false;
    } else {
        alert("❌ Wrong password. You cannot edit this user.");
        return false;
    }
}

function confirmDelete(correctPassword, userId) {
    let enteredPassword = prompt("Enter the password of this account to delete:");
    if (enteredPassword === null) return false;

    if (enteredPassword === correctPassword) {
        if (confirm("Are you sure you want to delete this user?")) {
            window.location.href = "delete.php?id=" + userId;
        }
        return false;
    } else {
        alert("❌ Wrong password. You cannot delete this user.");
        return false;
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
