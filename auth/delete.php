<?php
session_start();

$jsonFile = __DIR__ . '/users.json';

// اقرأ المستخدمين من الملف
$users = [];
if (file_exists($jsonFile)) {
    $users = json_decode(file_get_contents($jsonFile), true) ?? [];
}

// تحقّق من الـ id
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    $_SESSION['message'] = 'Invalid user id.';
    header('Location: usersdata.php');
    exit;
}

if (!isset($users[$id])) {
    $_SESSION['message'] = 'User not found.';
    header('Location: usersdata.php');
    exit;
}

// احذف المستخدم وأعد فهرسة المصفوفة
array_splice($users, $id, 1);

// احفظ التغييرات
file_put_contents(
    $jsonFile,
    json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

// رسالة نجاح وارجع لجدول اليوزرز
$_SESSION['message'] = 'User deleted successfully ✅';
header('Location: usersdata.php');
exit;
