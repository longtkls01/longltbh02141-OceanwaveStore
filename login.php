<?php
session_start();
require_once 'db.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error_message = "Please fill in all fields.";
    } else {
        try {
            // Truy vấn lấy user VÀ role_name
            $stmt = $conn->prepare("
                SELECT u.*, r.role_name 
                FROM users u 
                LEFT JOIN user_roles ur ON u.id = ur.user_id 
                LEFT JOIN roles r ON ur.role_id = r.id 
                WHERE u.username = ?
            ");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Kiểm tra mật khẩu (so sánh trực tiếp theo yêu cầu của bạn)
            if ($user && $password == $user['password']) {
                
                $_SESSION['isLoggedIn'] = true;
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                // Lưu role vào session
                $_SESSION['role'] = $user['role_name'] ?? 'user'; 

                // ĐỒNG BỘ: Chuyển hướng theo phân quyền về index.php thay vì Oceanwave_Store.php
                $redirect_url = ($_SESSION['role'] === 'admin') ? 'admin_dashboard.php' : 'index.php';

                echo "<script>
                    localStorage.setItem('isLoggedIn', 'true');
                    localStorage.setItem('username', '" . $user['username'] . "');
                    alert('Login successful');
                    window.location.href = '" . $redirect_url . "';
                </script>";
                exit;
            } else {
                $error_message = "Incorrect username or password";
            }
        } catch (PDOException $e) {
            $error_message = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login - PHP Backend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f4f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-container { width: 100%; max-width: 420px; }
        table td:first-child { width: 35%; font-weight: 500; color: #666; }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card shadow border-0 p-4 rounded-3 bg-white">
        <h2 class="text-center text-dark mb-4 fs-3 fw-bold">System Login</h2>
        <!-- ĐỒNG BỘ: action trỏ về đúng file login.php -->
        <form method="POST" action="login.php">
            <table class="table table-borderless align-middle m-0">
                <tr>
                    <td>Username</td>
                    <td><input type="text" name="username" class="form-control" placeholder="Enter username..." required value="<?php echo htmlspecialchars($username ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><input type="password" name="password" class="form-control" placeholder="Enter password..." required></td>
                </tr>
                <tr>
                    <td colspan="2" class="pt-3">
                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold shadow-sm">Login</button>
                        <div class="mt-2 text-center"><a href="index.php" class="text-decoration-none small">Back to Home</a></div>
                    </td>
                </tr>
            </table>
        </form>

        <?php if (!empty($error_message)): ?>
            <div class="mt-3 text-center fw-bold text-danger">❌ <?php echo $error_message; ?></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>