<?php
$host = "sql211.infinityfree.com"; // Đã đổi sang đầu 211
$dbname = "if0_42433836_oceanwave_db"; // Đã đổi số 36
$dbuser = "if0_42433836"; // Đã đổi số 36
$dbpass = "ZZmSwlSRBvvIA"; // Mật khẩu chuẩn đuôi IA

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
    // Thiết lập chế độ báo lỗi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>