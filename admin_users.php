<?php 
require_once 'check_admin.php'; 
require_once 'db.php';

// Xử lý lấy danh sách
$users = $conn->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #1a1a1a; color: #fff; }
        .card { background: #2c2c2c; border: none; color: white; padding: 20px; margin-bottom: 20px; }
        table { color: #fff; }
    </style>
</head>
<body>
<div class="container-fluid p-4">
    <div class="row">
        <!-- User List Section -->
        <div class="col-md-6">
            <div class="card">
                <h5>User List</h5>
                <table class="table table-dark">
                    <thead><tr><th>Username</th><th>Email</th></tr></thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr><td><?= htmlspecialchars($user['username']) ?></td><td><?= htmlspecialchars($user['email']) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Role Configuration -->
        <div class="col-md-6">
            <div class="card">
                <h5>Role Configuration</h5>
                <p>Tip: Click to select a user from the table on the left.</p>
                <button class="btn btn-success w-100">Update Roles</button>
            </div>
        </div>
    </div>

    <!-- Product Category List (Lấy từ Database) -->
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5>Product Category List</h5>
            <button class="btn btn-success">+ Add New Category</button>
        </div>
        <table class="table table-dark mt-3">
            <thead><tr><th>Category ID</th><th>Category Name</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= $cat['id'] ?></td>
                    <td><?= htmlspecialchars($cat['name']) ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>