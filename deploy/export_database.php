<?php
/**
 * 数据库导出脚本
 * 访问: http://localhost/deploy/export_database.php
 */

require_once '../includes/db.php';

// 设置导出文件名
$filename = 'database_' . date('Ymd_His') . '.sql';

// 获取所有表
$tables = [];
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $tables[] = $row[0];
}

$sql = "-- 流浪宠物救助站数据库备份\n";
$sql .= "-- 生成时间: " . date('Y-m-d H:i:s') . "\n";
$sql .= "-- 数据库: hope_paws\n\n";
$sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

foreach ($tables as $table) {
    // 获取表结构
    $result = $conn->query("SHOW CREATE TABLE `$table`");
    $row = $result->fetch_assoc();
    
    $sql .= "-- 表结构: $table\n";
    $sql .= "DROP TABLE IF EXISTS `$table`;\n";
    $sql .= $row['Create Table'] . ";\n\n";
    
    // 获取表数据
    $result = $conn->query("SELECT * FROM `$table`");
    if ($result->num_rows > 0) {
        $sql .= "-- 表数据: $table\n";
        
        // 获取列名
        $fields = [];
        $finfo = $result->fetch_fields();
        foreach ($finfo as $val) {
            $fields[] = "`" . $val->name . "`";
        }
        
        $sql .= "INSERT INTO `$table` (" . implode(', ', $fields) . ") VALUES\n";
        
        $values = [];
        $result->data_seek(0);
        while ($row = $result->fetch_assoc()) {
            $rowValues = [];
            foreach ($row as $value) {
                if ($value === null) {
                    $rowValues[] = 'NULL';
                } else {
                    $rowValues[] = "'" . $conn->real_escape_string($value) . "'";
                }
            }
            $values[] = "(" . implode(', ', $rowValues) . ")";
        }
        
        $sql .= implode(",\n", $values) . ";\n\n";
    }
}

$sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

// 保存文件
file_put_contents($filename, $sql);

// 提供下载
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filename));
readfile($filename);

// 删除临时文件
unlink($filename);

exit;
