<?php
// اسم ملف البيانات
$file = __DIR__ . '/students.json';

// تحميل البيانات
$students = [];
if (file_exists($file)) {
    $students = json_decode(file_get_contents($file), true) ?? [];
}

// التحقق من ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id !== false && isset($students[$id])) {
    unset($students[$id]); // حذف الطالب
    $students = array_values($students); // إعادة ترتيب الفهارس
    file_put_contents($file, json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// الرجوع لصفحة العرض
header("Location: show.php");
exit;
