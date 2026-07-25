<?php
session_start();
require_once 'db.php';

// Lấy thông tin tài khoản đang đăng nhập từ Session
$isLoggedIn = isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] === true;
$currentUser = $isLoggedIn ? $_SESSION['username'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? 'COD');
    $cart_data = $_POST['cart_data'] ?? '';

    if (!empty($fullname) && !empty($phone) && !empty($address) && !empty($cart_data)) {
        $cart_items = json_decode($cart_data, true);
        
        if (!empty($cart_items)) {
            try {
                $total_price = 0;
                foreach ($cart_items as $item) {
                    // Đồng bộ linh hoạt giữa hai thuộc tính qty và quantity để tránh lỗi null
                    $item_qty = isset($item['qty']) ? (int)$item['qty'] : (isset($item['quantity']) ? (int)$item['quantity'] : 1);
                    $total_price += (float)$item['price'] * $item_qty;
                }

                $conn->beginTransaction();

                // Lưu đơn hàng
                $stmt = $conn->prepare("INSERT INTO orders (username, fullname, phone, address, payment_method, total_price) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$currentUser, $fullname, $phone, $address, $payment_method, $total_price]);
                $order_id = $conn->lastInsertId();

                // Lưu chi tiết đơn hàng
                $stmt_detail = $conn->prepare("INSERT INTO order_details (order_id, product_id, product_title, price, quantity) VALUES (?, ?, ?, ?, ?)");
                foreach ($cart_items as $item) {
                    $product_id = isset($item['id']) ? (int)$item['id'] : 0;
                    $item_qty = isset($item['qty']) ? (int)$item['qty'] : (isset($item['quantity']) ? (int)$item['quantity'] : 1);
                    
                    $stmt_detail->execute([
                        $order_id,
                        $product_id,
                        $item['title'] ?? 'Unknown Product',
                        $item['price'] ?? 0,
                        $item_qty // Đã sửa hoàn toàn: Không bao giờ bị null nữa
                    ]);
                }

                $conn->commit();
                
                // Xóa dữ liệu giỏ hàng ở cả Session (PHP) và LocalStorage (JS)
                $_SESSION['cart'] = [];
                
                echo "<script>
                        alert('Thank you! Your order has been placed successfully.');
                        localStorage.removeItem('ocean_cart');
                        window.location.href = 'index.php';
                      </script>";
                exit;

            } catch (Exception $e) {
                $conn->rollBack();
                $error_msg = "Order process failed: " . $e->getMessage();
            }
        } else {
            $error_msg = "Your shopping cart is empty!";
        }
    } else {
        $error_msg = "Please fill in all required shipping fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - OCEAN WAVE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; color: #333; line-height: 1.5; }
        .checkout-container { max-width: 1100px; margin: 40px auto; padding: 0 15px; display: flex; gap: 30px; }
        .checkout-main { flex: 1.5; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .checkout-sidebar { flex: 1; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); height: fit-content; }
        h3 { font-size: 18px; margin-bottom: 20px; border-bottom: 2px solid #0076a3; padding-bottom: 8px; text-transform: uppercase; color: #0076a3; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; color: #555; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 4px; outline: none; font-size: 14px; }
        .form-group input:focus, .form-group textarea:focus { border-color: #0076a3; }
        .review-item { display: flex; gap: 12px; align-items: center; padding-bottom: 15px; margin-bottom: 15px; border-bottom: 1px solid #f1f1f1; }
        .review-item img { width: 50px; height: 50px; object-fit: contain; border-radius: 4px; border: 1px solid #eee; background-color: #fff; }
        .review-info { flex: 1; }
        .review-info h5 { font-size: 13px; color: #333; margin-bottom: 3px; font-weight: 500; }
        .review-info p { font-size: 12px; color: #777; }
        .review-price { font-size: 14px; font-weight: bold; color: #d9534f; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; }
        .summary-total { border-top: 2px dashed #eee; padding-top: 15px; margin-top: 15px; font-size: 18px; font-weight: bold; color: #d9534f; }
        .btn-order { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; font-size: 15px; font-weight: bold; cursor: pointer; transition: background 0.2s; }
        .btn-order:hover { background-color: #218838; }
        .error-banner { background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; font-weight: bold; }
        .back-home { display: inline-block; margin-bottom: 20px; font-size: 14px; color: #0076a3; font-weight: bold; text-decoration: none; }
        .back-home:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="checkout-container">
        <div class="checkout-main">
            <a href="index.php" class="back-home"><i class="fa-solid fa-arrow-left"></i> Back to Shopping Store</a>
            
            <h3>Shipping Information</h3>
            
            <?php if (!empty($error_msg)): ?>
                <div class="error-banner"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form id="checkout-form" method="POST" action="checkout.php">
                <input type="hidden" name="cart_data" id="cart-data-input">

                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="fullname" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" placeholder="Enter your phone number" required>
                </div>

                <div class="form-group">
                    <label>Delivery Address *</label>
                    <textarea name="address" rows="3" placeholder="Enter your full shipping address details" required></textarea>
                </div>

                <h3 style="margin-top: 35px;">Payment Method</h3>
                <div class="form-group">
                    <label>Select Payment Option</label>
                    <select name="payment_method">
                        <option value="COD">Cash on Delivery (COD)</option>
                        <option value="Bank Transfer">Bank Transfer (Direct Payment)</option>
                    </select>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn-order"><i class="fa-solid fa-circle-check"></i> PLACE ORDER NOW</button>
                </div>
            </form>
        </div>

        <div class="checkout-sidebar">
            <h3>Your Order Summary</h3>
            <div id="checkout-items-list"></div>

            <div class="summary-row" style="margin-top: 20px;">
                <span>Subtotal:</span>
                <span id="summary-subtotal">$0.00</span>
            </div>
            <div class="summary-row">
                <span>Shipping Fee:</span>
                <span style="color: #28a745; font-weight: bold;">FREE</span>
            </div>
            <div class="summary-row summary-total">
                <span>Total Amount:</span>
                <span id="summary-total-price">$0.00</span>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Đọc giỏ hàng, ưu tiên dữ liệu từ localStorage để đồng bộ giao diện
            const cart = JSON.parse(localStorage.getItem('ocean_cart')) || [];
            const itemsContainer = document.getElementById('checkout-items-list');
            const subtotalElem = document.getElementById('summary-subtotal');
            const totalElem = document.getElementById('summary-total-price');
            const cartInput = document.getElementById('cart-data-input');

            if (cart.length === 0) {
                alert('Your shopping cart is empty!');
                window.location.href = 'index.php';
                return;
            }

            // Gán dữ liệu vào input ẩn để gửi lên server xử lý PHP
            cartInput.value = JSON.stringify(cart);

            let htmlContent = '';
            let totalMoney = 0;

            cart.forEach(item => {
                let price = parseFloat(item.price) || 0;
                // Kiểm tra cả 2 trường hợp key số lượng để hiển thị đúng giao diện phía Client
                let qty = parseInt(item.qty || item.quantity) || 1;
                
                totalMoney += (price * qty);
                htmlContent += `
                    <div class="review-item">
                        <img src="${item.img || 'https://via.placeholder.com/50'}" alt="Product image">
                        <div class="review-info">
                            <h5>${item.title || 'Product'}</h5>
                            <p>Qty: ${qty} x $${price.toFixed(2)}</p>
                        </div>
                        <div class="review-price">$${(price * qty).toFixed(2)}</div>
                    </div>
                `;
            });

            itemsContainer.innerHTML = htmlContent;
            subtotalElem.innerText = `$${totalMoney.toFixed(2)}`;
            totalElem.innerText = `$${totalMoney.toFixed(2)}`;
        });
    </script>
</body>
</html>