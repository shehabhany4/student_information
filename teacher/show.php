<?php
session_start();

// 🔹 كود الحماية: التحقق إذا كان المستخدم مسجل دخول
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../auth/login.php"); // لو مش مسجل دخول يرجع لصفحة تسجيل الدخول
    exit;
}

$teachersFile = __DIR__ . "/teachers.json";

// قراءة البيانات من JSON
function loadTeachers($file) {
    if (!file_exists($file)) {
        return [];
    }
    $data = file_get_contents($file);
    return json_decode($data, true) ?? [];
}

$teachers = loadTeachers($teachersFile);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teachers Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    h4 {
        text-align: center;
        color: #0d47a1;
        margin-bottom: 20px;
    }
    table {
        background: #ffffffdd;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    table th {
        background-color: #90caf9 !important;
        color: #0d47a1;
        text-align: center;
    }
    table td {
        text-align: center;
        vertical-align: middle !important;
    }
    table tbody tr:hover {
        background-color: #e3f2fd;
    }
    .btn-primary {
        background-color: #0d47a1;
        border-color: #0d47a1;
    }
    .btn-primary:hover {
        background-color: #08306b;
        border-color: #08306b;
    }
    .btn-danger {
        background-color: #e53935;
        border-color: #e53935;
    }
    .btn-danger:hover {
        background-color: #b71c1c;
        border-color: #b71c1c;
    }
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container my-4">
    <h4>Teachers Data</h4>

    <?php if (empty($teachers)): ?>
        <div class="alert alert-info text-center">No teachers found. <a href="add.php">Add a teacher</a>.</div>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Experience (years)</th>
                    <th>Subject</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($teachers as $index => $teacher): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($teacher['first']) ?></td>
                        <td><?= htmlspecialchars($teacher['last']) ?></td>
                        <td><?= htmlspecialchars($teacher['email']) ?></td>
                        <td><?= htmlspecialchars($teacher['experience']) ?></td>
                        <td><?= htmlspecialchars($teacher['subject']) ?></td>
                        <td>
                            <a href="edit.php?email=<?= urlencode($teacher['email']) ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="delete.php?email=<?= urlencode($teacher['email']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this teacher?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="d-flex justify-content-center gap-2 mt-3">
        <a href="../index.php" class="btn btn-danger">Cancel</a>
        <a href="add.php" class="btn btn-primary">Add New Teacher</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
