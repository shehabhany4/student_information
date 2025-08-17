<?php
session_start();

$usersFile = __DIR__ . "/users.json";

// قراءة المستخدمين من الملف
$users = json_decode(file_get_contents($usersFile), true) ?? [];

// التأكد إن فيه id جاي من اللينك
if (!isset($_GET['id']) || !isset($users[$_GET['id']])) {
    header("Location: usersdata.php");
    exit;
}

$id = $_GET['id'];
$user = $users[$id];
$message = "";

// عند إرسال التعديلات
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $users[$id] = [
        "first"    => trim($_POST['firstName']),
        "last"     => trim($_POST['lastName']),
        "email"    => trim($_POST['email']),
        "password" => trim($_POST['password']),
        "role"     => $user["role"] ?? "user"
    ];

    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

    $_SESSION['message'] = "User updated successfully ✅";
    header("Location: usersdata.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit User</title>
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
.container-form{
  margin-top:30px ;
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
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container-form">

  <?php if (!empty($message)): ?>
    <div class="alert alert-success text-center"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST">
    <h2 class="text-center mb-4">Edit User</h2>   

    <div class="mb-3">
      <label class="form-label">First Name</label>
      <input type="text" name="firstName" class="form-control" value="<?= htmlspecialchars($user['first']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Last Name</label>
      <input type="text" name="lastName" class="form-control" value="<?= htmlspecialchars($user['last']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="text" name="password" class="form-control" value="<?= htmlspecialchars($user['password']) ?>" required>
    </div>
    <div class="d-flex gap-2 justify-content-center">
      <a href="usersdata.php" class="btn btn-danger">Cancel</a>
      <button type="submit" class="btn btn-primary">Update</button>
    </div>
  </form>
</div>

</body>
</html>
