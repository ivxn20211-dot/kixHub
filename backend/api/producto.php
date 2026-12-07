<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexion.php';

if (!isset($conexion) || !($conexion instanceof PDO)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Conexión a base de datos no disponible']);
    exit;
}

$raw = file_get_contents('php://input');
$jsonBody = json_decode($raw, true);
$input = is_array($jsonBody) ? $jsonBody : $_POST;

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if ($method === 'POST' && !empty($input['_method'])) {
    $method = strtoupper(trim($input['_method']));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id && isset($input['id'])) {
    $id = filter_var($input['id'], FILTER_VALIDATE_INT);
}

if (!$id || $id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'ID de producto inválido']);
    exit;
}

switch ($method) {
    case 'GET':
        try {
            $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$producto) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'error' => 'Producto no encontrado']);
                exit;
            }

            http_response_code(200);
            echo json_encode(['ok' => true, 'data' => $producto]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error al buscar el producto']);
        }
        break;

    case 'PUT':
    case 'PATCH':
        $nombre = trim($input['nombre'] ?? '');
        $precio = $input['precio'] ?? null;

        if ($nombre === '' || !is_numeric($precio) || (float)$precio <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Nombre y precio válido son obligatorios']);
            exit;
        }

        try {
            $check = $conexion->prepare("SELECT id FROM productos WHERE id = :id");
            $check->execute([':id' => $id]);
            if (!$check->fetch()) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'error' => 'Producto no encontrado']);
                exit;
            }

            $stmt = $conexion->prepare(
                "UPDATE productos
                 SET nombre = :nombre,
                     descripcion = :descripcion,
                     precio = :precio,
                     imagen = :imagen,
                     sizes = :sizes,
                     condicion = :condicion,
                     categoria = :categoria
                 WHERE id = :id"
            );
            $stmt->execute([
                ':id' => $id,
                ':nombre' => $nombre,
                ':descripcion' => isset($input['descripcion']) ? trim($input['descripcion']) : null,
                ':precio' => (float)$precio,
                ':imagen' => isset($input['imagen']) ? trim($input['imagen']) : null,
                ':sizes' => trim($input['sizes'] ?? 'One Size'),
                ':condicion' => trim($input['condicion'] ?? 'New'),
                ':categoria' => trim($input['categoria'] ?? 'Sneakers')
            ]);

            http_response_code(200);
            echo json_encode([
                'ok' => true,
                'message' => 'Producto actualizado correctamente',
                'data' => ['id' => $id, 'nombre' => $nombre, 'precio' => (float)$precio]
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error al actualizar el producto']);
        }
        break;

    case 'DELETE':
        try {
            $stmt = $conexion->prepare("DELETE FROM productos WHERE id = :id");
            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() === 0) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'error' => 'Producto no encontrado']);
                exit;
            }

            http_response_code(200);
            echo json_encode(['ok' => true, 'message' => 'Producto eliminado correctamente']);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error al eliminar el producto']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
        break;
}