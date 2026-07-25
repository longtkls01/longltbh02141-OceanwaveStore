<?php
session_start();
require_once 'db.php';

// 1. Check Product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$product_id = $_GET['id'];
$isLoggedIn = isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] === true;
$currentUser = $isLoggedIn ? $_SESSION['username'] : '';

// Khởi tạo giỏ hàng Session nếu chưa tồn tại dữ liệu trước đó
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

try {
    // 2. Retrieve Product Details from Database
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) { die("Product not found!"); }

    // --- MAP CATEGORY ID TO ENGLISH CATEGORY NAMES ---
    $categories_map = [
        1 => 'Adult Swimwear',
        2 => 'Men\'s Swimwear',
        3 => 'Women\'s Swimwear',
        4 => 'Kids Swimwear',
        5 => 'Swimming Goggles',
        6 => 'Diving Masks'
    ];

    $category_name = isset($categories_map[$product['category_id']]) 
        ? $categories_map[$product['category_id']] 
        : 'Swimwear & Gear';

    // --- TỰ ĐỘNG SỬA DANH MỤC TRÊN GIAO DIỆN NẾU TÊN CHỨA TỪ KHÓA TRẺ EM ---
    if (stripos($product['title'], 'Kids') !== false || stripos($product['title'], 'Toddler') !== false) {
        $category_name = 'Kids Swimwear';
    }

    // 3. Standard Mock Data Map for fallback content
    $data_map = [
        ['Rash Guard', 'https://kinhboi.com/wp-content/uploads/2023/05/ao-boi-dai-tay-nu.jpg', "Professional long-sleeve rash guard with high-stretch fabric. Offers superior UPF 50+ UV protection, ideal for surfing, snorkeling, and water sports."],
        ['Korean Style Slim Fit', 'https://img4.dhresource.com/webp/m/0x0/f3/albu/km/x/22/a334d49a-7b3b-4831-9f93-4a180d195200.jpg', "Elegant Korean-style slim-fit swimsuit with a trendy plaid pattern. Designed to flatter your silhouette while providing excellent comfort and mobility."],
        ['Speedo Women\'s Endurance+', 'https://www.calunea.com/media/catalog/product/cache/1/image/9df78eab33525d08d6e5fb8d27136e95/s/p/sp3503.jpg', "High-performance women's swim top by Speedo. Built with 100% chlorine-resistant Endurance+ fabric for maximum durability and color retention."],
        ['Thermal Wetsuit', 'https://m.media-amazon.com/images/I/61JnlA+mL5L._AC_SL1000_.jpg', "Men's professional full-body thermal wetsuit. Engineered with advanced insulating materials to provide optimal warmth and flexibility in cold-water conditions."],
        ['Goggles', 'https://down-vn.img.susercontent.com/file/vn-11134201-820l4-mestiih118uf16@resize_w900_nl.webp', "Premium anti-fog swim goggles with advanced mirror coating. Provides a crystal-clear 180-degree field of view and maximum glare protection for outdoor swimming."],
        ['Swim Trunks', 'https://m.media-amazon.com/images/I/71DrqklolNL._AC_SL1500_.jpg', "Stylish men's swim trunks featuring high-performance quick-dry fabric. Includes an athletic fit, adjustable waistband, and secure side pockets for convenience."],
        ['Kids Cartoon', 'https://img.kwcdn.com/product/fancy/5a0e1ff1-3a80-4882-959c-85175c5e87a2.jpg', "Adorable cartoon-print one-piece sunsuit for toddlers. Features integrated soft-foam floatation aids to ensure safety and build confidence in the water."],
        ['Swim Cap', 'https://ke.jumia.is/unsafe/fit-in/680x680/filters:fill(white)/product/51/957582/1.jpg', "Durable, high-elasticity waterproof silicone swim cap. Designed to protect hair from chlorine damage while maintaining a smooth, hydrodynamic shape."],
        ['Sexy Two-Piece Bikini', 'https://images.clothes.com/b0/51234/1.jpg', "Chic two-piece bikini set with adjustable straps for a customized fit. A must-have beach vacation essential that combines style and comfort."],
        ['Arm Bands', 'https://m.media-amazon.com/images/I/71dkPrU6aEL._AC_SL1500_.jpg', "Safety-first inflatable arm bands for toddlers. Provides excellent stability and buoyancy to help young children learn to swim safely."],
        ['Professional Panoramic', 'https://s.alicdn.com/@sc04/kf/Hdd3e144a1eb44dfda066060c41031304C.jpg', "Professional panoramic scuba diving mask with ultra-clear tempered glass lenses. Offers a wide 180-degree view and a soft, leak-proof silicone skirt."],
        ['Anti-Leak Snorkel', 'https://images.prom.ua/249281794_w640_h640_polnolitsevaya-maska-ots.jpg', "Innovative full-face 180-degree snorkel mask. Features advanced anti-leak and anti-fog technology, allowing for natural nose and mouth breathing underwater."],
        ['Tempered', 'https://down-vn.img.susercontent.com/file/vn-11134201-7ras8-mdt4jcnwger0d1@resize_w900_nl.webp', "High-grade tempered glass diving mask featuring a sturdy built-in universal GoPro mount. Perfect for capturing breathtaking underwater adventures hands-free."]
    ];

    // 4. Initialize Default Values to Avoid Undefined Errors
    $display_img = 'https://via.placeholder.com/400';
    $display_desc = "High-quality product designed for professional swimming and diving activities.";

    foreach ($data_map as $item) {
        if (stripos($product['title'], $item[0]) !== false) {
            $display_img = $item[1];
            $display_desc = $item[2];
            break;
        }
    }

    if (!empty($product['description'])) {
        $display_desc = $product['description'];
    }

    if (!empty($product['image_url']) && strlen($product['image_url']) > 10) {
        $display_img = $product['image_url'];
    }

    // --- LOGIC XỬ LÝ ĐẨY SẢN PHẨM VÀO SESSION QUA AJAX ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_add_to_cart'])) {
        $title = $_POST['title'];
        $price = (float)$_POST['price'];
        $img = $_POST['img'];

        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['title'] === $title) {
                $item['qty'] += 1;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = ['title' => $title, 'price' => $price, 'img' => $img, 'qty' => 1];
        }
        
        header('Content-Type: application/json');
        echo json_encode($_SESSION['cart']);
        exit();
    }

    // --- LOGIC XỬ LÝ XÓA SẢN PHẨM KHỎI SESSION QUA AJAX ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_remove_from_cart'])) {
        $index = (int)$_POST['index'];
        if (isset($_SESSION['cart'][$index])) {
            array_splice($_SESSION['cart'], $index, 1);
        }
        header('Content-Type: application/json');
        echo json_encode($_SESSION['cart']);
        exit();
    }

} catch (PDOException $e) { die("Database error: " . $e->getMessage()); }

