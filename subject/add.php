<?php
$subjectsFile = __DIR__ . "/subjects.json";
$subjects = file_exists($subjectsFile) ? json_decode(file_get_contents($subjectsFile), true) : [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $subjects[] = [
        "name" => $_POST['name'],
        "code" => $_POST['code'],
        "teacher" => $_POST['teacher']
    ];
    file_put_contents($subjectsFile, json_encode($subjects, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: show.php?message=Subject added successfully!");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Subject</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h4 {
        text-align: center;
        color: #0d47a1;
        margin-bottom: 25px;
    }
    form {
        max-width: 500px;
        margin: 0 auto;
        background: #ffffffdd;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .form-label {
        font-weight: 500;
        color: #0d47a1;
    }
    .btn-success {
        background-color: #0d47a1;
        border-color: #0d47a1;
        flex: 1;
    }
    .btn-success:hover {
        background-color: #08306b;
        border-color: #08306b;
    }
    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        flex: 1;
    }
    .btn-danger:hover {
        background-color: #a71d2a;
        border-color: #a71d2a;
    }
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>


<div class="container my-5">
    <h4>Add New Subject</h4>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Subject Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Code</label>
            <input type="text" name="code" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Teacher</label>
            <input type="text" name="teacher" class="form-control" required>
        </div>
        <div class="d-flex gap-2">
                        <a href="show.php" class="btn btn-danger">Cancel</a>
            <button type="submit" class="btn btn-success">Add Subject</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
