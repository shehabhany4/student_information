<?php
session_start();

$jsonFile = __DIR__ . "/students.json";

// قراءة بيانات الطلاب
$students = json_decode(file_get_contents($jsonFile), true);

// جلب الـ ID من الرابط
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($id === null || !isset($students[$id])) {
    header("Location: show.php");
    exit;
}

// بيانات الطالب الحالي
$student = $students[$id];
$message = "";

// عند إرسال التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first']);
    $last = trim($_POST['last']);
    $email = trim($_POST['email']);
    $age = trim($_POST['age']);
    $room_type = trim($_POST['room_type']);

    // نحافظ على اسم اليوزر اللي أضاف الطالب
    $added_by = $student['added_by'] ?? ($_SESSION['logged_in_user']['first'] ?? 'Unknown');

    $students[$id] = [
        "first" => $first,
        "last" => $last,
        "email" => $email,
        "age" => $age,
        "room_type" => $room_type,
        "added_by" => $added_by
    ];

    file_put_contents($jsonFile, json_encode($students, JSON_PRETTY_PRINT));
    $message = "Student updated successfully ✅";
    $student = $students[$id];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.container-form {
    max-width: 600px;
    margin: 50px auto;
    background: #ffffffdd;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
h4 { text-align: center; color: #0d47a1; margin-bottom: 25px; }
.btn-primary { background-color: #0d47a1; border-color: #0d47a1; }
.btn-primary:hover { background-color: #08306b; border-color: #08306b; }
.btn-secondary { background-color: #6c757d; border-color: #6c757d; }
.btn-secondary:hover { background-color: #545b62; border-color: #545b62; }
.alert { margin-bottom: 20px; text-align: center; }
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container-form">
    <h4>Edit Student</h4>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">First Name</label>
                <input type="text" name="first" class="form-control" value="<?= htmlspecialchars($student['first']) ?>" required>
            </div>
            <div class="col">
                <label class="form-label">Last Name</label>
                <input type="text" name="last" class="form-control" value="<?= htmlspecialchars($student['last']) ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($student['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" value="<?= htmlspecialchars($student['age']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Room Type</label>
            <select name="room_type" class="form-control" required>
                <option value="">-- Select Room Type --</option>
                <option value="Lab 101" <?= ($student['room_type'] ?? '') === 'Lab 101' ? 'selected' : '' ?>>Lab 101</option>
                <option value="Meeting Room" <?= ($student['room_type'] ?? '') === 'Meeting Room' ? 'selected' : '' ?>>Meeting Room</option>
                <option value="Lab 5" <?= ($student['room_type'] ?? '') === 'Lab 5' ? 'selected' : '' ?>>Lab 5</option>
                <option value="Library" <?= ($student['room_type'] ?? '') === 'Library' ? 'selected' : '' ?>>Library</option>
            </select>
        </div>

        <div class="d-flex gap-2 justify-content-center">
            <a href="show.php" class="btn btn-danger">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Student</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
