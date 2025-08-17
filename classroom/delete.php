<?php
// delete.php
$jsonFile = __DIR__ . "/rooms.json";

// لو الملف مش موجود نرجع للصفحة الرئيسية
if (!file_exists($jsonFile)) {
    header("Location: show.php");
    exit;
}

// التأكد من وجود index في الرابط
if (isset($_GET['index'])) {
    $index = intval($_GET['index']);
    $rooms = json_decode(file_get_contents($jsonFile), true);

    // التأكد من وجود العنصر
    if (isset($rooms[$index])) {
        array_splice($rooms, $index, 1); // حذف العنصر
        file_put_contents($jsonFile, json_encode($rooms, JSON_PRETTY_PRINT));
    }
}

// بعد الحذف نرجع لصفحة عرض الغرف
header("Location: show.php");
exit;
?>
