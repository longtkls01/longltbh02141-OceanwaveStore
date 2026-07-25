<?php
require_once 'check_admin.php';
require_once 'db.php';
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: admin_products.php");
exit();
?>