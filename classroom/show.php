<?php
session_start();

// حماية الصفحة: لو المستخدم مش عامل تسجيل دخول
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../auth/login.php");
    exit();
}

// ملف التخزين
$jsonFile = __DIR__ . "/rooms.json";

// لو الملف مش موجود نعمله فاضي
if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, json_encode([], JSON_PRETTY_PRINT));
}

// قراءة الغرف
$rooms = json_decode(file_get_contents($jsonFile), true);

// حذف غرفة
if (isset($_GET['delete'])) {
    $indexToDelete = intval($_GET['delete']);
    if (isset($rooms[$indexToDelete])) {
        array_splice($rooms, $indexToDelete, 1);
        file_put_contents($jsonFile, json_encode($rooms, JSON_PRETTY_PRINT));
        header("Location: show.php");
        exit();
    }
}

// فلترة حسب المستخدم (اختياري)
$filterUser = $_GET['user'] ?? '';
$filteredRooms = [];
if ($filterUser !== '') {
    foreach ($rooms as $room) {
        if ($room['addedby'] === $filterUser) {
            $filteredRooms[] = $room;
        }
    }
} else {
    $filteredRooms = $rooms;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rooms Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.container h4 {
    margin-bottom: 20px;
    color: #0d47a1;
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
    vertical-align: middle;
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
    background-color: #dc3545;
    border-color: #dc3545;
}
.btn-danger:hover {
    background-color: #a71d2a;
    border-color: #a71d2a;
}
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #e3f2fd;
}
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<div class="container my-4">
    <h4 class="text-center">Rooms Data</h4>

    <!-- فلترة حسب المستخدم -->
    <form method="GET" class="mb-3 d-flex gap-2 justify-content-center">
        <input type="text" name="user" class="form-control w-auto" placeholder="Filter by user" value="<?= htmlspecialchars($filterUser) ?>">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="show.php" class="btn btn-danger">Clear</a>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Room Name</th>
                <th>Floor</th>
                <th>Added By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($filteredRooms)): ?>
                <?php foreach ($filteredRooms as $index => $room): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($room["classname"]) ?></td>
                    <td><?= htmlspecialchars($room["floor"]) ?></td>
                    <td><?= htmlspecialchars($room["addedby"]) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $index ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="show.php?delete=<?= $index ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this room?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No rooms found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="d-flex justify-content-center gap-2 mt-3">
        <a href="../index.php" class="btn btn-danger">Cancel</a>
        <a href="add.php" class="btn btn-primary">Add New Room</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
