<?php
$subjectsFile = __DIR__ . "/subjects.json";
$subjects = file_exists($subjectsFile) ? json_decode(file_get_contents($subjectsFile), true) : [];

$id = $_GET['id'] ?? null;
if($id !== null && isset($subjects[$id])){
    unset($subjects[$id]);
    $subjects = array_values($subjects); // إعادة ترتيب المفاتيح
    file_put_contents($subjectsFile, json_encode($subjects, JSON_PRETTY_PRINT));
}

header("Location: show.php?message=Subject deleted successfully!");
exit;
