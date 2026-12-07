<?php
session_start();
require_once 'auth_admin.php';
include 'conexion.php';

$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: admin_productos.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);
    $imagen = trim($_POST['imagen'] ?? '');

    if ($nombre !== '' && $precio > 0) {
        $stmt = $conexion->prepare("UPDATE productos SET nombre = :nombre, precio = :precio, imagen = :imagen WHERE id = :id");
        $stmt->execute([
            ':nombre' => $nombre,
            ':precio' => $precio,
            ':imagen' => $imagen,
            ':id' => $id
        ]);
        header('Location: admin_productos.php');
        exit();
    }
}

$stmt = $conexion->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute([':id' => $id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header('Location: admin_productos.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - KixHub</title>
</head>
<body>
    <h1>Edit Product #<?php echo $producto['id']; ?></h1>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
        <p><label>Name:<br><input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required></label></p>
        <p><label>Price:<br><input type="number" step="0.01" name="precio" value="<?php echo htmlspecialchars($producto['precio']); ?>" required></label></p>
        <p><label>Image filename (inside Images/):<br><input type="text" name="imagen" value="<?php echo htmlspecialchars($producto['imagen']); ?>"></label></p>
        <button type="submit">Update Product</button>
        <a href="admin_productos.php">Cancel</a>
    </form>
</body>
</html>