<?php
// Nhúng file kết nối cơ sở dữ liệu MySQL
require_once 'db.php';

$message = "";
$message_type = ""; // 'danger' cho lỗi, 'success' cho thành công

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Lấy dữ liệu từ các ô input
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');

    // --- LOGIC XÁC THỰC DỮ LIỆU (VALIDATION) ---
    if (empty($email) || empty($username) || empty($password) || empty($phone)) {
        $message = "Please fill in all fields.";
        $message_type = "danger";
    } 
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format! Please enter a valid email address.";
        $message_type = "danger";
    }
    else if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
        $message = "Invalid phone number! It must contain only digits and be 10-11 characters long.";
        $message_type = "danger";
    }
    else if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>])[A-Za-z\d!@#$%^&*(),.?":{}|<>]{6,}$/', $password)) {
        $message = "Password must be at least 6 characters long and include uppercase letters, lowercase letters, numbers, and special characters.";
        $message_type = "danger";
    } 
    else {
        try {
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existing_user) {
                $message = "Username or Email is already taken! Please choose another one.";
                $message_type = "danger";
            } else {
                $hashed_password = $password; 

                $query = "INSERT INTO users (email, username, password, phone) VALUES (?, ?, ?, ?)";
                $insertStmt = $conn->prepare($query);
                $insertStmt->execute([$email, $username, $hashed_password, $phone]);

                $message = "Registration successful!";
                $message_type = "success";

                // Đồng bộ chuyển hướng về login.php
                echo "<script>
                    localStorage.setItem('email', '" . htmlspecialchars($email) . "');
                    localStorage.setItem('username', '" . htmlspecialchars($username) . "');
                    localStorage.setItem('pw', '" . htmlspecialchars($password) . "');
                    localStorage.setItem('phone', '" . htmlspecialchars($phone) . "');
                    alert('Registration successful!');
                    window.location.href = 'login.php'; 
                </script>";
                
                $email = $username = $phone = "";
            }
        } catch (PDOException $e) {
            $message = "Database error: " . $e->getMessage();
            $message_type = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Registration - PHP Backend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f4f9; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 20px; padding: 20px 0; }
        .register-container { width: 100%; max-width: 420px; }
        table td:first-child { width: 35%; font-weight: 500; color: #666; }
    </style>
</head>
<body>

<div class="container register-container">
    <div class="card shadow border-0 p-4 rounded-3 bg-white">
        <h2 class="text-center text-dark mb-4 fs-3 fw-bold">Create Account</h2>
        
        <form method="POST" action="register.php">
            <table class="table table-borderless align-middle m-0">
                <tr>
                    <td>Email Address</td>
                    <td>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter email address..." value="<?php echo htmlspecialchars($email ?? ''); ?>">
                    </td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Enter username..." value="<?php echo htmlspecialchars($username ?? ''); ?>">
                    </td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter password...">
                    </td>
                </tr>
                <tr>
                    <td>Phone Number</td>
                    <td>
                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter phone number..." value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="pt-3">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">Register</button>
                        <div class="mt-2 text-center"><a href="index.php" class="text-decoration-none small">Back to Home</a></div>
                    </td>
                </tr>
            </table>
        </form>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> mt-3 text-center fw-bold small py-2" role="alert">
                <?php echo $message; ?>
            </div>
            <?php if ($message_type === "danger"): ?>
                <script>alert("<?php echo $message; ?>");</script>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>