<?php
session_start();
include 'conexion.php';
$busqueda = isset($_GET['query']) ? trim($_GET['query']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - KixHub</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        /* Estilos generales de la barra de navegación superior */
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

        /* Contenedor de resultados */
        .search-results-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .search-title {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .product-card {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .product-image {
            width: 220px;
            height: 180px;
            object-fit: contain;
        }
        .product-info {
            flex-grow: 1;
        }
        .product-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .product-price {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 12px;
        }
        .size-box {
            background: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 15px;
        }
        .size-options {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 6px;
            flex-wrap: wrap;
        }
        .size-options label {
            font-size: 14px;
            cursor: pointer;
        }
        .btn-add-cart {
            background: #111;
            color: #fff;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
        }
        .btn-add-cart:hover {
            background: #333;
        }
    </style>
</head>
<body>

    <!-- BARRA DE NAVEGACIÓN (HOME Y PESTAÑAS) -->
    <nav class="navbar">
        <a href="index.html" class="logo">KixHub</a>
        <ul class="navbar-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="Sneakers.html">Sneakers</a></li>
            <li><a href="SecondHand.html">Second Hand</a></li>
            <li><a href="Trending.html">Trending</a></li>
            <li><a href="Appareal.html">Appareal</a></li>
            <li><a href="Aboutus.html">About Us</a></li>
            <li><a href="Contactus.html">Contact Us</a></li>
            <li><a href="Accesories.html">Accessories</a></li>
            <li><a href="cart.php">Cart</a></li>
        </ul>
    </nav>

    <div class="search-results-container">
        <h1 class="search-title">Search Results for: "<?php echo htmlspecialchars($busqueda); ?>"</h1>

        <?php
        if ($busqueda !== '') {
            $stmt = $conexion->prepare("SELECT * FROM productos WHERE nombre LIKE ? OR descripcion LIKE ?");
            $stmt->execute(["%$busqueda%", "%$busqueda%"]);
            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($resultados) > 0) {
                foreach ($resultados as $row) {
                    $rawSizes = trim($row['sizes'] ?? '');
                    $sizes = $rawSizes !== '' ? explode(',', $rawSizes) : ['One Size'];

                    $imagenArchivo = trim($row['imagen'] ?? '');
                    $rutaImagen = $imagenArchivo !== ''
                        ? ((str_starts_with($imagenArchivo, 'http') || str_starts_with($imagenArchivo, 'Images/'))
                            ? $imagenArchivo
                            : 'Images/' . $imagenArchivo)
                        : 'Images/Gemini_Generated_Image_9br5vj9br5vj9br5 copy.png';
                    ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($rutaImagen); ?>" alt="<?php echo htmlspecialchars($row['nombre']); ?>" class="product-image">

                        <div class="product-info">
                            <h2 class="product-title"><?php echo htmlspecialchars($row['nombre']); ?></h2>
                            <p class="product-price">$<?php echo number_format((float)$row['precio'], 2); ?></p>

                            <form action="agregar_carrito.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars((string)$row['id']); ?>">
                                <input type="hidden" name="nombre" value="<?php echo htmlspecialchars((string)$row['nombre']); ?>">
                                <input type="hidden" name="precio" value="<?php echo htmlspecialchars((string)$row['precio']); ?>">
                                <input type="hidden" name="imagen" value="<?php echo htmlspecialchars($imagenArchivo); ?>">

                                <div class="size-box">
                                    <strong>Size</strong>
                                    <div class="size-options">
                                        <?php foreach ($sizes as $index => $size):
                                            $sizeTrim = trim($size);
                                            if ($sizeTrim === '') {
                                                $sizeTrim = 'One Size';
                                            }
                                            ?>
                                            <label>
                                                <input type="radio" name="size" value="<?php echo htmlspecialchars($sizeTrim); ?>" <?php echo $index === 0 ? 'checked' : ''; ?>>
                                                <?php echo htmlspecialchars($sizeTrim); ?>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <button type="submit" class="btn-add-cart">Add to cart</button>
                            </form>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p style="text-align:center;">No products found matching your search.</p>';
            }
        }
        ?>
    </div>

</body>
</html>