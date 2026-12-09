<?php
// 检查登录状态
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'success' => true,
    'localStorage_user' => '请在浏览器控制台运行: localStorage.getItem("user")',
    'message' => '检查 localStorage 中的 user 数据'
]);
