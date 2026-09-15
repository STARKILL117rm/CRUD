<?php
/**
 * API Backend para el Gestor de Usuarios
 * Permite realizar operaciones CRUD (Crear, Leer, Actualizar, Eliminar)
 * y soporta la importación masiva de registros desde Excel.
 * Se conecta al MySQL predeterminado de XAMPP.
 */

// Cabeceras HTTP para permitir peticiones AJAX y codificación UTF-8
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json; charset=utf-8");

// Manejo de peticiones pre-vuelo OPTIONS (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$host = '127.0.0.1';
$user = 'root';
$pass = ''; // Por defecto la contraseña de root en XAMPP es vacía

try {
    // 1. Conexión inicial al servidor MySQL (sin base de datos específica)
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear la base de datos si no existe
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `registro_usuarios` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // 2. Conexión específica a la base de datos del proyecto
    $pdo = new PDO("mysql:host=$host;dbname=registro_usuarios;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear la tabla si no existe
    $tableSql = "CREATE TABLE IF NOT EXISTS `usuarios` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `nombre` VARCHAR(255) NOT NULL,
        `telefono` VARCHAR(50) NOT NULL,
        `seccion` VARCHAR(100) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($tableSql);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error de conexión con XAMPP MySQL. Asegúrate de que MySQL está activo en el panel de control de XAMPP. Detalle: ' . $e->getMessage()
    ]);
    exit;
}

// Obtener la acción solicitada por el frontend
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'list':
            // Obtener todos los usuarios ordenados por ID descendente (los más recientes primero)
            $stmt = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC");
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode([
                'status' => 'success',
                'data' => $usuarios
            ]);
            break;
            
        case 'add':
            // Leer el cuerpo JSON de la petición
            $input = json_decode(file_get_contents('php://input'), true);
            $nombre = trim($input['nombre'] ?? '');
            $telefono = trim($input['telefono'] ?? '');
            $seccion = trim($input['seccion'] ?? '');
            
            if (empty($nombre) || empty($telefono) || empty($seccion)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Todos los campos (Nombre, Teléfono, Sección) son obligatorios.'
                ]);
                exit;
            }
            
            // Verificar si el usuario ya existe en la base de datos (por nombre, insensible a mayúsculas/minúsculas)
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE LOWER(TRIM(nombre)) = LOWER(?)");
            $stmt->execute([$nombre]);
            if ($stmt->fetchColumn() > 0) {
                echo json_encode([
                    'status' => 'duplicate',
                    'message' => "El usuario '$nombre' ya se encuentra registrado en la base de datos."
                ]);
                exit;
            }
            
            // Insertar el nuevo registro
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, telefono, seccion) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $telefono, $seccion]);
            $id = $pdo->lastInsertId();
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Usuario registrado exitosamente en XAMPP.',
                'data' => [
                    'id' => $id,
                    'nombre' => $nombre,
                    'telefono' => $telefono,
                    'seccion' => $seccion
                ]
            ]);
            break;
            
        case 'edit':
            // Leer el cuerpo JSON
            $input = json_decode(file_get_contents('php://input'), true);
            $id = intval($input['id'] ?? 0);
            $nombre = trim($input['nombre'] ?? '');
            $telefono = trim($input['telefono'] ?? '');
            $seccion = trim($input['seccion'] ?? '');
            
            if (!$id || empty($nombre) || empty($telefono) || empty($seccion)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Faltan datos requeridos para actualizar al usuario.'
                ]);
                exit;
            }
            
            // Verificar duplicados con el nuevo nombre (excluyendo a este mismo ID)
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE LOWER(TRIM(nombre)) = LOWER(?) AND id != ?");
            $stmt->execute([$nombre, $id]);
            if ($stmt->fetchColumn() > 0) {
                echo json_encode([
                    'status' => 'duplicate',
                    'message' => "Ya existe otro usuario registrado con el nombre '$nombre'."
                ]);
                exit;
            }
            
            // Actualizar registro
            $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, telefono = ?, seccion = ? WHERE id = ?");
            $stmt->execute([$nombre, $telefono, $seccion, $id]);
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Usuario actualizado correctamente en MySQL.'
            ]);
            break;
            
        case 'delete':
            // Leer el cuerpo JSON
            $input = json_decode(file_get_contents('php://input'), true);
            $id = intval($input['id'] ?? 0);
            
            if (!$id) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ID de usuario no válido.'
                ]);
                exit;
            }
            
            // Eliminar registro
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Usuario eliminado correctamente de la base de datos.'
            ]);
            break;
            
        case 'import':
            // Importar en bloque múltiples usuarios desde un listado JSON
            $input = json_decode(file_get_contents('php://input'), true);
            $users = $input['users'] ?? [];
            
            if (!is_array($users) || empty($users)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No se recibieron datos de usuarios válidos para importar.'
                ]);
                exit;
            }
            
            $imported = 0;
            $skipped = 0;
            
            // Iniciar transacción para máxima velocidad y atomicidad
            $pdo->beginTransaction();
            
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE LOWER(TRIM(nombre)) = LOWER(?)");
            $insertStmt = $pdo->prepare("INSERT INTO usuarios (nombre, telefono, seccion) VALUES (?, ?, ?)");
            
            foreach ($users as $userItem) {
                // Adaptar posibles diferencias en nombres de columnas
                $nombre = trim($userItem['Nombre Completo'] ?? $userItem['Nombre'] ?? $userItem['nombre'] ?? $userItem['NOMBRE'] ?? '');
                $telefono = trim($userItem['Teléfono'] ?? $userItem['Telefono'] ?? $userItem['telefono'] ?? $userItem['TELEFONO'] ?? '');
                $seccion = trim($userItem['Sección'] ?? $userItem['Seccion'] ?? $userItem['seccion'] ?? $userItem['SECCION'] ?? '');
                
                if (empty($nombre)) {
                    continue;
                }
                
                // Verificar si ya existe para evitar duplicados en la importación
                $checkStmt->execute([$nombre]);
                if ($checkStmt->fetchColumn() > 0) {
                    $skipped++;
                    continue;
                }
                
                $insertStmt->execute([$nombre, $telefono, $seccion]);
                $imported++;
            }
            
            $pdo->commit();
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Importación de Excel finalizada.',
                'imported' => $imported,
                'skipped' => $skipped
            ]);
            break;
            
        default:
            echo json_encode([
                'status' => 'error',
                'message' => 'Acción no válida o no soportada.'
            ]);
            break;
    }
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode([
        'status' => 'error',
        'message' => 'Error en el servidor de base de datos: ' . $e->getMessage()
    ]);
}
?>
