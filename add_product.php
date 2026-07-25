<?php
session_start();
require_once 'db.php';

// Giả sử chỉ cho phép admin truy cập (Tùy chỉnh lại theo logic phân quyền của bạn)
// if (!isset($_SESSION['isAdmin'])) { header("Location: login.php"); exit(); }

$message = "";

// Định nghĩa danh sách danh mục để hiển thị trong select và kiểm tra dữ liệu
$categories_map = [
    1 => 'Adult Swimwear',
    2 => 'Men\'s Swimwear',
    3 => 'Women\'s Swimwear',
    4 => 'Kids Swimwear',
    5 => 'Swimming Goggles',
    6 => 'Diving Masks'
];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_product'])) {
    $title = trim($_POST['title']);
    $price = trim($_POST['price']);
    $category_id = trim($_POST['category_id']); // Nhận ID số từ thẻ <select>
    $image_url = trim($_POST['image_url']);
    $description = trim($_POST['description']);

    if (!empty($title) && !empty($price) && !empty($category_id)) {
        try {
            // SỬA LỖI: Đồng bộ tên cột 'Image_url' (viết hoa chữ I) giống hệt database
            $stmt = $conn->prepare("INSERT INTO products (title, price_new, category_id, Image_url, description) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $price, $category_id, $image_url, $description]);
            
            $message = "<p style='color: #2bb15c; margin-bottom: 15px;'><i class='fa-solid fa-circle-check'></i> Product added successfully!</p>";
        } catch (PDOException $e) {
            $message = "<p style='color: #d9534f; margin-bottom: 15px;'><i class='fa-solid fa-circle-exclamation'></i> Database Error: " . $e->getMessage() . "</p>";
        }
    } else {
        $message = "<p style='color: #d9534f; margin-bottom: 15px;'><i class='fa-solid fa-circle-exclamation'></i> Please fill in all required fields.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Product | Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #1a1a1a; color: #fff; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .form-container { background: #2a2a2a; padding: 35px; border-radius: 8px; width: 100%; max-width: 550px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); }
        .form-container h2 { margin-bottom: 25px; font-size: 24px; font-weight: bold; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 14px; color: #ccc; }
        
        /* Đồng bộ giao diện cho cả input, select và textarea */
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; 
            padding: 12px; 
            background: #fff; 
            border: 1px solid #444; 
            border-radius: 4px; 
            color: #333; 
            outline: none; 
            font-size: 14px; 
        }
        /* Style riêng cho select dropdown */
        .form-group select {
            cursor: pointer;
            appearance: none; /* Ẩn mũi tên mặc định của trình duyệt */
            background-image: url("data:image/svg+xml;utf8,<svg fill='%23333' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 30px;
        }
        
        .form-group textarea { resize: vertical; min-height: 100px; font-family: Arial, sans-serif; }
        
        .btn-group { display: flex; gap: 10px; margin-top: 25px; }
        .btn { padding: 12px 25px; border: none; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; }
        .btn-save { background: #2bb15c; color: #fff; }
        .btn-save:hover { background: #218c47; }
        .btn-cancel { background: #6c757d; color: #fff; }
        .btn-cancel:hover { background: #5a6268; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Product</h2>
    
    <?php echo $message; ?>

    <form action="add_product.php" method="POST">
        <div class="form-group">
            <label for="title">Product Name *</label>
            <input type="text" id="title" name="title" required>
        </div>

        <div class="form-group">
            <label for="price">Price *</label>
            <input type="text" id="price" name="price" required>
        </div>

        <!-- THAY THẾ Ô INPUT BẰNG SELECT DROPDOWN -->
        <div class="form-group">
            <label for="category_id">Product Category *</label>
            <select id="category_id" name="category_id" required>
                <option value="" disabled selected>-- Select a Category --</option>
                <?php foreach ($categories_map as $id => $name): ?>
                    <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($name); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="image_url">Image URL</label>
            <input type="text" id="image_url" name="image_url">
        </div>

        <div class="form-group">
            <label for="description">Product Description</label>
            <textarea id="description" name="description" placeholder="Enter detailed product specifications, material, fit..."></textarea>
        </div>

        <div class="btn-group">
            <button type="submit" name="save_product" class="btn btn-save">Save Product</button>
            <a href="admin_dashboard.php" class="btn btn-cancel">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>