<?php
// Khởi động session ở dòng đầu tiên để tránh lỗi phân quyền
session_start();

require_once 'check_admin.php';
require_once 'db.php';

// 1. Kiểm tra ID sản phẩm từ URL hợp lệ
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin_products.php");
    exit();
}

$product_id = (int)$_GET['id'];
$error_msg = '';
$success_msg = '';

// Mảng cấu trúc danh mục chuẩn đồng bộ với hệ thống cửa hàng công khai
$categories_map = [
    1 => 'Adult Swimwear',
    2 => 'Men\'s Swimwear',
    3 => 'Women\'s Swimwear',
    4 => 'Kids Swimwear',
    5 => 'Swimming Goggles',
    6 => 'Diving Masks'
];

try {
    // 2. Lấy dữ liệu sản phẩm hiện tại để đổ vào Form chỉnh sửa
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        die("Product not found!");
    }

    // 3. Xử lý khi Admin nhấn nút Lưu thay đổi (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = trim($_POST['title'] ?? '');
        $price_new = (float)($_POST['price_new'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 1);
        $image_url = trim($_POST['image_url'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (!empty($title) && $price_new > 0) {
            // Thực hiện cập nhật thông tin sản phẩm vào MySQL database
            $update_stmt = $conn->prepare("UPDATE products SET title = ?, price_new = ?, category_id = ?, image_url = ?, description = ? WHERE id = ?");
            $update_stmt->execute([$title, $price_new, $category_id, $image_url, $description, $product_id]);

            // Tải lại dữ liệu mới nhất vừa lưu để hiển thị lại lên Form
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $success_msg = "Product updated successfully!";
        } else {
            $error_msg = "Please enter a valid product name and price.";
        }
    }

} catch (PDOException $e) {
    $error_msg = "Database error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #1a1a1a; color: #fff; font-family: sans-serif; }
        .sidebar { width: 260px; height: 100vh; background: #212529; position: fixed; padding-top: 20px; }
        .sidebar a { color: #adb5bd; padding: 15px 20px; display: block; text-decoration: none; }
        .sidebar a:hover { color: #fff; background: #343a40; }
        .main-content { margin-left: 260px; padding: 25px; }
        .card { background: #2c2c2c; border: none; color: white; padding: 25px; border-radius: 8px; }
        .form-control, .form-select { background-color: #3d3d3d; border: 1px solid #555; color: #fff; }
        .form-control:focus, .form-select:focus { background-color: #4d4d4d; border-color: #0d6efd; color: #fff; box-shadow: none; }
        label { font-weight: bold; margin-bottom: 5px; color: #adb5bd; }
    </style>
</head>
<body>

<div class="sidebar">
    <h5 class="px-3 text-uppercase">Admin</h5>
    <hr>
    <a href="admin_dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
    <a href="admin_products.php" style="color:white; background:#343a40;"><i class="fa-solid fa-box me-2"></i> Product Management</a>
    <a href="admin_orders.php"><i class="fa-solid fa-clipboard-list me-2"></i> Order Management</a>
</div>

<div class="main-content">
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5><i class="fa-solid fa-pen-to-square me-2 text-warning"></i>Edit Product (ID: <?= (int)$product['id'] ?>)</h5>
            <a href="admin_products.php" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to List</a>
        </div>

        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success bg-success text-white border-0 mb-3"><?= htmlspecialchars($success_msg) ?></div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger bg-danger text-white border-0 mb-3"><?= htmlspecialchars($error_msg) ?></div>
        <?php endif; ?>

        <form method="POST" action="admin_edit_product.php?id=<?= (int)$product['id'] ?>">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label>Product Name (Title) *</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($product['title'] ?? '') ?>" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label>Price ($) *</label>
                    <input type="number" step="0.01" name="price_new" class="form-control" value="<?= htmlspecialchars($product['price_new'] ?? 0) ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Category *</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach ($categories_map as $id => $name): ?>
                            <option value="<?= $id ?>" <?= ((int)($product['category_id'] ?? 1) === $id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-8 mb-3">
                    <label>Product Image URL</label>
                    <input type="text" name="image_url" class="form-control" value="<?= htmlspecialchars($product['image_url'] ?? '') ?>" placeholder="https://example.com/image.jpg">
                </div>
            </div>

            <div class="mb-4">
                <label>Product Description</label>
                <textarea name="description" class="form-control" rows="5" placeholder="Enter detailed product specifications..."><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
                <a href="admin_products.php" class="btn btn-outline-light px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>