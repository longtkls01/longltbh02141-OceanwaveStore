<?php
session_start();

require_once 'db.php';

$isLoggedIn = isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] === true;
$currentUser = $isLoggedIn ? $_SESSION['username'] : '';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$totalQty = 0;
$totalPrice = 0;

if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $qty = 0;
        if (isset($item['qty'])) {
            $qty = (int)$item['qty'];
        } elseif (isset($item['quantity'])) {
            $qty = (int)$item['quantity'];
        }
        $price = isset($item['price']) ? (float)$item['price'] : 0.0;
        $totalQty += $qty;
        $totalPrice += $price * $qty;
    }
}

try {
    $search = trim($_GET['search'] ?? '');
    $category = trim($_GET['category'] ?? '');
    $sort = trim($_GET['sort'] ?? 'latest');

    $orderBy = "ORDER BY id ASC";
    if ($sort === 'price_asc') {
        $orderBy = "ORDER BY price_new ASC";
    } else if ($sort === 'price_desc') {
        $orderBy = "ORDER BY price_new DESC";
    }

    if (!empty($search)) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE title LIKE ? $orderBy");
        $stmt->execute(["%$search%"]);
    } else if (!empty($category)) {
        $stmt = $conn->prepare("SELECT p.* FROM products p 
                                INNER JOIN categories c ON p.category_id = c.id 
                                WHERE c.slug = ? $orderBy");
        $stmt->execute([$category]);
    } else {
        $stmt = $conn->prepare("SELECT * FROM products $orderBy");
        $stmt->execute();
    }
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($category === 'goggles' && empty($products)) {
        $stmt_goggles = $conn->prepare("SELECT * FROM products WHERE title LIKE '%Goggles%' $orderBy");
        $stmt_goggles->execute();
        $products = $stmt_goggles->fetchAll(PDO::FETCH_ASSOC);
    }

    foreach ($products as $key => $row) {
        if (strpos($row['title'], 'Goggles') !== false) {
            $products[$key]['image_url'] = 'https://down-vn.img.susercontent.com/file/vn-11134201-820l4-mestiih118uf16@resize_w900_nl.webp';
        }
        if (strpos($row['title'], 'Professional Panoramic') !== false) {
            $products[$key]['image_url'] = 'https://i.ebayimg.com/images/g/GpYAAeSwDxNnqT5h/s-l960.webp';
        }
        if (strpos($row['title'], 'Anti-Leak Snorkel') !== false) {
            $products[$key]['image_url'] = 'https://images.prom.ua/249281794_w640_h640_polnolitsevaya-maska-ots.jpg';
        }
        if (strpos($row['title'], 'Premium Tempered') !== false) {
            $products[$key]['image_url'] = 'https://down-vn.img.susercontent.com/file/vn-11134201-7ras8-mdt4jcnwger0d1@resize_w900_nl.webp';
        }
    }

    if (isset($_GET['action']) && $_GET['action'] === 'get_orders' && $isLoggedIn) {
        header('Content-Type: application/json');
        $stmt_orders = $conn->prepare("SELECT * FROM orders ORDER BY id DESC");
        $stmt_orders->execute();
        $my_orders = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);

        foreach ($my_orders as $k => $ord) {
            $stmt_items = $conn->prepare("SELECT product_title, price, quantity FROM order_details WHERE order_id = ?");
            $stmt_items->execute([$ord['id']]);
            $my_orders[$k]['items'] = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
        }
        echo json_encode($my_orders);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['ajax_home_add']) || isset($_POST['ajax_home_remove']))) {
        header('Content-Type: application/json');
        if (isset($_POST['ajax_home_add'])) {
            $id = (int)$_POST['id'];
            $title = $_POST['title'];
            $price = (float)$_POST['price'];
            $img = $_POST['img'];
            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if (isset($item['id']) && $item['id'] === $id) {
                    if (isset($item['qty'])) $item['qty'] += 1;
                    else if (isset($item['quantity'])) $item['quantity'] += 1;
                    else $item['qty'] = 2;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $_SESSION['cart'][] = ['id' => $id, 'title' => $title, 'price' => $price, 'img' => $img, 'qty' => 1];
            }
        } elseif (isset($_POST['ajax_home_remove'])) {
            $index = (int)$_POST['index'];
            if (isset($_SESSION['cart'][$index])) {
                array_splice($_SESSION['cart'], $index, 1);
            }
        }
        echo json_encode($_SESSION['cart']);
        exit;
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCEAN WAVE - Professional Swimwear & Diving Gear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; color: #333; background-color: #fff; line-height: 1.4; scroll-behavior: smooth; }
        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }
        .container { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 15px; }
        .top-header { background-color: #f8f9fa; border-bottom: 1px solid #e9ecef; padding: 6px 0; font-size: 12px; color: #666; }
        .top-header .container { display: flex; justify-content: space-between; align-items: center; }
        .top-header a:hover { color: #0076a3; }
        .top-header-divider { margin: 0 10px; color: #ccc; }
        .main-header { background-color: #fff; padding: 15px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
        .main-header .container { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; }
        .brand-logo { font-size: 24px; font-weight: bold; color: #0076a3; }
        .brand-logo span { color: #28a745; }
        .brand-sub { display: block; font-size: 11px; color: #28a745; letter-spacing: 1px; font-weight: bold; margin-top: 2px; }
        .search-bar { flex: 1; max-width: 500px; margin: 0 20px; display: flex; }
        .search-bar input { width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-right: none; border-top-left-radius: 4px; border-bottom-left-radius: 4px; outline: none; }
        .search-bar button { padding: 8px 16px; background-color: #6c757d; border: 1px solid #6c757d; border-top-right-radius: 4px; border-bottom-right-radius: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .search-bar button i { color: #fff !important; font-size: 14px; display: inline-block; }
        .search-bar button:hover { background-color: #5a6268; }
        .cart-btn { display: inline-block; padding: 8px 16px; border: 1px solid #0076a3; color: #0076a3; border-radius: 4px; position: relative; font-weight: bold; background: none; cursor: pointer; }
        .cart-btn:hover { background-color: #0076a3; color: #fff; }
        .cart-badge { position: absolute; top: -8px; right: -8px; background-color: #dc3545; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; }
        .main-nav { background-color: #f8f9fa; border-bottom: 1px solid #e9ecef; padding: 10px 0; }
        .nav-list { display: flex; gap: 20px; font-weight: bold; font-size: 14px; }
        .nav-item a { color: #66757d; padding: 5px 0; }
        .nav-item a.active { color: #0076a3; }
        .nav-item a:hover { color: #0076a3; }
        .carousel-section { margin: 15px 0; overflow: hidden; }
        .carousel-wrapper { width: 100%; height: 350px; position: relative; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .carousel-section .carousel-slider { display: flex; width: 200%; height: 100%; animation: slideAnimation 10s infinite; }
        .carousel-img { width: 50%; height: 100%; object-fit: cover; }
        @keyframes slideAnimation { 0%, 45% { transform: translateX(0); } 55%, 100% { transform: translateX(-50%); } }
        .main-content { margin: 30px 0; }
        .main-content .container { display: flex; gap: 25px; }
        .sidebar { width: 25%; flex-shrink: 0; }
        .category-title { font-size: 15px; font-weight: bold; border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 15px; text-transform: uppercase; }
        .category-list-box { background-color: #fff; border: 1px solid #e9ecef; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); max-height: 750px; overflow-y: auto; }
        .category-item { display: block !important; font-size: 13px; font-weight: 500; padding: 12px 15px; border-bottom: 1px solid #f1f1f1; color: #333; }
        .category-item:last-child { border-bottom: none; }
        .category-item:hover { background-color: #f8f9fa; color: #0076a3; }
        .text-danger-custom { color: #dc3545 !important; }
        .product-section { width: 75%; flex-grow: 1; }
        .section-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e9ecef; padding-bottom: 10px; margin-bottom: 20px; }
        .section-header h4 { font-size: 18px; text-transform: uppercase; color: #495057; }
        .sort-box { display: flex; align-items: center; font-size: 13px; color: #6c757d; }
        .sort-box select { margin-left: 8px; padding: 4px 8px; border: 1px solid #ccc; border-radius: 4px; outline: none; }
        .product-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .product-card { background-color: #fff; border: 1px solid #e9ecef; border-radius: 6px; padding: 10px; position: relative; box-shadow: 0 2px 5px rgba(0,0,0,0.05); transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column; justify-content: space-between; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
        .badge-discount { position: absolute; top: 15px; left: 15px; background-color: #5bc0de; color: white; padding: 3px 8px; font-size: 11px; font-weight: bold; border-radius: 3px; z-index: 2; }
        .product-card img { width: 100%; height: 180px; border-radius: 4px; object-fit: contain; }
        .product-body { text-align: center; padding-top: 10px; }
        .product-title { display: block; font-size: 13px; color: #333; font-weight: 500; margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 36px; }
        .product-title:hover { color: #0076a3; }
        .price-box { margin-bottom: 6px; }
        .price-new { color: #d9534f; font-weight: bold; font-size: 14px; }
        .price-old { color: #999; text-decoration: line-through; font-size: 12px; margin-left: 6px; }
        .rating-stars { color: #f0ad4e; font-size: 11px; margin-bottom: 10px; }
        .rating-stars span { color: #6c757d; font-size: 11px; }
        .btn-add-cart { width: 100%; padding: 8px; background-color: #0076a3; color: #fff; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px; transition: background 0.2s; }
        .btn-add-cart:hover { background-color: #005d82; }
        .main-footer { background-color: #1d2127; color: #e1e1e1; padding: 50px 0 40px 0; margin-top: 50px; font-size: 14px; }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 30px; }
        .footer-col h4 { color: #fff; font-size: 16px; font-weight: bold; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 0.5px; }
        .footer-col p { line-height: 1.6; color: #b1b5bc; margin-bottom: 15px; }
        .footer-newsletter-form { display: flex; margin-top: 15px; max-width: 320px; }
        .footer-newsletter-form input { flex: 1; padding: 10px 12px; border: 1px solid #3d434a; background-color: #282d35; color: #fff; border-top-left-radius: 4px; border-bottom-left-radius: 4px; outline: none; font-size: 13px; }
        .footer-newsletter-form button { padding: 10px 20px; background-color: #ffc107; color: #111; border: none; font-weight: bold; border-top-right-radius: 4px; border-bottom-right-radius: 4px; cursor: pointer; font-size: 13px; transition: background 0.2s; }
        .footer-newsletter-form button:hover { background-color: #e0a800; }
        .footer-contact-item { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 15px; }
        .footer-contact-item i { color: #ffc107; font-size: 16px; margin-top: 3px; width: 20px; text-align: center; }
        .footer-contact-info h5 { color: #b1b5bc; font-size: 12px; font-weight: normal; text-transform: uppercase; margin-bottom: 2px; }
        .footer-contact-info p { color: #fff; font-weight: bold; margin-bottom: 0; font-size: 14px; }
        .footer-socials { display: flex; gap: 10px; margin-top: 15px; }
        .social-box { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border: 1px solid #3d434a; border-radius: 6px; color: #fff; font-size: 16px; transition: all 0.2s; background-color: #282d35; }
        .social-box:hover { background-color: #0076a3; border-color: #0076a3; transform: translateY(-3px); }
        .cart-sidebar { position: fixed; top: 0; right: -350px; width: 350px; height: 100%; background: #fff; box-shadow: -2px 0 10px rgba(0,0,0,0.1); z-index: 1050; padding: 20px; display: flex; flex-direction: column; transition: right 0.3s ease; }
        .cart-sidebar.active { right: 0; }
        .cart-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px;}
        .cart-items-list { flex: 1; overflow-y: auto; }
        .cart-item-row { display: flex; gap: 10px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f8f9fa; align-items: center;}
        .cart-item-row img { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .cart-item-info { flex: 1; }
        .cart-item-info h5 { font-size: 12px; margin-bottom: 4px; color: #333; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;}
        .cart-item-info p { font-size: 12px; color: #d9534f; font-weight: bold;}
        .cart-item-remove { color: #dc3545; cursor: pointer; font-size: 14px;}
        .cart-footer { border-top: 1px solid #eee; padding-top: 15px; }
        .cart-total { display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 15px;}
        .btn-submit { width: 100%; padding: 10px; background: #0076a3; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;}
        .btn-submit:hover { background: #005d82; }
        .user-logged { display: flex; align-items: center; gap: 10px; }
        .btn-logout { color: #dc3545; font-weight: bold; cursor: pointer; margin-left: 5px;}
        .order-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center; }
        .order-modal.active { display: flex; }
        .order-modal-content { background: #fff; width: 100%; max-width: 700px; max-height: 85vh; border-radius: 8px; padding: 25px; overflow-y: auto; position: relative; }
        .order-modal-close { position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: #999; }
        .order-modal-close:hover { color: #333; }
        .order-history-card { border: 1px solid #e9ecef; border-radius: 6px; padding: 15px; margin-bottom: 15px; background: #fdfdfd; }
        .order-history-header { display: flex; justify-content: space-between; border-bottom: 1px dashed #ddd; padding-bottom: 8px; margin-bottom: 10px; font-size: 13px; color: #666; }
        .order-history-items { font-size: 13px; color: #444; }
        .order-history-item-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="top-header">
        <div class="container">
            <div><i class="fa-solid fa-phone" style="color: #0076a3;"></i> Hotline: 055.988.4384 | FREE SHIPPING FOR ORDERS OVER $50</div>
            
            <div id="auth-buttons">
                <?php if ($isLoggedIn): ?>
                    <div class="user-logged" style="font-size: 12px; color: #666;">
                        <span>Hello, <b><?php echo htmlspecialchars($currentUser); ?></b></span>
                        <span class="top-header-divider">|</span>
                        <span id="btn-open-orders" style="color: #0076a3; font-weight: bold; cursor: pointer; margin-right: 5px;"><i class="fa-solid fa-clock-rotate-left"></i> MY ORDERS</span>
                        <span class="top-header-divider">|</span>
                        <span class="btn-logout" onclick="logoutPHP()" style="color: #dc3545; font-weight: bold; cursor: pointer;">LOG OUT</span>
                    </div>
                <?php else: ?>
                    <a href="register.php">REGISTER</a>
                    <span class="top-header-divider">|</span>
                    <a href="login.php">LOGIN</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <header class="main-header">
        <div class="container">
            <div>
                <a href="index.php" class="brand-logo">OCEANWAVE<span>.COM</span></a>
                <span class="brand-sub">PROFESSIONAL SWIMWEAR & GEAR</span>
            </div>
            
            <form method="GET" action="index.php" class="search-bar">
                <input type="text" name="search" placeholder="Search for products..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>

            <div>
                <button class="cart-btn" id="btn-cart-toggle" type="button">
                    <i class="fa-solid fa-basket-shopping"></i> Shopping Cart
                    <span class="cart-badge" id="cart-count"><?php echo $totalQty; ?></span>
                </button>
            </div>
        </div>
    </header>

    <nav class="main-nav">
        <div class="container">
            <ul class="nav-list">
                <li class="nav-item"><a href="index.php" class="active">HOME</a></li>
                <li class="nav-item"><a href="index.php">PRODUCTS</a></li>
                <li class="nav-item"><a href="#about-us-section" id="btn-about-us">ABOUT US</a></li>
                <li class="nav-item"><a href="#" id="btn-news">NEWS</a></li>
            </ul>
        </div>
    </nav>

    <div class="carousel-section">
        <div class="container">
            <div class="carousel-wrapper">
                <div class="carousel-slider">
                    <img src="https://pronto-core-cdn.prontomarketing.com/2/wp-content/uploads/sites/812/2016/07/bikini-banner.jpg" class="carousel-img" alt="Special Offer 1">
                    <img src="https://www.vascara.com/uploads/web/900/News/hotsummer.jpg" class="carousel-img" alt="Special Offer 2">
                </div>
            </div>
        </div>
    </div>

    <main class="main-content">
        <div class="container">
            <aside class="sidebar">
                <div class="category-title"><i class="fa-solid fa-bars" style="margin-right: 8px;"></i> Categories</div>
                
                <div class="category-list-box">
                    <a href="index.php" class="category-item text-danger-custom" style="font-weight: bold; background-color: #fff9f9;">🌟 ALL PRODUCTS</a>
                    <a href="index.php?category=adult" class="category-item">ADULT SWIMWEAR</a>
                    <a href="index.php?category=men" class="category-item">MEN'S SWIMWEAR</a>
                    <a href="index.php?category=women" class="category-item">WOMEN'S SWIMWEAR</a>
                    <a href="index.php?category=kids" class="category-item">KIDS SWIMWEAR</a>
                    
                    <a href="index.php?category=goggles" class="category-item">SWIMMING GOGGLES</a>
                    <a href="index.php?category=masks" class="category-item">DIVING MASKS</a>
                </div>
            </aside>

            <section class="product-section">
                <div class="section-header">
                    <h4>
                        <?php 
                        if (!empty($search)) {
                            echo 'Search results for: "' . htmlspecialchars($search) . '"';
                        } else if (!empty($category)) {
                            echo 'Category: ' . htmlspecialchars(strtoupper($category));
                        } else {
                            echo 'All Products';
                        }
                        ?>
                    </h4>
                    <div class="sort-box">
                        <span>Sort by:</span>
                        <select id="product-sort">
                            <option value="latest" <?php echo $sort === 'latest' ? 'selected' : ''; ?>>Latest</option>
                            <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                        </select>
                    </div>
                </div>

                <div class="product-grid">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $row): ?>
                            <div class="product-card" 
                                 data-id="<?php echo $row['id']; ?>"
                                 data-title="<?php echo htmlspecialchars($row['title']); ?>"
                                 data-price="<?php echo $row['price_new']; ?>"
                                 data-img="<?php echo htmlspecialchars($row['image_url']); ?>">
                                
                                <?php if (!empty($row['discount'])): ?>
                                    <span class="badge-discount">-<?php echo $row['discount']; ?>%</span>
                                <?php endif; ?>
                                
                                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Product">
                                
                                <div class="product-body">
                                    <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="product-title">
                                        <?php echo htmlspecialchars($row['title']); ?>
                                    </a>
                                    
                                    <div class="price-box">
                                        <span class="price-new">$<?php echo number_format($row['price_new'], 2); ?></span>
                                        <?php if (!empty($row['price_old'])): ?>
                                            <span class="price-old">$<?php echo number_format($row['price_old'], 2); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="rating-stars">
                                        <?php 
                                        if ($row['rating_count'] > 5) {
                                            echo '<i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>';
                                        } else if ($row['rating_count'] > 0) {
                                            echo '<i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>';
                                        } else {
                                            echo '<i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>';
                                        }
                                        ?>
                                        <span>(<?php echo $row['rating_count']; ?>)</span>
                                    </div>
                                    
                                    <button class="btn-add-cart"><i class="fa-solid fa-cart-plus"></i> Add to Cart</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="text-align: center; grid-column: span 4; color: #d9534f; padding: 40px 0; font-weight: bold;">No products match your criteria.</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <footer class="main-footer" id="about-us-section">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>OCEANWAVE WELCOMES YOU ❤️</h4>
                    <p>We always appreciate and welcome any feedback from customers, aiming to continuously improve and elevate the service experience as well as product quality.</p>
                    <div class="footer-newsletter-form">
                        <input type="email" placeholder="Enter your email address...">
                        <button type="button">SEND</button>
                    </div>
                </div>
                
                <div class="footer-col" style="padding-left: 15px;">
                    <h4>CONTACT HOTLINE</h4>
                    <div class="footer-contact-item">
                        <i class="fa-solid fa-phone-volume"></i>
                        <div class="footer-contact-info">
                            <h5>Hotline Support</h5>
                            <p>055.988.4384</p>
                        </div>
                    </div>
                    <p style="font-size: 12px; color: #888; margin-top: 10px;">Press 1 for Sales Consultant<br>Press 2 for Feedback & Complaints</p>
                </div>
                
                <div class="footer-col">
                    <h4>STORE LOCATION</h4>
                    <div class="footer-contact-item">
                        <i class="fa-solid fa-envelope"></i>
                        <div class="footer-contact-info">
                            <h5>Email Address</h5>
                            <p style="font-size: 13px; font-weight: normal;">luongthelong1999@gmail.com</p>
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <div class="footer-contact-info">
                            <h5>Our Address</h5>
                            <p style="font-size: 13px; font-weight: normal; line-height: 1.4;">96 Van Minh, Di Trach,<br>Hoai Duc, Hanoi</p>
                        </div>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>FOLLOW US ON</h4>
                    <p>Stay connected with us via social networks for the latest updates on dynamic swimwear products.</p>
                    <div class="footer-socials">
                        <a href="#" class="social-box"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="social-box"><i class="fa-brands fa-facebook-messenger"></i></a>
                        <a href="#" class="social-box"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#" class="social-box"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#" class="social-box"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="cart-sidebar" id="cart-sidebar">
        <div class="cart-header">
            <h4>YOUR SHOPPING CART</h4>
            <span style="cursor:pointer; font-size: 20px;" id="btn-cart-close">&times;</span>
        </div>
        <div class="cart-items-list" id="cart-items-container">
            <p style="text-align: center; color: #999; margin-top: 30px;">Cart is empty</p>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cart-total-price">$0.00</span>
            </div>
            <button class="btn-submit" style="background:#0076a3;" onclick="window.location.href='checkout.php'">PROCEED TO CHECKOUT</button>
        </div>
    </div>

    <div class="order-modal" id="order-history-modal">
        <div class="order-modal-content">
            <span class="order-modal-close" id="btn-close-orders">&times;</span>
            <h3 style="margin-bottom: 20px; border-bottom: 2px solid #28a745; color: #28a745;"><i class="fa-solid fa-clock-rotate-left"></i> Purchase History</h3>
            <div id="order-history-container">
                <p style="text-align: center; color: #999; padding: 20px 0;">Loading orders history...</p>
            </div>
        </div>
    </div>

    <script>
        const cartSidebar = document.getElementById('cart-sidebar');
        const cartItemsContainer = document.getElementById('cart-items-container');
        const cartCountBadge = document.getElementById('cart-count');
        const cartTotalPriceElem = document.getElementById('cart-total-price');

        let cart = <?php echo json_encode(array_values($_SESSION['cart'])); ?>;

        document.addEventListener('DOMContentLoaded', () => {
            const cartToggle = document.getElementById('btn-cart-toggle');
            const cartClose = document.getElementById('btn-cart-close');

            if(cartToggle) cartToggle.addEventListener('click', () => cartSidebar.classList.add('active'));
            if(cartClose) cartClose.addEventListener('click', () => cartSidebar.classList.remove('active'));

            setupAddToCartEvents();
            updateCart();
            
            const sortSelect = document.getElementById('product-sort');
            if (sortSelect) {
                sortSelect.addEventListener('change', function() {
                    const selectedValue = this.value;
                    const urlParams = new URLSearchParams(window.location.search);
                    urlParams.set('sort', selectedValue);
                    window.location.search = urlParams.toString();
                });
            }

            const btnAboutUs = document.getElementById('btn-about-us');
            if (btnAboutUs) {
                btnAboutUs.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.getElementById('about-us-section').scrollIntoView({ behavior: 'smooth' });
                });
            }

            const btnNews = document.getElementById('btn-news');
            if (btnNews) {
                btnNews.addEventListener('click', function(e) {
                    e.preventDefault();
                    alert("📢 LATEST NEWS:\n- Huge Summer Sale 2026: Get up to 50% off on all professional swimwear!\n- Free shipping service is now applied for orders over $50!\n- High-quality Diving Masks and Swimming Goggles collection has just arrived.");
                });
            }

            const btnOpenOrders = document.getElementById('btn-open-orders');
            const btnCloseOrders = document.getElementById('btn-close-orders');
            const orderModal = document.getElementById('order-history-modal');
            const historyContainer = document.getElementById('order-history-container');

            if (btnOpenOrders) {
                btnOpenOrders.addEventListener('click', () => {
                    orderModal.classList.add('active');
                    
                    fetch('index.php?action=get_orders')
                        .then(response => response.json())
                        .then(data => {
                            if (data.length === 0) {
                                historyContainer.innerHTML = `<p style="text-align: center; color: #999; padding: 20px 0;">You haven't placed any orders yet.</p>`;
                                return;
                            }
                            
                            let html = '';
                            data.forEach(order => {
                                let itemsHtml = '';
                                order.items.forEach(item => {
                                    itemsHtml += `
                                        <div class="order-history-item-row">
                                            <span>${item.product_title} (x${item.quantity})</span>
                                            <span>$${parseFloat(item.price).toFixed(2)}</span>
                                        </div>
                                    `;
                                });

                                html += `
                                    <div class="order-history-card">
                                        <div class="order-history-header">
                                            <span><b>Order ID:</b> #${order.id}</span>
                                            <span><b>Date:</b> ${order.created_at || 'N/A'}</span>
                                        </div>
                                        <div class="order-history-items">
                                            ${itemsHtml}
                                        </div>
                                        <div style="text-align: right; margin-top: 10px; font-weight: bold; color: #d9534f; font-size: 14px;">
                                            Total: $${parseFloat(order.total_price).toFixed(2)}
                                        </div>
                                    </div>
                                `;
                            });
                            historyContainer.innerHTML = html;
                        })
                        .catch(err => {
                            historyContainer.innerHTML = `<p style="text-align: center; color: #dc3545; padding: 20px 0;">Error loading order logs.</p>`;
                        });
                });
            }

            if (btnCloseOrders) {
                btnCloseOrders.addEventListener('click', () => {
                    orderModal.classList.remove('active');
                });
            }
        });

        function setupAddToCartEvents() {
            const addButtons = document.querySelectorAll('.btn-add-cart');
            addButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const card = this.closest('.product-card');
                    const id = parseInt(card.getAttribute('data-id'));
                    const title = card.getAttribute('data-title');
                    const price = parseFloat(card.getAttribute('data-price'));
                    const img = card.getAttribute('data-img');

                    fetch('index.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `ajax_home_add=1&id=${id}&title=${encodeURIComponent(title)}&price=${price}&img=${encodeURIComponent(img)}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        cart = data.map(item => ({
                            id: item.id || 0,
                            title: item.title,
                            price: item.price,
                            img: item.img,
                            quantity: item.qty || item.quantity || 1
                        }));

                        localStorage.setItem('ocean_cart', JSON.stringify(cart));
                        updateCart();
                        alert(`"${title}" has been added to your cart successfully!`);
                    });
                });
            });
        }

        function updateCart() {
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = `<p style="text-align: center; color: #999; margin-top: 30px;">Cart is empty</p>`;
                cartCountBadge.innerText = '0';
                cartTotalPriceElem.innerText = '$0.00';
                localStorage.setItem('ocean_cart', JSON.stringify([]));
                return;
            }

            let totalItemsCount = 0;
            let totalCartPrice = 0;
            let cartRowsHtml = '';

            cart.forEach((item, index) => {
                let qty = item.quantity || item.qty || 1;
                totalItemsCount += qty;
                totalCartPrice += item.price * qty;

                cartRowsHtml += `
                    <div class="cart-item-row">
                        <img src="${item.img}" alt="Cart Item Image">
                        <div class="cart-item-info">
                            <h5>${item.title}</h5>
                            <p>$${parseFloat(item.price).toFixed(2)} x ${qty}</p>
                        </div>
                        <span class="cart-item-remove" onclick="removeCartItem(${index})">
                            <i class="fa-solid fa-trash"></i>
                        </span>
                    </div>
                `;
            });

            cartItemsContainer.innerHTML = cartRowsHtml;
            cartCountBadge.innerText = totalItemsCount;
            cartTotalPriceElem.innerText = `$${totalCartPrice.toFixed(2)}`;

            localStorage.setItem('ocean_cart', JSON.stringify(cart));
        }

        function removeCartItem(index) {
            fetch('index.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `ajax_home_remove=1&index=${index}`
            })
            .then(response => response.json())
            .then(data => {
                cart = data.map(item => ({
                    id: item.id || 0,
                    title: item.title,
                    price: item.price,
                    img: item.img,
                    quantity: item.qty || item.quantity || 1
                }));
                updateCart();
            });
        }

        function logoutPHP() {
            window.location.href = 'logout.php';
        }
    </script>
</body>
</html>