<?php
session_start();
include('conexion.php');

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT u.id, u.username, u.perfil_id, p.nombre_perfil 
        FROM usuarios u
        JOIN perfiles p ON u.perfil_id = p.id
        WHERE u.username = ? AND u.password = SHA2(?, 256)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();
    $_SESSION['usuario'] = $usuario['username'];
    $_SESSION['perfil'] = $usuario['nombre_perfil'];

    header("Location: menu.php");
} else {
    echo "Credenciales inválidas. <a href='login.php'>Intentar de nuevo</a>";
}
?>
