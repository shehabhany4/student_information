<?php
session_start();

if (!isset($_SESSION['logged_in_user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$jsonFile = __DIR__ . "/students.json";
$students = json_decode(file_get_contents($jsonFile), true) ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Students Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg, #f5f7fa, #c3cfe2); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.container h4 { margin-bottom: 20px; color: #0d47a1; }
table { background: #ffffffdd; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
table th { background-color: #90caf9 !important; color: #0d47a1; }
table td, table th { vertical-align: middle !important; text-align: center; }
table tbody tr:hover { background-color: #e3f2fd; }
.btn-primary { background-color: #0d47a1; border-color: #0d47a1; }
.btn-primary:hover { background-color: #08306b; border-color: #08306b; }
.btn-danger { background-color: #e53935; border-color: #e53935; }
.btn-danger:hover { background-color: #b71c1c; border-color: #b71c1c; }
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container my-5">
    <h4 class="text-center">Students Data</h4>
    <table class="table table-bordered table-hover text-center">
        <thead class="table-secondary">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Room Type</th>
                <th>Added By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($students)): ?>
                <?php foreach ($students as $index => $student): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($student["first"] . " " . $student["last"]) ?></td>
                    <td><?= htmlspecialchars($student["email"]) ?></td>
                    <td><?= htmlspecialchars($student["age"]) ?></td>
                    <td><?= htmlspecialchars($student["room_type"] ?? "—") ?></td>
                    <td><?= htmlspecialchars($student["added_by"] ?? "Unknown") ?></td>
                    <td>
                        <a href="edit.php?id=<?= $index ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $index ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this student?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">No students found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="d-flex justify-content-center gap-2 mt-3">
        <a href="../index.php" class="btn btn-danger">Cancel</a>
        <a href="add.php" class="btn btn-primary">Add New Student</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
