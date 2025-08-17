<?php
// Configuración de la conexión a la base de datos
$host = "localhost";
$dbname = "tienda";
$user = "root";
$password = "";


$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Configuración de cabeceras
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

// Obteniendo el método HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Procesando solicitudes según el método HTTP
switch ($method) {
    case 'GET':
        if (isset($_GET['codigo'])) {
            // Obtener un solo artículo
            $codigo = intval($_GET['codigo']);
            $query = "SELECT * FROM articulos WHERE codigo = $codigo";
            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                echo json_encode($result->fetch_assoc());
            } else {
                echo json_encode(["message" => "Artículo no encontrado"]);
            }
        } else {
            // Obtener todos los artículos
            $query = "SELECT * FROM articulos";
            $result = $conn->query($query);

            $articulos = [];
            while ($row = $result->fetch_assoc()) {
                $articulos[] = $row;
            }
            echo json_encode($articulos);
        }
        break;

    case 'POST':
        // Crear un nuevo artículo
        $data = json_decode(file_get_contents("php://input"), true);

        $descripcion = $conn->real_escape_string($data['descripcion']);
        $precio = floatval($data['precio']);

        $query = "INSERT INTO articulos (descripcion, precio) VALUES ('$descripcion', $precio)";
        if ($conn->query($query) === TRUE) {
            echo json_encode(["message" => "Artículo creado exitosamente"]);
        } else {
            echo json_encode(["message" => "Error al crear artículo"]);
        }
        break;

    case 'PUT':
        // Actualizar un artículo existente
        $data = json_decode(file_get_contents("php://input"), true);

        $codigo = intval($data['codigo']);
        $descripcion = $conn->real_escape_string($data['descripcion']);
        $precio = floatval($data['precio']);

        $query = "UPDATE articulos SET descripcion = '$descripcion', precio = $precio WHERE codigo = $codigo";
        if ($conn->query($query) === TRUE) {
            echo json_encode(["message" => "Artículo actualizado exitosamente"]);
        } else {
            echo json_encode(["message" => "Error al actualizar artículo"]);
        }
        break;

    case 'DELETE':
        // Eliminar un artículo
        if (isset($_GET['codigo'])) {
            $codigo = intval($_GET['codigo']);
            $query = "DELETE FROM articulos WHERE codigo = $codigo";

            if ($conn->query($query) === TRUE) {
                echo json_encode(["message" => "Artículo eliminado exitosamente"]);
            } else {
                echo json_encode(["message" => "Error al eliminar artículo"]);
            }
        } else {
            echo json_encode(["message" => "Código de artículo requerido"]);
        }
        break;

    default:
        echo json_encode(["message" => "Método no soportado"]);
        break;
}

$conn->close();
?>
