<?php 
require_once 'check_admin.php'; 
require_once 'db.php';

// Lấy danh sách sản phẩm từ database
$products = $conn->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);

// Mảng cấu trúc danh mục chuẩn bằng tiếng Anh để đồng bộ hóa hiển thị tên danh mục
$categories_map = [
    1 => 'Adult Swimwear',
    2 => 'Men\'s Swimwear',
    3 => 'Women\'s Swimwear',
    4 => 'Kids Swimwear',
    5 => 'Swimming Goggles',
    6 => 'Diving Masks'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #1a1a1a; color: #fff; font-family: sans-serif; }
        .sidebar { width: 260px; height: 100vh; background: #212529; position: fixed; padding-top: 20px; }
        .sidebar a { color: #adb5bd; padding: 15px 20px; display: block; text-decoration: none; }
        .sidebar a:hover { color: #fff; background: #343a40; }
        .main-content { margin-left: 260px; padding: 25px; }
        .card { background: #2c2c2c; border: none; color: white; padding: 20px; }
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Product List</h5>
            <!-- Đã cập nhật: Nút chuyển hướng sang file add_product.php -->
            <a href="add_product.php" class="btn btn-success"><i class="fa-solid fa-plus"></i> Add New Product</a>
        </div>
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td><?= htmlspecialchars($product['title']) ?></td>
                    <td>
                        <?php 
                            // Đồng bộ tên danh mục dựa trên ID lưu trong database
                            $cat_id = isset($product['category_id']) ? (int)$product['category_id'] : 0;
                            echo isset($categories_map[$cat_id]) ? $categories_map[$cat_id] : 'Swimwear & Gear';
                        ?>
                    </td>
                    <td>$<?= htmlspecialchars($product['price_new']) ?></td>
                    <td>
                        <!-- Đwave CẬP NHẬT CHUẨN XÁC: Chuyển sang file admin_edit_product.php thay vì file edit_product.php cũ -->
                        <a href="admin_edit_product.php?id=<?= $product['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        
                        <!-- Nút Xóa: Gọi đến file delete_product.php -->
                        <a href="delete_product.php?id=<?= $product['id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>