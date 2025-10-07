<?php
session_start();
require_once("../config.php");

// Comprobar si está logueado
if(!isset($_SESSION['usuario_id'])){
    header("Location: ../login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT * FROM personajes WHERE usuario_id = :usuario_id");
$stmt->bindParam(':usuario_id', $usuario_id);
$stmt->execute();
$personajes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Mis Personajes</h1>
<a href="nuevo.php">Crear nuevo personaje</a> | <a href="../index.php">Volver al inicio</a>
<table border="1" cellpadding="5">
    <tr>
        <th>Nombre</th>
        <th>Clase</th>
        <th>Nivel</th>
        <th>Acciones</th>
    </tr>
    <?php foreach($personajes as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['clase']) ?></td>
            <td><?= $p['nivel'] ?></td>
            <td>
                <a href="editar.php?id=<?= $p['id'] ?>">Editar</a> |
                <a href="eliminar.php?id=<?= $p['id'] ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
