    <?php
    session_start();
    include 'conexion.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $precioRaw = isset($_POST['precio']) ? str_replace(['$', ','], '', $_POST['precio']) : 0;
        $precio = floatval($precioRaw);
        $imagen = isset($_POST['imagen']) ? trim($_POST['imagen']) : '';
        $size = isset($_POST['size']) ? trim($_POST['size']) : 'Standard';
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

        if ($nombre !== '' && $precio > 0) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $key = ($product_id > 0 ? $product_id : md5($nombre)) . '_' . $size;

            if (isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['quantity'] += 1;
            } else {
                $_SESSION['cart'][$key] = [
                    'id' => $product_id,
                    'nombre' => $nombre,
                    'precio' => $precio,
                    'imagen' => $imagen,
                    'size' => $size,
                    'quantity' => 1
                ];
            }
        }
    }

    header('Location: cart.php');
    exit();