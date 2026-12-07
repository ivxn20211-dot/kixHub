<?php
session_start();
require_once 'auth_admin.php';
include 'conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);
    $imagen = trim($_POST['imagen'] ?? '');

    if ($nombre !== '' && $precio > 0) {
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, imagen) VALUES (:nombre, :precio, :imagen)");
        $stmt->execute([
            ':nombre' => $nombre,
            ':precio' => $precio,
            ':imagen' => $imagen
        ]);
        header('Location: admin_productos.php');
        exit();
    } else {
        $mensaje = 'Please enter a valid name and price.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Product - KixHub</title>
</head>
<body>
    <h1>Add Product</h1>
    <?php if ($mensaje): ?><p style="color:red;"><?php echo $mensaje; ?></p><?php endif; ?>

    <form method="POST">
        <p><label>Name:<br><input type="text" name="nombre" required></label></p>
        <p><label>Price (number only):<br><input type="number" step="0.01" name="precio" required></label></p>
        <p><label>Image filename (inside Images/):<br><input type="text" name="imagen"></label></p>
        <button type="submit">Save Product</button>
        <a href="admin_productos.php">Cancel</a>
    </form>
</body>
</html>