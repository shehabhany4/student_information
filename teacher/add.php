<?php
session_start();

$teachersFile = __DIR__ . "/teachers.json";

function loadTeachers($file) {
    if (!file_exists($file)) return [];
    $data = file_get_contents($file);
    return json_decode($data, true) ?? [];
}

function saveTeachers($file, $teachers) {
    file_put_contents($file, json_encode($teachers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$teachers = loadTeachers($teachersFile);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = trim($_POST['first'] ?? '');
    $last  = trim($_POST['last'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $subject = trim($_POST['subject'] ?? '');

    if ($first && $last && $email && $experience && $subject) {
        $emails = array_map('strtolower', array_column($teachers, 'email'));
        if (in_array(strtolower($email), $emails)) {
            $error = "Email already exists.";
        }

        if (!isset($error)) {
            $teachers[] = [
                'first' => $first,
                'last'  => $last,
                'email' => $email,
                'experience' => (int)$experience,
                'subject' => $subject
            ];
            saveTeachers($teachersFile, $teachers);
            $_SESSION['teachers'] = $teachers;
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
<title>Add Teacher</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

h2 {
    text-align: center;
    color: #0d47a1;
    margin-bottom: 20px;
}
form {
    background: #ffffffdd;
    padding: 20px;
    border-radius: 12px;
    max-width: 500px;
    margin: auto;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.form-label { font-weight: 500; color: #0d47a1; }
.btn-success {
    background-color: #0d47a1;
    border-color: #0d47a1;
    flex: 1;
}
.btn-success:hover {
    background-color: #08306b;
    border-color: #08306b;
}
.btn-danger, .btn-secondary {
    background-color: #dc3545;
    border-color: #dc3545;
    flex: 1;
}
.btn-danger:hover, .btn-secondary:hover {
    background-color: #a71d2a;
    border-color: #a71d2a;
}
.alert-danger {
    max-width: 500px;
    margin: 0 auto 15px auto;
}
</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>


<div class="container mt-5">
    <h2>Add Teacher</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">First Name</label>
                <input type="text" name="first" class="form-control" value="<?= htmlspecialchars($first ?? '') ?>" required>
            </div>
            <div class="col">
                <label class="form-label">Last Name</label>
                <input type="text" name="last" class="form-control" value="<?= htmlspecialchars($last ?? '') ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Experience (years)</label>
            <input type="number" name="experience" class="form-control" min="0" value="<?= htmlspecialchars($experience ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Subject</label>
            <select name="subject" class="form-control" required>
                <option value="">-- Select Subject --</option>
                <option value="Math" <?= (isset($subject) && $subject == "Math") ? "selected" : "" ?>>Math</option>
                <option value="Physics" <?= (isset($subject) && $subject == "Physics") ? "selected" : "" ?>>Physics</option>
                <option value="Chemistry" <?= (isset($subject) && $subject == "Chemistry") ? "selected" : "" ?>>Chemistry</option>
                <option value="English" <?= (isset($subject) && $subject == "English") ? "selected" : "" ?>>English</option>
            </select>
        </div>

        <div class="d-flex gap-2">
                        <a href="show.php" class="btn btn-danger">Cancel</a>
            <button type="submit" class="btn btn-success">Add Teacher</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
