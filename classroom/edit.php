<?php
// ملف التخزين
$jsonFile = __DIR__ . "/rooms.json";

// لو الملف مش موجود نعمله فاضي
if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, json_encode([], JSON_PRETTY_PRINT));
}

// جلب جميع الغرف
$rooms = json_decode(file_get_contents($jsonFile), true);

// التحقق من وجود id صالح
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: show.php");
    exit;
}

$id = (int) $_GET['id'];

if (!isset($rooms[$id])) {
    header("Location: show.php");
    exit;
}

$room = $rooms[$id];
$message = "";

// عند إرسال التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $classname = trim($_POST['classname']);
    $floor = trim($_POST['floor']);
    $addedby = trim($_POST['addedby']);

    if ($classname && $floor && $addedby) {
        $rooms[$id] = [
            "classname" => $classname,
            "floor" => $floor,
            "addedby" => $addedby
        ];
        file_put_contents($jsonFile, json_encode($rooms, JSON_PRETTY_PRINT));
        $message = "Room updated successfully ✅";
        $room = $rooms[$id];
    } else {
        $message = "Please fill all fields!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Room</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.container-form {
    max-width: 500px;
    background: #ffffffdd;
    padding: 25px;
    margin: 40px auto;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.form-label { font-weight: 500; color: #0d47a1; }
.btn-success { background-color: #0d47a1; border-color: #0d47a1; }
.btn-success:hover { background-color: #08306b; border-color: #08306b; }
.btn-danger { background-color: #dc3545; border-color: #dc3545; }
.btn-danger:hover { background-color: #a71d2a; border-color: #a71d2a; }
.alert { margin-bottom: 20px; }
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>


<div class="container-form">
    <h4 class="text-center mb-4">Edit Room</h4>

    <?php if ($message): ?>
        <div class="alert alert-success text-center"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Room Name</label>
            <input type="text" name="classname" class="form-control" value="<?= htmlspecialchars($room['classname']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Floor</label>
            <input type="text" name="floor" class="form-control" value="<?= htmlspecialchars($room['floor']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Added By</label>
            <input type="text" name="addedby" class="form-control" value="<?= htmlspecialchars($room['addedby']) ?>" required>
        </div>
        <div class="d-flex gap-2">
            <a href="show.php" class="btn btn-danger flex-fill">Cancel</a>
            <button type="submit" class="btn btn-success flex-fill">Update Room</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
