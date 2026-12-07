<?php
session_start();
require_once 'auth_admin.php';
include 'conexion.php';

$stmt = $conexion->query("SELECT * FROM productos ORDER BY id DESC");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KixHub - Manage Products (CRUD)</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 30px auto; padding: 0 15px; }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background-color: #111;
            color: #fff;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .admin-header h1 { margin: 0; font-size: 22px; }
        .admin-nav { display: flex; align-items: center; gap: 12px; }
        .admin-nav a.btn-store {
            display: inline-block;
            padding: 8px 14px;
            background-color: #fff;
            color: #111;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }
        .admin-nav a.btn-store:hover { background-color: #e5e5e5; }
        .admin-nav a.btn-logout {
            display: inline-block;
            padding: 8px 14px;
            background-color: #d32f2f;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }
        .admin-nav a.btn-logout:hover { background-color: #b71c1c; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        img { width: 60px; height: 60px; object-fit: contain; }
        .btn { display: inline-block; padding: 6px 12px; background: #111; color: #fff; text-decoration: none; border-radius: 5px; }
        .btn-danger { background: #c62828; }
        .btn-edit { background: #2e7d32; }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>KixHub Admin - Products</h1>
        <div class="admin-nav">
            <a href="index.html" class="btn-store">Back to Store</a>
            <a href="admin_login.php?logout=1" class="btn-logout">Logout</a>
        </div>
    </header>

    <h1>Products CRUD</h1>
    <a href="crear_producto.php" class="btn">+ Add New Product</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $prod): ?>
                <tr>
                    <td><?php echo htmlspecialchars($prod['id']); ?></td>
                    <td>
                        <?php if (!empty($prod['imagen'])): ?>
                            <img src="Images/<?php echo htmlspecialchars($prod['imagen']); ?>" alt="<?php echo htmlspecialchars($prod['nombre']); ?>">
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                    <td>$<?php echo number_format((float)$prod['precio'], 2); ?></td>
                    <td>
                        <a href="editar_producto.php?id=<?php echo $prod['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="eliminar_producto.php?id=<?php echo $prod['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this product?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>