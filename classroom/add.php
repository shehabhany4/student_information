<?php
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$jsonFile = __DIR__ . "/rooms.json";

// لو الملف مش موجود نعمله فاضي
if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, json_encode([], JSON_PRETTY_PRINT));
}

// إضافة غرفة جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $classname = trim($_POST['classname']);
    $floor = trim($_POST['floor']);
    $addedby = $_SESSION['logged_in_user']['first'] . ' ' . $_SESSION['logged_in_user']['last'];

    if ($classname && $floor) {
        $rooms = json_decode(file_get_contents($jsonFile), true);
        $rooms[] = [
            "classname" => $classname,
            "floor" => $floor,
            "addedby" => $addedby
        ];
        file_put_contents($jsonFile, json_encode($rooms, JSON_PRETTY_PRINT));
        header("Location: show.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Room</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
h4 { text-align: center; color: #0d47a1; margin-bottom: 25px; }
form {
    background: #ffffffdd;
    padding: 25px;
    border-radius: 12px;
    max-width: 500px;
    margin: auto;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.form-label { font-weight: 500; color: #0d47a1; }
.btn-success { background-color: #0d47a1; border-color: #0d47a1; }
.btn-success:hover { background-color: #08306b; border-color: #08306b; }
.btn-danger { background-color: #dc3545; border-color: #dc3545; }
.btn-danger:hover { background-color: #a71d2a; border-color: #a71d2a; }
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container my-5">
    <h4>Add New Room</h4>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Room Name</label>
            <input type="text" name="classname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Floor</label>
            <input type="text" name="floor" class="form-control" required>
        </div>
        <div class="d-flex gap-2">
            <a href="show.php" class="btn btn-danger flex-fill">Cancel</a>
            <button type="submit" class="btn btn-success flex-fill">Add Room</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
