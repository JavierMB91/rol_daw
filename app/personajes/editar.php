<?php
session_start();
require_once("../config.php");

if(!isset($_SESSION['usuario_id'])){
    header("Location: ../login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: listar.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$id = $_GET['id'];

// Obtener datos actuales
$stmt = $conn->prepare("SELECT * FROM personajes WHERE id = :id AND usuario_id = :usuario_id");
$stmt->bindParam(':id', $id);
$stmt->bindParam(':usuario_id', $usuario_id);
$stmt->execute();
$personaje = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$personaje){
    die("Personaje no encontrado ❌");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nombre = $_POST['nombre'];
    $clase = $_POST['clase'];
    $nivel = $_POST['nivel'];

    $stmt = $conn->prepare("UPDATE personajes SET nombre=:nombre, clase=:clase, nivel=:nivel WHERE id=:id AND usuario_id=:usuario_id");
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':clase', $clase);
    $stmt->bindParam(':nivel', $nivel);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':usuario_id', $usuario_id);

    if($stmt->execute()){
        header("Location: listar.php");
        exit;
    } else {
        echo "Error al actualizar personaje ❌";
    }
}
?>

<h1>Editar Personaje</h1>
<form method="POST">
    Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($personaje['nombre']) ?>" required><br>
    Clase: <input type="text" name="clase" value="<?= htmlspecialchars($personaje['clase']) ?>"><br>
    Nivel: <input type="number" name="nivel" value="<?= $personaje['nivel'] ?>" min="1"><br>
    <button type="submit">Guardar cambios</button>
</form>
<a href="listar.php">Volver</a>
