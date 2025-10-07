<?php
session_start();
?>

<h1>Bienvenido a Rol DAW</h1>

<?php if(isset($_SESSION['usuario_id'])): ?>
    <p>Hola, <?php echo $_SESSION['usuario_nombre']; ?> 👋</p>
    <a href="app/logout.php">Cerrar sesión</a>
<?php else: ?>
    <a href="app/login.php">Iniciar sesión</a> |
    <a href="app/registro.php">Registrarse</a>
<?php endif; ?>