$initialQty = 0;
foreach ($_SESSION['cart'] as $item) { $initialQty += $item['qty']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['title']); ?> | OceanWave</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f8f9fa; color: #333; position: relative; overflow-x: hidden; }
        
        .top-bar { background: #f8f9fa; border-bottom: 1px solid #e9ecef; font-size: 11px; color: #666; padding: 8px 10%; display: flex; justify-content: space-between; align-items: center; }
        .top-bar .left-info { display: flex; align-items: center; gap: 5px; }
        .top-bar .right-auth { display: flex; gap: 15px; font-weight: bold; }
        .top-bar a { color: #666; text-decoration: none; margin-left: 15px; font-size: 11px; }
        .top-bar a:hover { color: #0076a3; }
        .top-bar .user-hello { color: #0076a3; font-weight: normal; }

        header { background: #fff; border-bottom: 1px solid #e9ecef; padding: 15px 10%; display: flex; justify-content: space-between; align-items: center; }
        
        /* Logo Styling */
        .brand-logo { font-size: 24px; font-weight: bold; color: #0076a3; text-decoration: none; }
        .brand-logo span { color: #28a745; }
        .brand-sub { display: block; font-size: 11px; color: #28a745; letter-spacing: 1px; font-weight: bold; margin-top: 2px; text-transform: uppercase; }
        
        .search-box { display: flex; width: 40%; }
        .search-box input { flex: 1; padding: 10px 15px; border: 1px solid #ccc; border-right: none; border-radius: 4px 0 0 4px; outline: none; font-size: 13px; }
        .search-box button { background: #6c757d; color: #fff; border: 1px solid #6c757d; padding: 0 18px; border-radius: 0 4px 4px 0; cursor: pointer; }
        .search-box button:hover { background: #5a6268; }

        .cart-btn { background: #fff; border: 1px solid #0076a3; color: #0076a3; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold; position: relative; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; }
        .cart-btn:hover { background: #f0f7f9; }
        .cart-badge { position: absolute; top: -10px; right: -8px; background: #d9534f; color: #fff; border-radius: 50%; padding: 2px 7px; font-size: 11px; }

        /* Navigation Styling */
        nav { background: #fff; border-bottom: 1px solid #e9ecef; padding: 12px 10%; }
        nav .nav-wrapper { display: flex; max-width: 1200px; margin: 0 auto; }
        nav ul { list-style: none; display: flex; gap: 25px; }
        nav ul li a { text-decoration: none; color: #6c757d; font-size: 13px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.3px; cursor: pointer; transition: 0.3s; }
        nav ul li a.active { color: #0076a3 !important; }
        nav ul li a:hover { color: #0076a3; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; min-height: 550px; }
        .product-detail-wrapper { background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); display: flex; gap: 40px; border: 1px solid #eee; }
        
        .image-col { flex: 1.1; display: flex; justify-content: center; align-items: center; background: #fff; border: 1px solid #f1f1f1; border-radius: 8px; padding: 15px; position: relative; }
        .image-col img { max-width: 100%; max-height: 480px; object-fit: contain; border-radius: 6px; }
        .badge-favorite { position: absolute; top: 15px; left: 15px; background: rgba(255,255,255,0.9); border: 1px solid #ddd; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 50%; cursor: pointer; color: #888; transition: 0.2s; }
        .badge-favorite:hover { color: #d9534f; background: #fff; transform: scale(1.05); }

        .info-col { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .brand-cat { font-size: 13px; color: #0076a3; font-weight: bold; text-transform: uppercase; margin-bottom: 8px; }
        .product-title { font-size: 26px; color: #222; font-weight: bold; line-height: 1.3; margin-bottom: 10px; }
        
        .rating-share { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .stars { color: #ffbc00; font-size: 14px; }
        .reviews-count { font-size: 13px; color: #777; }
        
        .stock-status { display: inline-flex; align-items: center; gap: 6px; background: #eafaf1; color: #2bb15c; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 30px; margin-bottom: 20px; width: fit-content; }
        
        .price-box { border-top: 1px dashed #eee; border-bottom: 1px dashed #eee; padding: 15px 0; margin-bottom: 20px; }
        .price-box .price { font-size: 32px; font-weight: bold; color: #d9534f; }
        
        .description-box { margin-bottom: 25px; }
        .description-box h4 { font-size: 15px; margin-bottom: 8px; color: #444; }
        .description-box p { font-size: 14px; color: #555; line-height: 1.6; white-space: pre-line; }

        .action-group { display: flex; gap: 15px; align-items: center; margin-bottom: 25px; }
        .btn-add-cart { flex: 1; background: #0076a3; color: #fff; border: none; padding: 15px 25px; border-radius: 6px; cursor: pointer; font-size: 15px; font-weight: bold; display: flex; justify-content: center; align-items: center; gap: 10px; transition: background 0.2s; }
        .btn-add-cart:hover { background: #005d82; }
        .btn-fav-action { background: #fff; border: 1px solid #ccc; color: #555; padding: 15px 18px; border-radius: 6px; cursor: pointer; transition: 0.2s; }
        .btn-fav-action:hover { border-color: #d9534f; color: #d9534f; }

        .trust-badges { background: #f8f9fa; border-radius: 8px; padding: 15px; border: 1px solid #eef0f2; }
        .trust-item { display: flex; align-items: center; gap: 10px; font-size: 12px; color: #555; margin-bottom: 10px; }
        .trust-item:last-child { margin-bottom: 0; }
        .trust-item i { color: #2bb15c; font-size: 15px; width: 18px; }

        .btn-back { display: inline-flex; align-items: center; gap: 8px; margin-top: 25px; color: #666; text-decoration: none; font-size: 14px; font-weight: bold; }
        .btn-back:hover { color: #0076a3; }

        /* Footer styling - UPDATED TO #1a1d21 */
        footer { background: #1a1d21; color: #fff; padding: 50px 10% 30px 10%; margin-top: 60px; }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 40px; max-width: 1200px; margin: 0 auto; }
        .footer-col h3 { font-size: 14px; font-weight: bold; text-transform: uppercase; margin-bottom: 20px; letter-spacing: 0.5px; color: #fff; }
        .footer-col p.welcome-text { font-size: 12px; color: #a0aab5; line-height: 1.6; margin-top: 12px; margin-bottom: 15px; }
        .footer-newsletter-form { display: flex; width: 100%; margin-top: 10px; }
        .footer-newsletter-form input { flex: 1; padding: 10px 12px; background: #2c3540; border: 1px solid #3d4854; border-radius: 4px 0 0 4px; outline: none; color: #fff; font-size: 12px; }
        .footer-newsletter-form button { background: #ffbc00; color: #232a34; border: none; padding: 0 15px; font-size: 11px; font-weight: bold; border-radius: 0 4px 4px 0; cursor: pointer; text-transform: uppercase; }
        .footer-newsletter-form button:hover { background: #e0a700; }
        .footer-contact-item { display: flex; align-items: flex-start; gap: 12px; font-size: 12px; color: #a0aab5; margin-bottom: 12px; line-height: 1.5; }
        .footer-contact-item i { color: #ffbc00; font-size: 14px; margin-top: 2px; width: 14px; }
        .footer-contact-item a { color: #a0aab5; text-decoration: none; }
        .footer-social-row { display: flex; gap: 10px; margin-top: 15px; }
        .footer-social-icon { background: #2c3540; color: #fff; width: 34px; height: 34px; display: flex; justify-content: center; align-items: center; border-radius: 4px; text-decoration: none; font-size: 14px; transition: 0.2s; }
        .footer-social-icon:hover { background: #ffbc00; color: #232a34; transform: translateY(-2px); }
        .copyright-bar { border-top: 1px solid #2c3540; margin-top: 40px; padding-top: 20px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: #707e8c; max-width: 1200px; margin-left: auto; margin-right: auto; }

        .cart-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); z-index: 999; display: none; }
        .cart-sidebar { position: fixed; top: 0; right: -360px; width: 360px; height: 100%; background: #fff; box-shadow: -3px 0 15px rgba(0,0,0,0.15); z-index: 1000; transition: right 0.3s ease-out; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; }
        .cart-sidebar.open { right: 0; }
        .cart-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .cart-header h2 { font-size: 14px; font-weight: bold; color: #222; text-transform: uppercase; letter-spacing: 0.5px; }
        .cart-close-btn { font-size: 16px; color: #aaa; cursor: pointer; border: none; background: none; }
        .cart-items-list { flex: 1; overflow-y: auto; padding-right: 5px; }
        .cart-item-row { display: flex; gap: 15px; align-items: center; padding: 12px 0; border-bottom: 1px solid #f5f5f5; position: relative; }
        .cart-item-row img { width: 50px; height: 50px; object-fit: contain; background: #fff; border: 1px solid #f0f0f0; border-radius: 4px; padding: 2px; }
        .cart-item-details { flex: 1; }
        .cart-item-title { font-size: 12px; font-weight: bold; color: #333; line-height: 1.4; margin-bottom: 4px; padding-right: 20px; }
        .cart-item-price-qty { font-size: 12px; font-weight: bold; color: #d9534f; }
        .cart-item-delete { position: absolute; right: 5px; top: 50%; transform: translateY(-50%); color: #d9534f; cursor: pointer; font-size: 13px; background: none; border: none; }
        .cart-empty-text { font-size: 13px; color: #aaa; text-align: center; margin-top: 40px; display: block; }
        .cart-footer-area { border-top: 1px solid #eee; padding-top: 15px; margin-top: 15px; }
        .cart-total-row { display: flex; justify-content: space-between; font-size: 13px; font-weight: bold; color: #333; margin-bottom: 15px; }
        .checkout-action-btn { width: 100%; background: #0076a3; color: #fff; text-align: center; padding: 12px; border-radius: 4px; font-size: 12px; font-weight: bold; text-decoration: none; display: block; text-transform: uppercase; border: none; cursor: pointer; letter-spacing: 0.5px; }
        .checkout-action-btn:hover { background: #005d82; }
    </style>
</head>
<body>

<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
        <h2>YOUR SHOPPING CART</h2>
        <button class="cart-close-btn" id="closeCartBtn"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="cart-items-list" id="cartItemsList">
        <span class="cart-empty-text" id="cartEmptyText">Cart is empty</span>
    </div>
    <div class="cart-footer-area">
        <div class="cart-total-row">
            <span>Total:</span>
            <span id="cartTotalValue">$0.00</span>
        </div>
        <a href="checkout.php" class="checkout-action-btn" style="text-align: center;">PROCEED TO CHECKOUT</a>
    </div>
</div>

<div class="top-bar">
    <div class="left-info"><i class="fa-solid fa-phone"></i> Hotline: 055.988.4384 | FREE SHIPPING FOR ORDERS OVER $50</div>
    <div class="right-auth">
        <?php if ($isLoggedIn): ?>
            <span class="user-hello">Hello, <?php echo htmlspecialchars($currentUser); ?></span>
            <a href="#">MY ORDERS</a>
            <a href="logout.php">LOG OUT</a>
        <?php else: ?>
            <a href="login.php">LOGIN</a>
            <a href="register.php">REGISTER</a>
        <?php endif; ?>
    </div>
</div>

<header>
    <div>
        <a href="index.php" class="brand-logo">OCEANWAVE<span>.COM</span></a>
        <span class="brand-sub">PROFESSIONAL SWIMWEAR & GEAR</span>
    </div>
    
    <div class="search-box">
        <input type="text" placeholder="Search for products...">
        <button><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>
    <div class="cart-btn" id="cartBtn">
        <i class="fa-solid fa-cart-shopping"></i> Shopping Cart
        <span class="cart-badge" id="cartBadgeCount"><?php echo $initialQty; ?></span>
    </div>
</header>

<nav>
    <div class="nav-wrapper">
        <ul>
            <li><a href="index.php" class="active">HOME</a></li>
            <li><a href="index.php#products-section">PRODUCTS</a></li>
            <li><a href="#footer-about">ABOUT US</a></li>
            <li><a id="newsNavBtn">NEWS</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="product-detail-wrapper">
        <div class="image-col">
            <img src="<?php echo htmlspecialchars($display_img); ?>" alt="Product Image">
            <div class="badge-favorite" title="Add to Wishlist">
                <i class="fa-regular fa-heart"></i>
            </div>
        </div>

        <div class="info-col">
            <div>
                <div class="brand-cat">OceanWave • <?php echo htmlspecialchars($category_name); ?></div>
                <h1 class="product-title" id="pTitle"><?php echo htmlspecialchars($product['title']); ?></h1>
                
                <div class="rating-share">
                    <div class="stars">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <span class="reviews-count">(5.0 Rating / Brand New)</span>
                </div>

                <div class="stock-status">
                    <i class="fa-solid fa-circle-check"></i> In Stock (Available)
                </div>

                <div class="price-box">
                    <span class="price" id="pPrice" data-price="<?php echo $product['price_new']; ?>">$<?php echo number_format($product['price_new'], 2); ?></span>
                </div>

                <div class="description-box">
                    <h4>Product Description</h4>
                    <p><?php echo htmlspecialchars($display_desc); ?></p>
                </div>
            </div>

            <div>
                <div class="action-group">
                    <button class="btn-add-cart" id="addToCartBtn">
                        <i class="fa-solid fa-cart-plus"></i> ADD TO CART
                    </button>
                    <button class="btn-fav-action" title="Love It">
                        <i class="fa-solid fa-heart"></i>
                    </button>
                </div>

                <div class="trust-badges">
                    <div class="trust-item">
                        <i class="fa-solid fa-truck-fast"></i> Fast and Free Delivery (Orders > $50)
                    </div>
                    <div class="trust-item">
                        <i class="fa-solid fa-shield-halved"></i> 100% Genuine and Original Products
                    </div>
                    <div class="trust-item">
                        <i class="fa-solid fa-arrows-rotate"></i> 7-Day Free Easy Return and Exchange
                    </div>
                </div>

                <a href="index.php" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Back to Store
                </a>
            </div>
        </div>
    </div>
</div>

<footer id="footer-about">
    <div class="footer-grid">
        <div class="footer-col">
            <h3>OCEANWAVE WELCOMES YOU ❤️</h3>
            <p class="welcome-text">We always appreciate and welcome any feedback from customers, aiming to continuously improve and elevate the service experience as well as product quality.</p>
            <div class="footer-newsletter-form">
                <input type="email" placeholder="Enter your email address...">
                <button type="button">Send</button>
            </div>
        </div>
        <div class="footer-col">
            <h3>CONTACT HOTLINE</h3>
            <div class="footer-contact-item">
                <i class="fa-solid fa-phone"></i>
                <div><strong>HOTLINE SUPPORT</strong><br>055.988.4384</div>
            </div>
            <div class="footer-contact-item">
                <i class="fa-solid fa-headset"></i>
                <div>Press 1 for Sales Consultant<br>Press 2 for Feedback & Complaints</div>
            </div>
        </div>
        <div class="footer-col">
            <h3>STORE LOCATION</h3>
            <div class="footer-contact-item">
                <i class="fa-solid fa-envelope"></i>
                <div><strong>EMAIL ADDRESS</strong><br><a href="mailto:luongthelong1999@gmail.com">luongthelong1999@gmail.com</a></div>
            </div>
            <div class="footer-contact-item">
                <i class="fa-solid fa-location-dot"></i>
                <div><strong>OUR ADDRESS</strong><br>96 Van Minh, Di Trach, Hoai Duc, Hanoi</div>
            </div>
        </div>
        <div class="footer-col">
            <h3>FOLLOW US ON</h3>
            <p class="welcome-text">Stay connected with us via social networks for the latest updates on dynamic swimwear products.</p>
            <div class="footer-social-row">
                <a href="#" class="footer-social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="footer-social-icon"><i class="fa-brands fa-facebook-messenger"></i></a>
                <a href="#" class="footer-social-icon"><i class="fa-brands fa-tiktok"></i></a>
                <a href="#" class="footer-social-icon"><i class="fa-brands fa-youtube"></i></a>
                <a href="#" class="footer-social-icon"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </div>
    <div class="copyright-bar">
        <div>© 2026 OCEAN WAVE. All Rights Reserved.</div>
        <div></div>
    </div>
</footer>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const cartBtn = document.getElementById("cartBtn");
        const closeCartBtn = document.getElementById("closeCartBtn");
        const cartOverlay = document.getElementById("cartOverlay");
        const cartSidebar = document.getElementById("cartSidebar");
        const addToCartBtn = document.getElementById("addToCartBtn");
        const cartItemsList = document.getElementById("cartItemsList");
        const cartEmptyText = document.getElementById("cartEmptyText");
        const cartBadgeCount = document.getElementById("cartBadgeCount");
        const cartTotalValue = document.getElementById("cartTotalValue");
        const newsNavBtn = document.getElementById("newsNavBtn");

        let cartItems = <?php echo json_encode($_SESSION['cart']); ?>;

        function openCart() {
            cartOverlay.style.display = "block";
            cartSidebar.classList.add("open");
        }

        function closeCart() {
            cartOverlay.style.display = "none";
            cartSidebar.classList.remove("open");
        }

        if(cartBtn) cartBtn.addEventListener("click", openCart);
        if(closeCartBtn) closeCartBtn.addEventListener("click", closeCart);
        if(cartOverlay) cartOverlay.addEventListener("click", closeCart);

        function renderCart() {
            const existingRows = cartItemsList.querySelectorAll(".cart-item-row");
            existingRows.forEach(row => row.remove());

            if (cartItems.length === 0) {
                cartEmptyText.style.display = "block";
                cartBadgeCount.textContent = "0";
                cartTotalValue.textContent = "$0.00";
                return;
            }

            cartEmptyText.style.display = "none";
            let total = 0;
            let totalQty = 0;

            cartItems.forEach((item, index) => {
                total += item.price * item.qty;
                totalQty += item.qty;

                const row = document.createElement("div");
                row.className = "cart-item-row";
                row.innerHTML = `
                    <img src="${item.img}" alt="Product">
                    <div class="cart-item-details">
                        <div class="cart-item-title">${item.title}</div>
                        <div class="cart-item-price-qty">$${item.price.toFixed(2)} x ${item.qty}</div>
                    </div>
                    <button class="cart-item-delete" data-index="${index}"><i class="fa-solid fa-trash-can"></i></button>
                `;
                cartItemsList.appendChild(row);
            });

            cartBadgeCount.textContent = totalQty;
            cartTotalValue.textContent = "$" + total.toFixed(2);

            const deleteButtons = cartItemsList.querySelectorAll(".cart-item-delete");
            deleteButtons.forEach(btn => {
                btn.addEventListener("click", function () {
                    const idx = this.getAttribute("data-index");
                    fetch(window.location.href, {
                        method: "POST",
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `ajax_remove_from_cart=1&index=${idx}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        cartItems = data;
                        renderCart();
                    });
                });
            });
        }

        renderCart();

        if (addToCartBtn) {
            addToCartBtn.addEventListener("click", function () {
                const title = document.getElementById("pTitle").textContent;
                const price = parseFloat(document.getElementById("pPrice").getAttribute("data-price"));
                const img = document.querySelector(".image-col img").src;

                fetch(window.location.href, {
                    method: "POST",
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `ajax_add_to_cart=1&title=${encodeURIComponent(title)}&price=${price}&img=${encodeURIComponent(img)}`
                })
                .then(response => response.json())
                .then(data => {
                    cartItems = data;
                    alert('Added to cart successfully!');
                    renderCart();
                    openCart();
                });
            });
        }

        if (newsNavBtn) {
            newsNavBtn.addEventListener("click", function (e) {
                e.preventDefault();
                alert("📢 LATEST NEWS:\n- Huge Summer Sale 2026: Get up to 50% off on all professional swimwear!\n- Free shipping service is now applied for orders over $50!\n- High-quality Diving Masks and Swimming Goggles collection has just arrived.");
            });
        }
    });
</script>
</body>
</html>