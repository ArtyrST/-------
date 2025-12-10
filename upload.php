<?php
header("Content-Type: application/json; charset=UTF-8");

// Директорія для збереження
$target_dir = __DIR__ . "/uploads/";

// Перевірка чи існує папка
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}

// Чи є файл
if (!isset($_FILES["image"])) {
    echo json_encode(["error" => "No file uploaded"]);
    exit;
}

// Обмеження InfinityFree — 1MB
if ($_FILES["image"]["size"] > 950000) {
    echo json_encode(["error" => "File too large (max ~1MB)"]);
    exit;
}

$filename = time() . "_" . basename($_FILES["image"]["name"]);
$target_file = $target_dir . $filename;

// Переміщення файлу
if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
    echo json_encode([
        "success" => true,
        "url" => "uploads/" . $filename
    ]);
} else {
    echo json_encode(["error" => "Failed to save file"]);
}
?>
