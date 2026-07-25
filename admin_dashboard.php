<?php 
// Đảm bảo file này nằm cùng thư mục với các file quản trị khác
require_once 'check_admin.php'; 
require_once 'db.php';

try {
    // Lấy dữ liệu thống kê
    $userCount = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $productCount = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $orderCount = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    
    // Tổng doanh thu
    $stmtRevenue = $conn->query("SELECT IFNULL(SUM(total_price), 0) FROM orders WHERE status = 'Approved'");
    $totalRevenue = $stmtRevenue->fetchColumn();

    // Lấy danh sách đơn hàng gần nhất
    $recentOrders = $conn->query("SELECT id, fullname, status, total_price FROM orders ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) { 
    die("Lỗi Database: " . $e->getMessage()); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - OceanWave</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #1a1a1a; color: #fff; font-family: sans-serif; }
        .sidebar { width: 260px; height: 100vh; background: #212529; position: fixed; padding-top: 20px; }
        .sidebar a { color: #adb5bd; padding: 15px 20px; display: block; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { color: #fff; background: #343a40; }
        .top-navbar { margin-left: 260px; background: #212529; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
        .main-content { margin-left: 260px; padding: 25px; }
        .card { background: #2c2c2c; border: none; color: white; }
    </style>
</head>
<body>

<div class="sidebar">
    <h5 class="px-3 text-uppercase">Admin Control Panel</h5>
    <hr>
    <!-- Đồng bộ liên kết sang các file quản trị -->
    <a href="admin_dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
    <a href="admin_products.php"><i class="fa-solid fa-box me-2"></i> Product Management</a>
    <a href="admin_orders.php"><i class="fa-solid fa-clipboard-list me-2"></i> Order Management</a>
    <hr>
    <a href="index.php"><i class="fa-solid fa-house me-2"></i> Back to Store</a>
</div>

<nav class="top-navbar">
    <span class="navbar-brand">Dashboard Overview</span>
    <div>
        <span class="ms-3"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?> (ADMIN) <i class="fa-solid fa-user-circle"></i></span>
        <a href="logout.php" class="text-danger ms-3 text-decoration-none"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</nav>

<div class="main-content">
    <div class="row g-3">
        <div class="col-md-3"><div class="card p-3 border-start border-4 border-primary"><h6>Users</h6><h3><?php echo $userCount; ?></h3></div></div>
        <div class="col-md-3"><div class="card p-3 border-start border-4 border-warning"><h6>Products</h6><h3><?php echo $productCount; ?></h3></div></div>
        <div class="col-md-3"><div class="card p-3 border-start border-4 border-success"><h6>Orders</h6><h3><?php echo $orderCount; ?></h3></div></div>
        <div class="col-md-3"><div class="card p-3 border-start border-4 border-danger"><h6>Revenue</h6><h3>$<?php echo number_format($totalRevenue, 2); ?></h3></div></div>
    </div>

    <div class="card mt-4 p-4">
        <h5>Recent Transactions</h5>
        <table class="table table-dark table-hover mt-3">
            <thead><tr><th>ID</th><th>Customer</th><th>Status</th><th>Total</th></tr></thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['fullname'] ?? 'N/A'); ?></td>
                    <td><span class="badge <?php echo ($order['status']=='Approved' ? 'bg-success' : 'bg-warning'); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                    <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>