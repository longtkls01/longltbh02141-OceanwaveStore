<?php
session_start();
session_unset();
session_destroy();

// Xóa trạng thái đăng nhập ở trình duyệt và chuyển hướng về index.php
echo "<script>
    localStorage.setItem('isLoggedIn', 'false');
    localStorage.removeItem('username');
    window.location.href = 'index.php'; 
</script>";
exit;
?>