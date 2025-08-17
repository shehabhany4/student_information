<?php
session_start();

$teachersFile = __DIR__ . "/teachers.json";

// دالة قراءة البيانات من JSON
function loadTeachers($file) {
    if (!file_exists($file)) return [];
    $data = file_get_contents($file);
    return json_decode($data, true) ?? [];
}

// دالة حفظ البيانات في JSON
function saveTeachers($file, $teachers) {
    file_put_contents($file, json_encode($teachers, JSON_PRETTY_PRINT));
}

$teachers = loadTeachers($teachersFile);

// جلب البريد الإلكتروني من الرابط
$email = filter_input(INPUT_GET, 'email', FILTER_VALIDATE_EMAIL);
if (!$email) {
    header("Location: show.php");
    exit;
}

// البحث عن المدرس حسب البريد الإلكتروني
$teacherIndex = array_search($email, array_column($teachers, 'email'));
if ($teacherIndex === false) {
    header("Location: show.php");
    exit;
}
$teacher = $teachers[$teacherIndex];

// معالجة الفورم عند الإرسال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teachers[$teacherIndex] = [
        'first' => $_POST['first'] ?? '',
        'last' => $_POST['last'] ?? '',
        'email' => $_POST['email'] ?? '',
        'experience' => $_POST['experience'] ?? '',
        'subject' => $_POST['subject'] ?? '',
    ];

    saveTeachers($teachersFile, $teachers);

    // إعادة التوجيه لصفحة العرض بعد الحفظ
    header("Location: show.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Teacher</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #d0e8f2);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    h4 {
        text-align: center;
        color: #0d47a1;
        margin-bottom: 20px;
    }
    .form-container {
        background: #ffffffdd;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        max-width: 600px;
        margin: auto;
    }
    label {
        font-weight: bold;
        color: #0d47a1;
    }
    .btn-primary {
        background-color: #0d47a1;
        border-color: #0d47a1;
    }
    .btn-primary:hover {
        background-color: #08306b;
        border-color: #08306b;
    }

</style>
</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>


<div class="container my-4">
    <h4>Edit Teacher</h4>

    <div class="form-container">
        <form method="POST">
            <div class="mb-3">
                <label>First Name</label>
                <input type="text" name="first" class="form-control" required value="<?= htmlspecialchars($teacher['first']) ?>">
            </div>
            <div class="mb-3">
                <label>Last Name</label>
                <input type="text" name="last" class="form-control" required value="<?= htmlspecialchars($teacher['last']) ?>">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($teacher['email']) ?>">
            </div>
            <div class="mb-3">
                <label>Experience (years)</label>
                <input type="number" name="experience" class="form-control" required value="<?= htmlspecialchars($teacher['experience']) ?>">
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
            <div class="text-center">
                <a href="show.php" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
