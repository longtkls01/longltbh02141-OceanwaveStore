<?php
require_once 'check_admin.php';
require_once 'db.php';

// Xử lý Thêm danh mục
if (isset($_POST['add_cat'])) {
    $name = $_POST['cat_name'];
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$name]);
    header("Location: admin_categories.php");
}

// Xử lý Xóa danh mục
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_categories.php");
}

$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Phần giao diện -->
<div class="card p-4">
    <h5 class="mb-4">Product Category List</h5>
    <form method="POST" class="d-flex mb-3">
        <input type="text" name="cat_name" class="form-control me-2" placeholder="New Category Name" required>
        <button type="submit" name="add_cat" class="btn btn-success">+ Add New</button>
    </form>
    
    <table class="table table-dark table-hover">
        <thead><tr><th>ID</th><th>Category Name</th><th>Action</th></tr></thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat['id'] ?></td>
                <td><?= htmlspecialchars($cat['name']) ?></td>
                <td>
                    <a href="?delete=<?= $cat['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>