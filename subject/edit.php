<?php
$subjectsFile = __DIR__ . "/subjects.json";
$subjects = file_exists($subjectsFile) ? json_decode(file_get_contents($subjectsFile), true) : [];

$id = $_GET['id'] ?? null;
if($id === null || !isset($subjects[$id])){
    header("Location: show.php"); exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $subjects[$id] = [
        "name" => $_POST['name'],
        "code" => $_POST['code'],
        "teacher" => $_POST['teacher']
    ];
    file_put_contents($subjectsFile, json_encode($subjects, JSON_PRETTY_PRINT));
    header("Location: show.php?message=Subject updated successfully!");
    exit;
}

$subject = $subjects[$id];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Subject</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h2 {
        text-align: center;
        color: #0d47a1;
        margin-bottom: 25px;
    }
    form {
        background: #ffffffdd;
        padding: 25px;
        border-radius: 12px;
        max-width: 500px;
        margin: auto;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .form-label {
        font-weight: 500;
        color: #0d47a1;
    }
    .btn-warning {
        background-color: #0d47a1;
        border-color: #0d47a1;
        color: #fff;
    }
    .btn-warning:hover {
        background-color: #08306b;
        border-color: #08306b;
    }
    .btn-secondary {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #fff;
    }
    .btn-secondary:hover {
        background-color: #a71d2a;
        border-color: #a71d2a;
    }
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>


<div class="container">
    <h2>Edit Subject</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Subject Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($subject['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Subject Code</label>
            <input type="text" name="code" class="form-control" value="<?= htmlspecialchars($subject['code']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Teacher</label>
            <input type="text" name="teacher" class="form-control" value="<?= htmlspecialchars($subject['teacher']) ?>" required>
        </div>
        <div class="d-flex gap-2 justify-content-center">
            <a href="show.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-warning">Update Subject</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
