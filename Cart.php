<?php
session_start();
include 'conexion.php';

// Manejar eliminación de productos si se solicita
if (isset($_GET['remove'])) {
    $remove_key = $_GET['remove'];
    if (isset($_SESSION['cart'][$remove_key])) {
        unset($_SESSION['cart'][$remove_key]);
    }
    header('Location: cart.php');
    exit();
}

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['precio'] * $item['quantity'];
}
$shipping = count($cart_items) > 0 ? 10.00 : 0.00;
$total = $subtotal + $shipping;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - KixHub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .navbar {
            background-color: #111;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .navbar .logo {
            font-weight: bold;
            font-size: 20px;
            color: #fff;
            text-decoration: none;
        }
        .navbar-links {
            display: flex;
            gap: 20px;
            list-style: none;
            margin: 0;
            padding: 0;
            align-items: center;
        }
        .navbar-links a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .navbar-links a:hover {
            color: #aaa;
        }

        .cart-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            font-family: system-ui, -apple-system, sans-serif;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
        }
        .cart-title {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 20px;
            grid-column: 1 / -1;
        }
        .cart-items-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .cart-item-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .cart-item-image {
            width: 100px;
            height: 80px;
            object-fit: contain;
        }
        .cart-item-details {
            flex-grow: 1;
        }
        .cart-item-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .cart-item-size {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        .cart-item-price {
            font-size: 16px;
            font-weight: bold;
        }
        .btn-remove {
            color: #ff4d4d;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-remove:hover {
            text-decoration: underline;
        }
        .order-summary {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            height: fit-content;
        }
        .summary-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 15px;
        }
        .summary-total {
            font-size: 18px;
            font-weight: bold;
            border-top: 1px solid #eee;
            padding-top: 15px;
            margin-top: 15px;
        }
        .btn-checkout {
            background: #111;
            color: #fff;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }
        .btn-checkout:hover {
            background: #333;
        }
        .empty-cart {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <!-- BARRA DE NAVEGACIÓN -->
    <nav class="navbar">
        <a href="index.html" class="logo">KixHub</a>
        <ul class="navbar-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="Sneakers.html">Sneakers</a></li>
            <li><a href="SecondHand.html">Second Hand</a></li>
            <li><a href= "Accessories.html">Accessories</a></li>
            <li><a href="Trending.html">Trending</a></li>
            <li><a href="Appareal.html">Appareal</a></li>
            <li><a href="Aboutus.html">About Us</a></li>
            <li><a href="Contactus.html">Contact Us</a></li>

        </ul>
    </nav>

    <div class="cart-container">
        <h1 class="cart-title">Shopping Cart</h1>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <p style="font-size: 18px; margin-bottom: 15px;">Your cart is empty.</p>
                <a href="index.html" style="color: #111; font-weight: bold; text-decoration: underline;">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-items-list">
                <?php foreach ($cart_items as $key => $item): ?>
                    <div class="cart-item-card">
                        <img src="Images/<?php echo htmlspecialchars($item['imagen']); ?>" alt="<?php echo htmlspecialchars($item['nombre']); ?>" class="cart-item-image">
                        <div class="cart-item-details">
                            <h3 class="cart-item-title"><?php echo htmlspecialchars($item['nombre']); ?></h3>
                            <p class="cart-item-size">Size: <?php echo htmlspecialchars($item['size']); ?> | Qty: <?php echo $item['quantity']; ?></p>
                            <p class="cart-item-price">$<?php echo number_format($item['precio'] * $item['quantity'], 2); ?></p>
                        </div>
                        <a href="cart.php?remove=<?php echo urlencode($key); ?>" class="btn-remove">Remove</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="order-summary">
                <h2 class="summary-title">Order Summary</h2>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Estimated Shipping</span>
                    <span>$<?php echo number_format($shipping, 2); ?></span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <button class="btn-checkout">Proceed to Checkout</button>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>