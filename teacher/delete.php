<?php
session_start();
$teachersFile = __DIR__ . "/teachers.json";

// قراءة وحفظ المدرسين
function loadTeachers($file) {
    if (!file_exists($file)) return [];
    $data = file_get_contents($file);
    return json_decode($data, true) ?? [];
}

function saveTeachers($file, $teachers) {
    file_put_contents($file, json_encode($teachers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$teachers = loadTeachers($teachersFile);

// التحقق من وجود البريد الإلكتروني
if(isset($_GET['email'])) {
    $email = $_GET['email'];
    $found = false;

    // تصفية المدرسين لإزالة المدرس المحدد
    $teachers = array_filter($teachers, function($t) use ($email, &$found) {
        if($t['email'] === $email) {
            $found = true;
            return false; // حذف هذا المدرس
        }
        return true;
    });

    if($found) {
        saveTeachers($teachersFile, array_values($teachers));
        $_SESSION['message'] = "Teacher deleted successfully.";
    } else {
        $_SESSION['message'] = "Teacher not found.";
    }
} else {
    $_SESSION['message'] = "No email specified.";
}

// إعادة التوجيه للعرض
header("Location: show.php");
exit();
