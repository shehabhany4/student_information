<?php
session_start();

if (!isset($_SESSION['logged_in_user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$studentsFile = __DIR__ . "/students.json";

function loadStudents($file) {
    if (!file_exists($file)) return [];
    $data = file_get_contents($file);
    return json_decode($data, true) ?? [];
}

function saveStudents($file, $students) {
    file_put_contents($file, json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$students = loadStudents($studentsFile);

$error = "";

// عند الضغط على Add
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = trim($_POST['first'] ?? '');
    $last  = trim($_POST['last'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age   = trim($_POST['age'] ?? '');
    $roomType = trim($_POST['room_type'] ?? '');

    if ($first && $last && $email && $age && $roomType) {
        foreach ($students as $s) {
            if (strtolower($s['email']) === strtolower($email)) {
                $error = "Email already exists.";
                break;
            }
        }

        if (!$error) {
            $addedBy = $_SESSION['logged_in_user']['first'] ?? 'Unknown';
            $students[] = [
                'first'    => $first,
                'last'     => $last,
                'email'    => $email,
                'age'      => (int)$age,
                'room_type'=> $roomType,
                'added_by' => $addedBy
            ];
            saveStudents($studentsFile, $students);
            $_SESSION['students'] = $students;
            header("Location: show.php");
            exit();
        }
    } else {
        $error = "Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg, #f5f7fa, #d0e8f2); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
h4 { text-align: center; color: #0d47a1; margin-bottom: 25px; }
form { background: #ffffffdd; padding: 25px; border-radius: 12px; max-width: 500px; margin: auto; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.form-label { font-weight: 500; color: #0d47a1; }
.btn-success { background-color: #0d47a1; border-color: #0d47a1; }
.btn-success:hover { background-color: #08306b; border-color: #08306b; }
.btn-danger { background-color: #dc3545; border-color: #dc3545; }
.btn-danger:hover { background-color: #a71d2a; border-color: #a71d2a; }
.alert-danger { max-width: 500px; margin: 0 auto 15px auto; }
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container my-5">
    <h4>Add Student</h4>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

<form method="POST">
    <div class="row mb-3">
        <div class="col">
            <label class="form-label">First Name</label>
            <input type="text" name="first" class="form-control" required>
        </div>
        <div class="col">
            <label class="form-label">Last Name</label>
            <input type="text" name="last" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Age</label>
        <input type="number" name="age" class="form-control" min="1" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Room Type</label>
        <select name="room_type" class="form-control" required>
            <option value="">-- Select Room Type --</option>
            <option value="Lab 101">Lab 101</option>
            <option value="Meeting Room">Meeting Room</option>
            <option value="Lab 5">Lab 5</option>            
            <option value="Library">Library</option>
        </select>
    </div>

    <div class="d-flex gap-2">
        <a href="show.php" class="btn btn-danger flex-fill">Cancel</a>
        <button type="submit" class="btn btn-success flex-fill">Add Student</button>
    </div>
</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
