<?php
session_start();

// حماية الصفحة
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// قراءة البيانات من JSON
$subjectsFile = __DIR__ . "/subjects.json";
$subjects = file_exists($subjectsFile) ? json_decode(file_get_contents($subjectsFile), true) : [];

$message = $_GET['message'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subjects Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    h4 {
        color: #0d47a1;
        margin-bottom: 20px;
        text-align: center;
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
    .btn-container {
        text-align: center;
        margin-top: 20px;
    }
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container my-4">
    <h4>Subjects Data</h4>
    <?php if($message): ?>
        <div class="alert alert-success text-center"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Name</th>
                <th>Code</th>
                <th>Teacher</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($subjects)): ?>
                <?php foreach($subjects as $index => $subject): ?>
                <tr>
                    <td><?= htmlspecialchars($subject['name']) ?></td>
                    <td><?= htmlspecialchars($subject['code']) ?></td>
                    <td><?= htmlspecialchars($subject['teacher']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $index ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $index ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this subject?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No subjects found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="btn-container">
        <div class="d-flex justify-content-center gap-2 mt-3">
            <a href="../index.php" class="btn btn-danger">Cancel</a>
            <a href="add.php" class="btn btn-primary">Add New Subject</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
