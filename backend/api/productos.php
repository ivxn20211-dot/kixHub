<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexion.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (!isset($conexion) || !($conexion instanceof PDO)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Conexión a base de datos no disponible']);
    exit;
}

switch ($method) {
    case 'GET':
        try {
            $sql = "SELECT * FROM productos WHERE 1=1";
            $params = [];

            if (!empty($_GET['categoria'])) {
                $sql .= " AND categoria = :categoria";
                $params[':categoria'] = trim($_GET['categoria']);
            }

            if (!empty($_GET['condicion'])) {
                $sql .= " AND condicion = :condicion";
                $params[':condicion'] = trim($_GET['condicion']);
            }

            $sql .= " ORDER BY id ASC";
            $stmt = $conexion->prepare($sql);
            $stmt->execute($params);
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            http_response_code(200);
            echo json_encode([
                'ok' => true,
                'count' => count($productos),
                'data' => $productos
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error al obtener productos']);
        }
        break;

    case 'POST':
        $raw = file_get_contents('php://input');
        $input = json_decode($raw, true);
        if (!is_array($input)) {
            $input = $_POST;
        }

        $nombre = trim($input['nombre'] ?? '');
        $descripcion = trim($input['descripcion'] ?? '');
        $precio = $input['precio'] ?? null;
        $imagen = trim($input['imagen'] ?? '');
        $sizes = trim($input['sizes'] ?? 'One Size');
        $condicion = trim($input['condicion'] ?? 'New');
        $categoria = trim($input['categoria'] ?? 'Sneakers');

        if ($nombre === '' || !is_numeric($precio) || (float)$precio <= 0) {
            http_response_code(400);
            echo json_encode([
                'ok' => false,
                'error' => 'El campo nombre y un precio mayor a 0 son obligatorios'
            ]);
            exit;
        }

        try {
            $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen, sizes, condicion, categoria)
                    VALUES (:nombre, :descripcion, :precio, :imagen, :sizes, :condicion, :categoria)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion !== '' ? $descripcion : null,
                ':precio' => (float)$precio,
                ':imagen' => $imagen !== '' ? $imagen : null,
                ':sizes' => $sizes !== '' ? $sizes : 'One Size',
                ':condicion' => $condicion !== '' ? $condicion : 'New',
                ':categoria' => $categoria !== '' ? $categoria : 'Sneakers'
            ]);

            $nuevoId = (int)$conexion->lastInsertId();

            http_response_code(201);
            echo json_encode([
                'ok' => true,
                'message' => 'Producto creado correctamente',
                'data' => [
                    'id' => $nuevoId,
                    'nombre' => $nombre,
                    'precio' => (float)$precio,
                    'condicion' => $condicion,
                    'categoria' => $categoria
                ]
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error al crear el producto']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
        break;
}