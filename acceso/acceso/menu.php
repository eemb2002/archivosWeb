<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$perfil = $_SESSION['perfil'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menú Principal</title>
</head>
<body>
    <h2>Bienvenido, <?php echo $usuario; ?> (<?php echo $perfil; ?>)</h2>

    <ul>
        <li><a href="formulario_general.php">Formulario General</a></li>

        <?php if ($perfil === 'Administrador'): ?>
            <li><a href="admin_panel.php">Panel de Administración</a></li>
            <li><a href="gestion_usuarios.php">Gestión de Usuarios</a></li>
        <?php endif; ?>
    </ul>

    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>
