<?php
header('Content-Type: application/json');

// 检查上传目录
$uploadDir = '../uploads/lost_pets/';
$absoluteDir = __DIR__ . '/../uploads/lost_pets/';

echo json_encode([
    'relative_path' => $uploadDir,
    'absolute_path' => $absoluteDir,
    'exists' => is_dir($uploadDir),
    'absolute_exists' => is_dir($absoluteDir),
    'writable' => is_writable($uploadDir),
    'absolute_writable' => is_writable($absoluteDir),
    'parent_exists' => is_dir('../uploads/'),
    'current_dir' => __DIR__,
    'parent_dir' => dirname(__DIR__)
]);
?>
