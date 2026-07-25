<?php 
require_once 'check_admin.php'; 
require_once 'db.php';

// Xử lý Duyệt đơn hàng
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $stmt = $conn->prepare("UPDATE orders SET status = 'Approved' WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_orders.php");
    exit();
}

$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #1a1a1a; color: #fff; }
        .sidebar { width: 260px; height: 100vh; background: #212529; position: fixed; }
        .sidebar a { color: #adb5bd; padding: 15px 20px; display: block; text-decoration: none; }
        .sidebar a:hover { color: #fff; background: #343a40; }
        .main-content { margin-left: 260px; padding: 25px; }
        .card { background: #2c2c2c; padding: 20px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h5 class="px-3 pt-3 text-uppercase">Admin</h5>
    <hr>
    <a href="admin_dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
    <a href="admin_products.php"><i class="fa-solid fa-box me-2"></i> Product Management</a>
    <a href="admin_orders.php" style="color:white; background:#343a40;"><i class="fa-solid fa-clipboard-list me-2"></i> Order Management</a>
</div>

<div class="main-content">
    <div class="card">
        <h5>Order Management</h5>
        <table class="table table-dark table-hover mt-3">
            <thead>
                <tr><th>ID</th><th>Customer</th><th>Status</th><th>Total</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['fullname']) ?></td>
                    <td>
                        <span class="badge <?= ($order['status'] == 'Approved' ? 'bg-success' : 'bg-warning') ?>">
                            <?= $order['status'] ?>
                        </span>
                    </td>
                    <td>$<?= number_format($order['total_price'], 2) ?></td>
                    <td>
                        <?php if ($order['status'] != 'Approved'): ?>
                            <a href="?approve=<?= $order['id'] ?>" class="btn btn-sm btn-primary">Approve</a>
                        <?php else: ?>
                            <span class="text-success small">Completed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>