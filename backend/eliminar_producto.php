<?php
session_start();
require_once 'auth_admin.php';
include 'conexion.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $conexion->prepare("DELETE FROM productos WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header('Location: admin_productos.php');
exit();