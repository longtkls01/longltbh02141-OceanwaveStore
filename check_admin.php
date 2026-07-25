<?php
session_start();
require_once 'db.php';

// Kiểm tra quyền từ bảng trung gian
$stmt = $conn->prepare("SELECT r.role_name FROM roles r 
    JOIN user_roles ur ON r.id = ur.role_id 
    JOIN users u ON u.id = ur.user_id 
    WHERE u.username = ? AND r.role_name = 'admin'");
$stmt->execute([$_SESSION['username'] ?? '']);

if (!$stmt->fetch()) {
    // ĐỒNG BỘ: Sửa 'Oceanwave_Store.php' thành 'index.php' để không bị lỗi 404
    header("Location: index.php"); 
    exit();
}
?>